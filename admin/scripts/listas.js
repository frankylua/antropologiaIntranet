
function enfocarEditorLista(idCampo) {
  const campo = document.getElementById(idCampo);
  if (!campo) return;

  const cabecera = document.querySelector('header.fixed-top');
  const limiteCabecera = cabecera ? Math.max(0, cabecera.getBoundingClientRect().bottom) : 0;
  campo.focus({ preventScroll: true });
  window.scrollTo({
    top: Math.max(0, window.scrollY + campo.getBoundingClientRect().top - limiteCabecera - 24),
    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
  });
}

function mostrarCancelarLista(onCancel) {
  $('#canc_edit').remove();
  $('<input>', {
    type: 'button', id: 'canc_edit',
    class: 'btn btn-outline-dark input-group-text', value: 'Cancelar'
  }).on('click', onCancel).appendTo('#grp-btn');
}

function editarLista(id, nombre) {
  $('#agregar_lista').prop('value', 'Editar');
  $('#oculto').val(id);
  $('#dato_lista').val(nombre);
  enfocarEditorLista('dato_lista');
}
function click() {
  $('#oculto').val('');
  $('#canc_edit').remove();
  $('#dato_lista').val('');
}
function cargarListaAdministrativa(tipo) {
  if (tipo == 'inst') {
    ajaxListas('#listas', '../ajax/institucion.php', 'read', undefined, 'id_inst', 'inst', true);
    return;
  }
  if (tipo == 'financ') {
    ajaxListas('#listas', '../ajax/financiamiento.php', 'read-admin', undefined, 'id_financ', 'financiamiento', true);
    return;
  }
  cargarListas(tipo);
}

let tipoCatalogoBecaActivo = 1;
let filasCatalogoBeca = [];
let filaCatalogoBecaEnEdicion = null;

function mostrarMensajeCatalogoBeca(mensaje, tipo) {
  mostrarMensajeCRUD({
    contenedor: '#mnsj_row_listas',
    mensaje: mensaje,
    tipo: tipo
  });
}

function respuestaValidaCatalogoBeca(response) {
  return response
    && response.ok === true
    && typeof response.codigo == 'string'
    && typeof response.mensaje == 'string'
    && Object.prototype.hasOwnProperty.call(response, 'datos');
}

function solicitarCatalogoBeca(datos, escritura, onSuccess) {
  const opciones = {
    url: '../ajax/beca.php',
    type: 'POST',
    dataType: 'json',
    data: datos,
    success: function (response) {
      if (!respuestaValidaCatalogoBeca(response)) {
        const mensaje = response && typeof response.mensaje == 'string'
          ? response.mensaje
          : 'La respuesta del catálogo de Becas no es válida.';
        mostrarMensajeCatalogoBeca(mensaje, 'danger');
        return;
      }

      onSuccess(response);
    },
    error: function (xhr) {
      const response = xhr.responseJSON;

      mostrarMensajeCatalogoBeca(
        response && typeof response.mensaje == 'string'
          ? response.mensaje
          : 'No fue posible completar la operación del catálogo de Becas.',
        'danger'
      );
    }
  };

  if (escritura) {
    opciones.headers = {
      'X-CSRF-Token': $('#beca_catalogo').attr('data-csrf') || ''
    };
  }

  $.ajax(opciones);
}

function nombreVisibleCatalogoBeca(fila) {
  return typeof fila.beca == 'string' && fila.beca.trim() !== ''
    ? fila.beca
    : '(Sin nombre)';
}

function cancelarEdicionCatalogoBeca() {
  filaCatalogoBecaEnEdicion = null;
  $('#oculto').val('');
  $('#dato_lista').val('');
  $('#agregar_lista').val('Agregar');
  $('#canc_edit').remove();
}

function catalogoBecaVisible(tipo) {
  return $('#dato_lista').attr('name') === (tipo === 1 ? 'bec_int' : 'bec_ext');
}

function cargarCatalogoBeca() {
  const tipoSolicitado = tipoCatalogoBecaActivo;
  solicitarCatalogoBeca({
    op: 'catalog-list',
    tipo_beca: String(tipoSolicitado)
  }, false, function (response) {
    if (!catalogoBecaVisible(tipoSolicitado)) return;
    if (!Array.isArray(response.datos)) {
      mostrarMensajeCatalogoBeca('La respuesta del catálogo de Becas no es válida.', 'danger');
      return;
    }
    filasCatalogoBeca = response.datos;
    renderizarCatalogoBeca();
  });
}

