(function () {
  function openModal(id) {
    var modal = document.getElementById(id);
    if (!modal) return;

    if (modal.classList.contains('modal')) {
      if (typeof window.openBootstrapModal === 'function' && window.openBootstrapModal(modal)) return;
    }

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

  document.querySelectorAll('.modal form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var modal = form.closest('.modal');
      var modalInput = form.querySelector('[name="_modal"]');
      if (modal && modalInput) modalInput.value = modal.id;
    });
  });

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

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-detail]');
    if (!button) return;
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

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-edit]');
    if (!button) return;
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

    var password = form.querySelector('input[type="password"]');
    if (password) password.value = '';
    openModal(modal.id);
  });

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-delete]');
    if (!button) return;
    var modal = document.getElementById(button.dataset.deleteTarget);
    var form = modal ? modal.querySelector('[data-delete-form]') : null;
    var text = modal ? modal.querySelector('[data-delete-text]') : null;
    if (!form) return;

    form.action = button.dataset.deleteUrl;
    if (text) text.textContent = button.dataset.deleteMessage || 'Data ini akan dihapus dan tidak dapat digunakan kembali.';
    openModal(modal.id);
  });

  document.querySelectorAll('[data-master-reset]').forEach(function (button) {
    button.addEventListener('click', function () {
      window.location.href = button.dataset.masterReset;
    });
  });

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-toggle-status]');
    if (!button || button.disabled) return;

    var modal = document.getElementById('m-user-status');
    var form = modal ? modal.querySelector('#m-user-status-form') : null;
    if (!modal || !form) return;

    form.action = button.dataset.toggleStatus;
    form.elements.status.value = button.dataset.status;
    var text = modal.querySelector('[data-status-confirm-text]');
    var confirmButton = modal.querySelector('[data-status-confirm-button]');
    if (text) text.textContent = button.dataset.statusMessage;
    if (confirmButton) {
      confirmButton.textContent = button.dataset.status === 'aktif' ? 'Aktifkan akun' : 'Nonaktifkan akun';
      confirmButton.className = button.dataset.status === 'aktif'
        ? 'btn btn-success'
        : 'btn btn-danger';
    }
    openModal(modal.id);
  });

  var statusForm = document.getElementById('m-user-status-form');
  if (statusForm) {
    statusForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var submitButton = statusForm.querySelector('[type="submit"]');
      if (submitButton) submitButton.disabled = true;

      fetch(statusForm.action, {
        method: 'PATCH',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: new URLSearchParams(new FormData(statusForm))
      }).then(function (response) {
        return response.json().then(function (payload) {
          if (!response.ok) throw new Error(payload.message || 'Status akun gagal diubah.');
          return payload;
        });
      }).then(function (payload) {
        var filterForm = document.querySelector('[data-user-filter-form]');
        if (filterForm) fetchUsers(filterForm);
        if (window.toast) window.toast(payload.message);
        var modal = document.getElementById('m-user-status');
        if (modal) {
          var instance = window.bootstrap && window.bootstrap.Modal
            ? window.bootstrap.Modal.getInstance(modal)
            : null;
          if (instance) instance.hide();
          else if (typeof window.closeBootstrapModal === 'function') window.closeBootstrapModal(modal);
        }
      }).catch(function (error) {
        if (window.toast) window.toast(error.message);
      }).finally(function () {
        if (submitButton) submitButton.disabled = false;
      });
    });
  }

  var userFilterTimer;
  var userSearchController;
  var userRequestSequence = 0;

  var filterLabels = {
    q: 'Pencarian data',
    role: 'Filter berdasarkan role',
    status: 'Filter berdasarkan status',
    sort: 'Urutkan berdasarkan',
    kelas: 'Filter berdasarkan kelas',
    kategori: 'Filter berdasarkan kategori',
    lokasi: 'Filter berdasarkan lokasi',
    jenis: 'Filter berdasarkan jenis',
    kondisi: 'Filter berdasarkan kondisi',
    hak: 'Filter berdasarkan jabatan',
    tanggal: 'Filter berdasarkan tanggal',
    dari: 'Tanggal dari',
    sampai: 'Tanggal sampai',
    per_page: 'Jumlah data',
  };

  document.querySelectorAll('.master-filter-form').forEach(function (form, formIndex) {
    Array.from(form.children).forEach(function (control, controlIndex) {
      if (control.matches('.search-field')) {
        var search = control.querySelector('input[type="search"]');
        if (search) {
          search.classList.add('form-control');
          if (!control.querySelector('.form-label')) {
            var searchLabel = document.createElement('label');
            searchLabel.className = 'form-label';
            searchLabel.htmlFor = search.id || ('master-filter-' + formIndex + '-search');
            search.id = searchLabel.htmlFor;
            searchLabel.textContent = 'Pencarian data';
            control.insertBefore(searchLabel, search);
          }
        }
        return;
      }

      if (control.matches('select, input[type="date"], input[type="search"]')) {
        var name = control.name || '';
        var wrapper = document.createElement('div');
        wrapper.className = 'field';
        var label = document.createElement('label');
        label.className = 'form-label';
        label.htmlFor = control.id || ('master-filter-' + formIndex + '-' + controlIndex);
        control.id = label.htmlFor;
        label.textContent = filterLabels[name] || 'Filter berdasarkan ' + name.replaceAll('_', ' ');
        control.parentNode.insertBefore(wrapper, control);
        wrapper.append(label, control);
        control.classList.add(control.tagName === 'SELECT' ? 'form-select' : 'form-control');
        return;
      }

      if (control.matches('button[data-master-reset]')) {
        var resetWrapper = document.createElement('div');
        resetWrapper.className = 'field master-filter-reset';
        var spacer = document.createElement('label');
        spacer.className = 'form-label';
        spacer.setAttribute('aria-hidden', 'true');
        spacer.innerHTML = '&nbsp;';
        control.parentNode.insertBefore(resetWrapper, control);
        resetWrapper.append(spacer, control);
      }
    });
  });

  function updateUserStats(stats) {
    if (!stats) return;
    document.querySelectorAll('[data-user-stat="total"] [data-user-stat-value]').forEach(function (item) {
      item.textContent = stats.total;
    });
    document.querySelectorAll('[data-user-stat="aktif"] [data-user-stat-value]').forEach(function (item) {
      item.textContent = stats.aktif;
    });
  }

  function fetchUsers(form, urlOverride) {
    if (!form) return;
    var requestSequence = ++userRequestSequence;
    if (userSearchController) userSearchController.abort();
    userSearchController = new AbortController();

    var url;
    if (urlOverride) {
      url = new URL(urlOverride, window.location.origin);
      url.searchParams.set('page', url.searchParams.get('page') || '1');
    } else {
      var params = new URLSearchParams(new FormData(form));
      params.delete('page');
      url = new URL(form.action, window.location.origin);
      url.search = params.toString();
    }

    var loading = document.querySelector('[data-user-loading]');
    var results = document.querySelector('[data-user-results]');
    if (loading) loading.classList.remove('d-none');

    fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      signal: userSearchController.signal
    }).then(function (response) {
      if (!response.ok) throw new Error('Pencarian pengguna gagal.');
      return response.json();
    }).then(function (payload) {
      if (requestSequence !== userRequestSequence) return;
      if (results) results.innerHTML = payload.html;
      var summary = document.querySelector('[data-user-summary]');
      if (summary) summary.textContent = payload.summary;
      updateUserStats(payload.stats);
      if (window.history && urlOverride) window.history.replaceState({}, '', url.toString());
      else if (window.history) window.history.replaceState({}, '', url.toString());
    }).catch(function (error) {
      if (error.name !== 'AbortError' && window.toast) window.toast(error.message);
    }).finally(function () {
      if (requestSequence === userRequestSequence && loading) loading.classList.add('d-none');
    });
  }

  var liveTableRequests = new WeakMap();
  var liveTableTimers = new WeakMap();

  function fetchMasterTable(form, urlOverride) {
    if (!form) return;
    var previousRequest = liveTableRequests.get(form);
    if (previousRequest) previousRequest.abort();
    var controller = new AbortController();
    liveTableRequests.set(form, controller);

    var url;
    if (urlOverride) {
      url = new URL(urlOverride, window.location.origin);
    } else {
      var params = new URLSearchParams(new FormData(form));
      params.delete('page');
      url = new URL(form.action, window.location.origin);
      url.search = params.toString();
    }

    var card = form.closest('.master-data-card');
    if (!card) return;
    card.setAttribute('aria-busy', 'true');

    fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      signal: controller.signal
    }).then(function (response) {
      if (!response.ok) throw new Error('Data gagal dimuat.');
      return response.text();
    }).then(function (html) {
      if (liveTableRequests.get(form) !== controller) return;
      var parsed = new DOMParser().parseFromString(html, 'text/html');
      var nextCard = parsed.querySelector('.master-data-card');
      if (!nextCard) throw new Error('Bagian tabel hasil tidak ditemukan.');

      ['.master-filter-summary', '.tw', '.master-pagination'].forEach(function (selector) {
        var current = card.querySelector(selector);
        var next = nextCard.querySelector(selector);
        if (current && next) current.replaceWith(next);
        else if (current) current.remove();
        else if (next) card.appendChild(next);
      });
      window.history.replaceState({}, '', url.toString());
    }).catch(function (error) {
      if (error.name !== 'AbortError' && window.toast) window.toast(error.message);
    }).finally(function () {
      if (liveTableRequests.get(form) === controller) card.removeAttribute('aria-busy');
    });
  }

  function fetchLiveTable(form, urlOverride) {
    if (!form) return;
    var previousRequest = liveTableRequests.get(form);
    if (previousRequest) previousRequest.abort();
    var controller = new AbortController();
    liveTableRequests.set(form, controller);

    var url;
    if (urlOverride) {
      url = new URL(urlOverride, window.location.origin);
    } else {
      var params = new URLSearchParams(new FormData(form));
      params.delete('page');
      url = new URL(form.action, window.location.origin);
      url.search = params.toString();
    }

    var results = document.querySelector(form.dataset.liveResults || '[data-live-results]');
    if (!results) return;
    results.setAttribute('aria-busy', 'true');

    fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      signal: controller.signal
    }).then(function (response) {
      if (!response.ok) throw new Error('Data gagal dimuat.');
      return response.text();
    }).then(function (html) {
      if (liveTableRequests.get(form) !== controller) return;
      var documentResult = new DOMParser().parseFromString(html, 'text/html');
      var nextResults = documentResult.querySelector(form.dataset.liveResults || '[data-live-results]');
      if (!nextResults) throw new Error('Bagian tabel hasil tidak ditemukan.');
      results.replaceWith(nextResults);
      window.history.replaceState({}, '', url.toString());
    }).catch(function (error) {
      if (error.name !== 'AbortError' && window.toast) window.toast(error.message);
    }).finally(function () {
      if (liveTableRequests.get(form) === controller) {
        var currentResults = document.querySelector(form.dataset.liveResults || '[data-live-results]');
        if (currentResults) currentResults.removeAttribute('aria-busy');
      }
    });
  }

  document.querySelectorAll('[data-filter-form]').forEach(function (form) {
    form.querySelectorAll('select').forEach(function (select) {
      select.addEventListener('change', function () {
        if (form.matches('[data-user-filter-form]')) {
          fetchUsers(form);
          return;
        }
        if (form.matches('[data-live-table-form]') && form.dataset.liveResults) {
          fetchLiveTable(form);
          return;
        }
        if (form.classList.contains('master-filter-form') && form.closest('.master-data-card')) {
          fetchMasterTable(form);
          return;
        }

        var pageInput = form.querySelector('input[name="page"]');
        if (pageInput) pageInput.remove();
        form.submit();
      });
    });

    form.querySelectorAll('input[type="search"]').forEach(function (search) {
      search.addEventListener('input', function () {
        window.clearTimeout(userFilterTimer);
        userFilterTimer = window.setTimeout(function () {
          if (form.matches('[data-user-filter-form]')) {
            fetchUsers(form);
            return;
          }
          if (form.matches('[data-live-table-form]') && form.dataset.liveResults) {
            fetchLiveTable(form);
            return;
          }
          if (form.classList.contains('master-filter-form') && form.closest('.master-data-card')) {
            fetchMasterTable(form);
            return;
          }

          var pageInput = form.querySelector('input[name="page"]');
          if (pageInput) pageInput.remove();
          form.submit();
        }, 400);
      });
    });
  });

  document.addEventListener('click', function (event) {
    var paginationLink = event.target.closest('[data-user-pagination] a');
    if (paginationLink) {
      event.preventDefault();
      fetchUsers(document.querySelector('[data-user-filter-form]'), paginationLink.href);
      return;
    }

    var livePageLink = event.target.closest('[data-live-results] .pagination a');
    if (livePageLink) {
      event.preventDefault();
      fetchLiveTable(document.querySelector('[data-live-table-form]'), livePageLink.href);
      return;
    }

    var masterPageLink = event.target.closest('.master-data-card .master-pagination a');
    if (!masterPageLink) return;
    event.preventDefault();
    fetchMasterTable(masterPageLink.closest('.master-data-card').querySelector('[data-filter-form]'), masterPageLink.href);
  });
})();
