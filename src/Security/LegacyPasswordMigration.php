<?php
declare(strict_types=1);

namespace App\Security;

use DomainException;
use PDO;
use RuntimeException;
use Throwable;

/** Conversión operativa de credenciales heredadas, sin devolver secretos ni identidades. */
final class LegacyPasswordMigration
{
    public static function category(string $stored): string
    {
        $info = password_get_info($stored);
        // PHP puede reconocer el nombre del algoritmo incluso con un cuerpo truncado.
        if (in_array($info['algoName'], ['argon2id', 'argon2i'], true)
            && preg_match('/\A\$argon2(?:id|i)\$v=(?:16|19)\$m=[1-9][0-9]*,t=[1-9][0-9]*,p=[1-9][0-9]*\$[A-Za-z0-9+\/]{8,}\$[A-Za-z0-9+\/]{16,}\z/D', $stored) !== 1) {
            return 'requires_review';
        }
        if ($info['algoName'] === 'bcrypt'
            && preg_match('/\A\$2[aby]\$(?:0[4-9]|[12][0-9]|3[01])\$[.\/A-Za-z0-9]{53}\z/D', $stored) !== 1) {
            return 'requires_review';
        }
        if ($info['algoName'] === 'argon2id') return 'argon2id';
        if ($info['algo'] !== null) return 'other_hash';
        if (!PasswordCredentials::isValid($stored)) return 'invalid';
        // No interpretar formatos posiblemente cifrados/resumidos como texto heredado.
        if (str_starts_with($stored, '$')
            || preg_match('/\A(?:[a-f0-9]{32}|[a-f0-9]{40}|[a-f0-9]{64}|[a-f0-9]{128})\z/iD', $stored)) {
            return 'requires_review';
        }
        return 'legacy';
    }

    private static function assertSchema(PDO $pdo): void
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
            throw new DomainException('MYSQL_REQUERIDO');
        }
        $q = $pdo->query("SELECT t.ENGINE, c.DATA_TYPE, c.CHARACTER_MAXIMUM_LENGTH "
            . 'FROM information_schema.TABLES t JOIN information_schema.COLUMNS c '
            . 'ON c.TABLE_SCHEMA=t.TABLE_SCHEMA AND c.TABLE_NAME=t.TABLE_NAME '
            . "WHERE t.TABLE_SCHEMA=DATABASE() AND t.TABLE_NAME='login' AND c.COLUMN_NAME='pass'");
        $column = $q->fetch(PDO::FETCH_ASSOC);
        if (!$column || $column['ENGINE'] !== 'InnoDB' || $column['DATA_TYPE'] !== 'varchar'
            || (int) $column['CHARACTER_MAXIMUM_LENGTH'] < 200) {
            throw new DomainException('ESQUEMA_CREDENCIALES_NO_COMPATIBLE');
        }
        if ((int) $pdo->query("SELECT COUNT(*) FROM information_schema.TRIGGERS "
            . "WHERE TRIGGER_SCHEMA=DATABASE() AND EVENT_OBJECT_TABLE='login'")->fetchColumn() !== 0) {
            throw new DomainException('TRIGGERS_LOGIN_REQUIEREN_REVISION');
        }
    }

    private static function counts(array $rows): array
    {
        $counts = ['total' => 0, 'argon2id' => 0, 'other_hash' => 0,
            'legacy' => 0, 'requires_review' => 0, 'invalid' => 0];
        foreach ($rows as $row) {
            $counts['total']++;
            $counts[self::category((string) ($row['pass'] ?? ''))]++;
        }
        return $counts;
    }

    public static function inspect(PDO $pdo): array
    {
        if ($pdo->inTransaction()) throw new DomainException('TRANSACCION_PREVIA_NO_PERMITIDA');
        self::assertSchema($pdo);
        $pdo->exec('SET TRANSACTION READ ONLY');
        $pdo->beginTransaction();
        try {
            return self::counts($pdo->query('SELECT pass FROM login')->fetchAll(PDO::FETCH_ASSOC));
        } finally {
            if ($pdo->inTransaction()) $pdo->rollBack();
        }
    }

    public static function execute(PDO $pdo, int $expectedLegacy): array
    {
        if ($expectedLegacy < 0) throw new DomainException('CONTEO_ESPERADO_INVALIDO');
        if ($pdo->inTransaction()) throw new DomainException('TRANSACCION_PREVIA_NO_PERMITIDA');
        if (!defined('PASSWORD_ARGON2ID')) throw new RuntimeException('ARGON2ID_NO_DISPONIBLE');
        self::assertSchema($pdo);
        if (!$pdo->beginTransaction()) throw new RuntimeException('TRANSACCION_NO_INICIADA');
        try {
            $rows = $pdo->query('SELECT id_login, pass FROM login ORDER BY id_login FOR UPDATE')
                ->fetchAll(PDO::FETCH_ASSOC);
            $before = self::counts($rows);
            if ($before['invalid'] > 0 || $before['requires_review'] > 0) {
                throw new DomainException('CREDENCIALES_REQUIEREN_REVISION');
            }
            if ($before['legacy'] !== 0 && $before['legacy'] !== $expectedLegacy) {
                throw new DomainException('CONTEO_HEREDADAS_CAMBIO');
            }
            $update = $pdo->prepare('UPDATE login SET pass=:hash WHERE id_login=:id');
            $converted = 0;
            foreach ($rows as $row) {
                $stored = (string) $row['pass'];
                if (self::category($stored) !== 'legacy') continue;
                $hash = PasswordCredentials::hash($stored);
                if (!password_verify($stored, $hash)) throw new RuntimeException('HASH_NO_VERIFICADO');
                $update->execute(['hash' => $hash, 'id' => (int) $row['id_login']]);
                if ($update->rowCount() !== 1) throw new RuntimeException('ACTUALIZACION_NO_CONFIRMADA');
                $converted++;
            }
            $afterRows = $pdo->query('SELECT id_login, pass FROM login ORDER BY id_login')
                ->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) !== count($afterRows)) throw new RuntimeException('CUENTAS_NO_COINCIDEN');
            foreach ($rows as $index => $row) {
                $after = $afterRows[$index];
                if ((int) $row['id_login'] !== (int) $after['id_login']) {
                    throw new RuntimeException('IDENTIDADES_NO_COINCIDEN');
                }
                if (self::category((string) $row['pass']) === 'legacy') {
                    if (self::category((string) $after['pass']) !== 'argon2id'
                        || !password_verify((string) $row['pass'], (string) $after['pass'])) {
                        throw new RuntimeException('VERIFICACION_FINAL_FALLO');
                    }
                } elseif (!hash_equals((string) $row['pass'], (string) $after['pass'])) {
                    throw new RuntimeException('HASH_EXISTENTE_MODIFICADO');
                }
            }
            $after = self::counts($afterRows);
            if ($after['legacy'] !== 0 || $converted !== $before['legacy']) {
                throw new RuntimeException('CONVERSION_INCOMPLETA');
            }
            if (!$pdo->commit()) throw new RuntimeException('COMMIT_NO_CONFIRMADO');
            return ['converted' => $converted, 'before' => $before, 'after' => $after];
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }
}