function eliminarCatalogoBeca(fila) {
  const tipoSolicitado = tipoCatalogoBecaActivo;
  confirmarEliminacion({
    tipo: 'Beca',
    nombre: nombreVisibleCatalogoBeca(fila),
    detalle: 'Se eliminará la opción conservando como Sin asignar sus '
      + String(Number(fila.referencias) || 0) + ' referencia(s) histórica(s).',
    onConfirm: function () {
      const datos = {
        op: 'catalog-delete',
        id_nombre_beca: String(fila.id_nom_beca)
      };
      solicitarCatalogoBeca(datos, true, function (response) {
        if (!catalogoBecaVisible(tipoSolicitado)) return;
        mostrarMensajeCatalogoBeca(response.mensaje, 'success');
        cancelarEdicionCatalogoBeca();
        cargarCatalogoBeca();
        subirAlInicioLista();
      });
    }
  });
}

function editarCatalogoBeca(fila) {
  filaCatalogoBecaEnEdicion = fila;
  editarLista(fila.id_nom_beca, fila.beca);
  mostrarCancelarLista(cancelarEdicionCatalogoBeca);
}

function renderizarCatalogoBeca() {
  const $lista = $('#listas').empty();
  if (filasCatalogoBeca.length === 0) {
    $lista.append($('<li>', { class: 'list-group-item text-muted' })
      .text('No hay entradas de Beca para este tipo.'));
    return;
  }
  filasCatalogoBeca.forEach(function (fila) {
    const nombre = nombreVisibleCatalogoBeca(fila);
    const $item = $('<li>', { class: 'list-group-item' });
    const $fila = $('<div>', { class: 'row justify-content-between' });
    const $etiqueta = $('<div>', { class: 'col-auto' }).text(nombre);
    const $acciones = $('<div>', { class: 'col-auto p-0 m-0' });

    $('<button>', { type: 'button', class: 'btn btn-link link-success btn-sm' })
      .text('Editar').on('click', function () { editarCatalogoBeca(fila); }).appendTo($acciones);
    {
      $('<button>', { type: 'button', class: 'btn btn-link link-danger btn-sm' })
        .text('Eliminar').on('click', function () {
          eliminarCatalogoBeca(fila);
        }).appendTo($acciones);
    }
    $fila.append($etiqueta).append($acciones);
    $item.append($fila);

    $lista.append($item);
  });
}

function abrirCatalogoBeca(tipo) {
  tipoCatalogoBecaActivo = tipo;
  filasCatalogoBeca = [];
  cancelarEdicionCatalogoBeca();
  $('#listas').empty();
  cargarCatalogoBeca();
}

function guardarCatalogoBeca() {
  const tipoSolicitado = tipoCatalogoBecaActivo;
  const editando = filaCatalogoBecaEnEdicion !== null;
  const datos = {
    op: editando ? 'catalog-update' : 'catalog-create',
    nombre: $('#dato_lista').val().trim(),
    tipo_beca: String(tipoSolicitado)
  };
  if (datos.nombre === '') {
    mostrarMensajeCatalogoBeca('Ingrese el nombre de la Beca.', 'danger');
    return;
  }
  if (editando) {
    datos.id_nombre_beca = String(filaCatalogoBecaEnEdicion.id_nom_beca);
  }
  solicitarCatalogoBeca(datos, true, function (response) {
    if (!catalogoBecaVisible(tipoSolicitado)) return;
    mostrarMensajeCatalogoBeca(response.mensaje, 'success');
    cancelarEdicionCatalogoBeca();
    cargarCatalogoBeca();
  });
}

