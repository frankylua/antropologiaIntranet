function ajaxListas(id, url, op, tipo, propiedadId, propiedadEtiqueta, permitirEliminar) {
  $.ajax({
    url: url,
    type: "POST",
    data: { op: op, tipo: tipo },
    success: function (response) {
      let listas = JSON.parse(response);
      let template = "";
      listas.forEach((list) => {
        let idLista = propiedadId ? list[propiedadId] : list[0];
        let etiquetaLista = propiedadEtiqueta ? list[propiedadEtiqueta] : list[1];
        const protegido = list.protegido === true || list.protegido === 1;
        template += CrudHtml.html`
        <li class='list-group-item'> 
        <div class='row justify-content-between'>
        <div class='col-auto '>
        ${CrudHtml.title(etiquetaLista)}
        </div>
        <div class='col-auto p-0 m-0'>
        ${!protegido ? CrudHtml.fragment`<button type="button" class='btn btn-link link-success btn-sm editar_lista' name='${
          etiquetaLista
        }'  id='${idLista}'>Editar</button>` : ""}
        ${permitirEliminar && !protegido ? CrudHtml.fragment`<button type="button" class='btn btn-link link-danger btn-sm eliminar_lista' id='${idLista}'>Eliminar</button>` : ""}
       
      </div>
      </div>
      </li>
      `;
      });
      $(id).html(template);
     },
  });
}


function ajaxSelect(
  id,
  url,
  titulo,
  op,
  tipo,
  propiedadId,
  propiedadEtiqueta
) {
  $.ajax({
    async:false,
    url: url,
    type: "POST",
    data: { op, tipo },
    success: function (response) {
      let listas = typeof response === "string" ? JSON.parse(response) : response;
      let template = "";
      template = CrudHtml.html`<option value="0">${titulo}</option>`;
      listas.forEach((p) => {
        let idOpcion = propiedadId ? p[propiedadId] : p[0];
        let etiquetaOpcion = propiedadEtiqueta ? p[propiedadEtiqueta] : p[1];
        template += CrudHtml.html`<option value="${idOpcion}"> ${CrudHtml.title(etiquetaOpcion)}</option>`;
      });
      const esCatalogoPais = /(?:^|\/)pais\.php(?:[?#]|$)/.test(url);
      if (!esCatalogoPais && op !== "read_cursos") {
        template += '<option value="otro">Otro</option>';
      }
      $(id).html(template);
    },
  });

}
function cargarListas(n_input) {
  $("#oculto").val("");
  op = "read";
  if (n_input == "pueb") {
    ajaxListas("#listas", "../ajax/pueblo.php", op, undefined, "id_pueblo", "pueblo", true);
  }
  if (
    n_input == "lic" ||
    n_input == "un" ||
    n_input == "mag" ||
    n_input == "doc"
  ) {
    ajaxListas(
      "#listas",
      "../ajax/titulo.php",
      op,
      n_input,
      "id_titulo",
      "tit_grado",
      true
    );
  }
  if (n_input == "inst") {
    ajaxListas(
      "#listas",
      "../ajax/institucion.php",
      "read",
      undefined,
      "id_inst",
      "inst"
    );
  }
  if (n_input == "bec_ext" ||n_input == "bec_int" ) {
    ajaxListas("#listas", "../ajax/beca.php", 'read_lista', n_input, "id_nom_beca", "beca");
  }
  if (n_input == "financ") {
    ajaxListas("#listas", "../ajax/financiamiento.php", "read", undefined, "id_financ", "financiamiento");
  }
}
function subirAlInicioLista() {
  const subir = function () {
    window.scrollTo({
      top: 0,
      behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
    });
  };
  const boton = document.querySelector('.confirm-delete-button');
  const modal = boton && boton.closest('.modal');
  if (modal) {
    modal.addEventListener('hidden.bs.modal', subir, { once: true });
  } else {
    subir();
  }
}

function eliminarLista(id, n_input, descripcion) {
  if (n_input !== "pueb" && !["lic", "un", "mag", "doc"].includes(n_input)) {
    return;
  }
  const tipoRegistro = n_input === "pueb" ? "Pueblo" : "Título académico";
  const descripcionRegistro = typeof descripcion === "string" ? descripcion.trim() : "";
  confirmarEliminacion({
    tipo: tipoRegistro,
    nombre: descripcionRegistro,
    onConfirm: function () {
      const dato_lista = {
        id: id,
        op: "delete",
        tipo: n_input,
      };
      const endpoint = n_input === "pueb" ? "../ajax/pueblo.php" : "../ajax/titulo.php";
      $.ajax({
        url: endpoint,
        type: "POST",
        data: dato_lista,
        dataType: "json",
        success: function (response) {
          mostrarMensajeCRUD({
            contenedor: "#mnsj_row_listas",
            mensaje: response.mensaje,
            tipo: response.ok ? "success" : "danger",
          });
          if (response.ok) {
            cargarListas(n_input);
            subirAlInicioLista();
          }
        },
        error: function (xhr) {
          const response = xhr.responseJSON;
          mostrarMensajeCRUD({
            contenedor: "#mnsj_row_listas",
            mensaje: response && response.mensaje ? response.mensaje : "No fue posible eliminar el registro",
            tipo: "danger",
          });
        },
      });
    },
  });
}
function mostrarTabla(id, url, tipo) {
  $.ajax({
    url: url,
    type: "POST",
    data: { tipo },
    success: function (response) {
      let listas = JSON.parse(response)
      let template = "";
      listas.forEach((list) => {
        template += CrudHtml.html`
            <li class='list-group-item'> 
            <div class='row justify-content-between'>
            <div class='col-auto '>
            ${list[1]} 
            </div>
            <div class='col-auto p-0 m-0'>
            <button type="button" class='btn btn-link link-success btn-sm editar_lista' name='${list[1]}'  id='${list[0]}'>Editar</button>
            <button type="button" class='btn btn-link link-danger btn-sm eliminar_lista'  id='${list[0]}'>Eliminar</button>
          </div>
          </div>
          </li>
          `;
      });
      $(id).html(template);
    },
  });
}
