(function () {
  function openModal(id) {
    var modal = document.getElementById(id);
    if (!modal) return;

    if (typeof window.openAppModal === 'function') {
      window.openAppModal(modal);
      return;
    }

    document.querySelectorAll('.ov.open').forEach(function (openModal) {
      openModal.classList.remove('open');
    });
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  document.querySelectorAll('.ov form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var modal = form.closest('.ov');
      var modalInput = form.querySelector('[name="_modal"]');
      if (modal && modalInput) modalInput.value = modal.id;
    });
  });

  var validationModal = document.querySelector('[name="_modal"]');
  var validationModalId = validationModal && validationModal.value
    ? validationModal.value
    : document.body.dataset.validationModal;

  if (validationModalId) {
    var targetModal = document.getElementById(validationModalId);
    if (targetModal) openModal(validationModalId);
  }

  document.querySelectorAll('[data-master-count]').forEach(function (element) {
    element.textContent = element.dataset.masterCount;
  });

  document.querySelectorAll('[data-detail]').forEach(function (button) {
    button.addEventListener('click', function () {
      var modal = document.getElementById(button.dataset.detailTarget);
      var grid = modal ? modal.querySelector('[data-detail-grid]') : null;
      if (!grid) return;

      var values;
      try {
        values = JSON.parse(button.dataset.detail);
      } catch (_) {
        values = [];
      }

      grid.innerHTML = values.map(function (item) {
        return '<div class="master-detail-item"><dt>' + item.label + '</dt><dd>' + (item.value || '-') + '</dd></div>';
      }).join('');
      openModal(modal.id);
    });
  });

  document.querySelectorAll('[data-edit]').forEach(function (button) {
    button.addEventListener('click', function () {
      var modal = document.getElementById(button.dataset.editTarget);
      var form = modal ? modal.querySelector('[data-edit-form]') : null;
      if (!form) return;

      var values;
      try {
        values = JSON.parse(button.dataset.edit);
      } catch (_) {
        values = {};
      }

      form.action = button.dataset.editUrl;
      Object.keys(values).forEach(function (name) {
        var field = form.elements[name];
        if (!field) return;
        field.value = values[name] == null ? '' : values[name];
      });

      if (values.id_lokasi) {
        var parentField = form.elements.parent_id;
        if (parentField) {
          Array.from(parentField.options).forEach(function (option) {
            if (option.value && Number(option.value) === Number(values.id_lokasi)) option.remove();
          });
        }
      }

      var password = form.querySelector('input[type="password"]');
      if (password) password.value = '';
      openModal(modal.id);
    });
  });

  document.querySelectorAll('[data-delete]').forEach(function (button) {
    button.addEventListener('click', function () {
      var modal = document.getElementById(button.dataset.deleteTarget);
      var form = modal ? modal.querySelector('[data-delete-form]') : null;
      var text = modal ? modal.querySelector('[data-delete-text]') : null;
      if (!form) return;

      form.action = button.dataset.deleteUrl;
      if (text) text.textContent = button.dataset.deleteMessage || 'Data ini akan dihapus dan tidak dapat digunakan kembali.';
      openModal(modal.id);
    });
  });

  document.querySelectorAll('[data-master-reset]').forEach(function (button) {
    button.addEventListener('click', function () {
      window.location.href = button.dataset.masterReset;
    });
  });

  document.querySelectorAll('[data-filter-form]').forEach(function (form) {
    form.querySelectorAll('select').forEach(function (select) {
      select.addEventListener('change', function () {
        var pageInput = form.querySelector('input[name="page"]');
        if (pageInput) pageInput.remove();
        form.submit();
      });
    });
  });
})();