function insertUpdate(url, dato_lista) {// funcion para llamar ajax;
  const esFinanciamiento = dato_lista.tipo == 'financ';
  $.ajax({
    url: url,
    type: 'POST',
    data: dato_lista,
    dataType: esFinanciamiento ? 'json' : undefined,
    headers: esFinanciamiento ? {
      'X-CSRF-Token': $('#financiamiento_catalogo').attr('data-csrf') || ''
    } : {},
    success: function (response) {
      if (esFinanciamiento && (!response || response.ok !== true)) {
        mostrarMensajeCRUD({
          contenedor: '#mnsj_row_listas',
          mensaje: response && response.mensaje ? response.mensaje : 'No fue posible guardar el Financiamiento.',
          tipo: 'danger'
        });
        return;
      }
      console.log(response)
      cargarListaAdministrativa(dato_lista.tipo);
      if (esFinanciamiento) {
        mostrarMensajeCRUD({
          contenedor: '#mnsj_row_listas',
          mensaje: response.mensaje,
          tipo: 'success'
        });
      }
      if ($('#agregar_lista').val() == 'Editar') {
        $('#agregar_lista').val('Agregar');
      }
      click();
    },
    error: function (xhr) {
      const esTitulo = ['lic', 'un', 'mag', 'doc'].includes(dato_lista.tipo);
      const esInstitucion = dato_lista.tipo == 'inst';
      if (esFinanciamiento) {
        const response = xhr.responseJSON;
        mostrarMensajeCRUD({
          contenedor: '#mnsj_row_listas',
          mensaje: response && response.mensaje ? response.mensaje : 'No fue posible guardar el Financiamiento.',
          tipo: 'danger'
        });
      } else if ((dato_lista.tipo == 'pueb' || esTitulo || esInstitucion) && xhr.status == 403) {
        const mensaje = xhr.responseJSON && xhr.responseJSON.mensaje
          ? xhr.responseJSON.mensaje
          : esTitulo
            ? 'Usuario sin permisos para crear o editar titulos academicos'
            : esInstitucion
              ? 'Usuario sin permisos para crear o editar instituciones'
              : 'Usuario sin permisos para crear o editar';
        mostrarMensajeCRUD({
          contenedor: '#mnsj_row_listas',
          mensaje: mensaje,
          tipo: 'danger'
        });
      }
    }
  });
}

function eliminarFinanciamiento(id, descripcion) {
  confirmarEliminacion({
    tipo: 'Financiamiento',
    nombre: typeof descripcion == 'string' ? descripcion.trim() : '',
    onConfirm: function () {
      $.ajax({
        url: '../ajax/financiamiento.php',
        type: 'POST',
        dataType: 'json',
        headers: {
          'X-CSRF-Token': $('#financiamiento_catalogo').attr('data-csrf') || ''
        },
        data: { op: 'delete', id: id },
        success: function (response) {
          mostrarMensajeCRUD({
            contenedor: '#mnsj_row_listas',
            mensaje: response.mensaje,
            tipo: response.ok ? 'success' : 'danger'
          });
          if (response.ok) {
            cargarListaAdministrativa('financ');
            subirAlInicioLista();
          }
        },
        error: function (xhr) {
          const response = xhr.responseJSON;
          mostrarMensajeCRUD({
            contenedor: '#mnsj_row_listas',
            mensaje: response && response.mensaje
              ? response.mensaje
              : 'No fue posible eliminar el Financiamiento.',
            tipo: 'danger'
          });
        }
      });
    }
  });
}
function clickListas(nom) {
  $('#agregar_lista').prop('value', 'Agregar');
  $('#dato_lista').attr('name', nom);
  click();

  filaCatalogoBecaEnEdicion = null;
  $('#mnsj_row_listas').addClass('d-none').hide();
  $('#tabla-listas').show();
  if (nom == 'bec_int' || nom == 'bec_ext') {
    abrirCatalogoBeca(nom == 'bec_int' ? 1 : 2);
    return;
  }

  if (nom == 'pueb') {
    cargarListas('pueb');
  }
  if (nom == 'lic') {
    cargarListas('lic');
  }
  if (nom == 'un') {
    cargarListas('un');
  }
  if (nom == 'mag') {
    cargarListas('mag');
  }
  if (nom == 'doc') {
    cargarListas('doc');
  }
  if (nom == 'inst') {
    cargarListaAdministrativa('inst');
  }
  if (nom == 'financ') {
    cargarListaAdministrativa('financ');
  }
}

function eliminarInstitucion(id, descripcion) {
  confirmarEliminacion({
    tipo: 'Institución',
    nombre: typeof descripcion === 'string' ? descripcion.trim() : '',
    onConfirm: function () {
      $.ajax({
        url: '../ajax/institucion.php',
        type: 'POST',
        data: { id: id, op: 'delete' },
        dataType: 'json',
        success: function (response) {
          mostrarMensajeCRUD({
            contenedor: '#mnsj_row_listas',
            mensaje: response.mensaje,
            tipo: response.ok ? 'success' : 'danger'
          });
          if (response.ok) {
            cargarListaAdministrativa('inst');
            subirAlInicioLista();
          }
        },
        error: function (xhr) {
          const response = xhr.responseJSON;
          mostrarMensajeCRUD({
            contenedor: '#mnsj_row_listas',
            mensaje: response && response.mensaje ? response.mensaje : 'No fue posible eliminar la institución',
            tipo: 'danger'
          });
        }
      });
    }
  });
}

