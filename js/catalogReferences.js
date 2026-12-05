(function () {
  'use strict';
  const config = document.getElementById('catalog-reference-config');
  if (!config) return;
  const registry = JSON.parse(config.textContent);
  if (!Array.isArray(registry) || registry.length === 0) return;
  const technical = new Map();
  registry.forEach(function (row) {
    if (!technical.has(row.catalogo)) technical.set(row.catalogo, new Set());
    technical.get(row.catalogo).add(String(row.id_registro));
  });
  const fields = {
    inst_grado: 'institucion', inst_postdoc: 'institucion', pasantia_institucion: 'institucion',
    inst_tesis: 'institucion', inst_cot: 'institucion', inst_unid_trabajo: 'institucion',
    inst_unid: 'institucion', 'proyecto-institucion': 'institucion', beca_institucion: 'institucion',
    select_pueb: 'pueblo', s_tit: 'titulo_grado', 'proyecto-financiamiento': 'financiamiento',
    beca_nombre: 'nombre_beca'
  };
  const saved = new WeakMap();
  const hooks = $.valHooks.select;
  const originalGet = hooks.get;
  const originalSet = hooks.set;
  function catalog(element) { return fields[element.id] || fields[element.name]; }
  function isTechnical(name, value) {
    return technical.has(name) && technical.get(name).has(String(value));
  }
  function clear(element) {
    const state = saved.get(element);
    if (!state) return;
    state.notice.remove();
    element.required = state.required;
    saved.delete(element);
  }
  function preserve(element, value) {
    const old = saved.get(element);
    const required = old ? old.required : element.required;
    clear(element);
    Array.from(element.options).forEach(function (option) {
      if (isTechnical(catalog(element), option.value)) option.remove();
    });
    let placeholder = Array.from(element.options).find(function (option) {
      return option.value === '' || option.value === '0';
    });
    if (!placeholder) {
      placeholder = document.createElement('option');
      placeholder.value = '';
      placeholder.textContent = 'Seleccione';
      element.prepend(placeholder);
    }
    originalSet.call(hooks, element, placeholder.value);
    const notice = document.createElement('p');
    notice.className = 'small text-muted mt-1 mb-0 catalog-reference-retired';
    notice.textContent = 'Valor actual: Sin asignar. Puede elegir una nueva opción.';
    element.insertAdjacentElement('afterend', notice);
    element.required = false;
    saved.set(element, { id: String(value), notice: notice, required: required });
  }
  hooks.get = function (element) {
    const value = originalGet.call(this, element);
    const state = saved.get(element);
    return state && (value === null || value === '' || value === '0') ? state.id : value;
  };
  hooks.set = function (element, value) {
    if (catalog(element) && isTechnical(catalog(element), value)) {
      preserve(element, value);
      return [String(value)];
    }
    clear(element);
    return originalSet.call(this, element, value);
  };
  function filterOptions() {
    document.querySelectorAll('select').forEach(function (element) {
      const name = catalog(element);
      if (!name) return;
      const current = element.value;
      if (isTechnical(name, current)) { preserve(element, current); return; }
      Array.from(element.options).forEach(function (option) {
        if (isTechnical(name, option.value)) option.remove();
      });
    });
  }
  document.addEventListener('change', function (event) {
    const element = event.target;
    if (element instanceof HTMLSelectElement && element.value !== '' && element.value !== '0'
      && !isTechnical(catalog(element), element.value)) clear(element);
  }, true);
  document.addEventListener('reset', function (event) {
    event.target.querySelectorAll('select').forEach(clear);
  }, true);
  new MutationObserver(filterOptions).observe(document.body, { childList: true, subtree: true });
  window.CatalogReferencesUI = { technical: isTechnical };
  filterOptions();
}());