// function eliminarLista(id, n_input) {

//   op = 'delete';
//   const dato_lista = {
//     id: id,
//     op: op
//   }
//   if (n_input == 'pueb') {
//     $.post('../ajax/pueblo.php', dato_lista, function (response) {
//       cargarListas(n_input);
//       console.log(response)
//     })
//   }
//   if (n_input == 'lic' || n_input == 'un' || n_input == 'mag' || n_input == 'doc') {
//     $.post('../ajax/titulo.php', dato_lista, function (response) {
//       cargarListas(n_input);
//       console.log(response)
//     })
//   }
//   if (n_input == 'inst') {
//     console.log('entra a inst' + n_input)
//     $.post('../ajax/institucion.php', dato_lista, function (response) {
//       cargarListas(n_input);
//       console.log('respuesta....' + response)
//     })
//   }


//   // btn pueblos







// }

$(document).ready(function () {
  $('#tabla-listas').hide();
  $('#btn_pueblos').click(function () {
    // hacer scroll hasta la lista seleccionada (investigar mas)
    // $("html, body").animate({
    //   scrollTop: $('#btn_institucion').offset().top
    // });
    clickListas('pueb');
  });
  // btn licenciatura
  $('#btn_lic').click(function () {
    clickListas('lic');
  })
  //btn titulo universitario
  $('#btn_un').click(function () {
    clickListas('un');
  })
  //btn magister
  $('#btn_mag').click(function () {
    clickListas('mag');
  })
  //btn doctorado
  $('#btn_doc').click(function () {
    clickListas('doc');
  })
  // btn institucion
  $('#btn_institucion').click(function () {
    clickListas('inst');
  })
  //btn beca interna
  $('#btn_bec_int').click(function () {
    clickListas('bec_int');
  })
  //btn beca externa
  $('#btn_bec_ext').click(function () {
    clickListas('bec_ext');
  })
  //btn fuente de financiamiento
  $('#btn_financ').click(function () {
    clickListas('financ');
  })
  // link editar por id
  $('body').on('click', '.editar_lista', function () {
    id_edit = $(this).attr('id');
    nombre = $(this).attr('name');
    editarLista(id_edit, nombre);
    mostrarCancelarLista(function () {
      $('#agregar_lista').val('Agregar');
      click();
    });

  })
  //link eliminar por id
  $('body').on('click', '.eliminar_lista', function () {
    id_elim = $(this).attr('id');
    n_lista = $('#dato_lista').attr('name');
    const descripcion_elim = $(this).closest('li').find('.col-auto').first().text().trim();
    console.log('id eliminar' + n_lista)
    if (n_lista == 'inst') {
      eliminarInstitucion(id_elim, descripcion_elim);
      return;
    }
    if (n_lista == 'financ') {
      eliminarFinanciamiento(id_elim, descripcion_elim);
      return;
    }
    eliminarLista(id_elim, n_lista, descripcion_elim);
  })
  $('#form_lista').submit(function (e) {
    e.preventDefault();
    const tipoLista = $('#dato_lista').attr('name');
    if (tipoLista === 'bec_int' || tipoLista === 'bec_ext') {
      guardarCatalogoBeca();
      return;
    }
    if($('#dato_lista').val()==''){

    }else{
      n_input = $('#dato_lista').attr('name');
      nombre = espacios($('#dato_lista').val());
      id = $('#oculto').val();
      op = 'insert-update';// op po metodo get, variable que define operacion crud
      const dato_lista = {
        nombre: nombre,
        id: id,
        op: op,
        tipo: n_input
      }
      // llamando a los datos a travez de ajax metodo .post
      if (n_input == 'pueb') {
        insertUpdate('../ajax/pueblo.php', dato_lista);
  
      }
      if (n_input == 'inst') {
        insertUpdate(ruta+'ajax/institucion.php', dato_lista);
      }
      if (n_input == 'lic' || n_input == 'un' || n_input == 'mag' || n_input == 'doc') {
        insertUpdate(ruta+'ajax/titulo.php', dato_lista);
      }
      if (n_input == 'financ' ) {
        insertUpdate(ruta+'ajax/financiamiento.php', dato_lista);
      }

    }

  })
})







































