(function () {
  var container = document.getElementById('chat-messages');
  if (!container) return;

  var conversationId = container.dataset.conversation;
  var currentUser = Number(container.dataset.user);
  var chatPage = container.closest('.chat-page');
  var messagesUrl = '/chat/' + conversationId + '/messages';
  var sendUrl = messagesUrl;
  var lastId = 0;
  var initialLoad = true;
  var isSending = false;
  var newMessageNotice = null;

  document.querySelectorAll('[data-chat-list-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (!chatPage) return;
      var isOpen = chatPage.classList.toggle('chat-show-list');
      document.querySelectorAll('[data-chat-list-toggle]').forEach(function (toggle) {
        toggle.setAttribute('aria-expanded', String(isOpen));
      });
    });
  });

  function escapeHtml(value) {
    var div = document.createElement('div');
    div.textContent = value;
    return div.innerHTML;
  }

  function messageMarkup(message) {
    return '<div class="chat-bubble-text">' + escapeHtml(message.message) + '</div><div class="chat-bubble-meta">' +
      (message.sender_name ? '<span class="chat-sender">' + escapeHtml(message.sender_name) + '</span>' : '') +
      '<span class="chat-meta-detail"><time>' + escapeHtml(message.time || '') + '</time>' +
      (message.read ? '<span class="chat-read">dibaca</span>' : '') + '</span></div>';
  }

  function isNearBottom() {
    return container.scrollHeight - container.scrollTop - container.clientHeight < 120;
  }

  function localDateLabel(value) {
    var parts = String(value || '').split('-').map(Number);
    if (parts.length !== 3 || parts.some(function (part) { return !part; })) return value || '';

    var messageDate = new Date(parts[0], parts[1] - 1, parts[2]);
    var today = new Date();
    today.setHours(0, 0, 0, 0);
    var comparisonDate = new Date(messageDate);
    comparisonDate.setHours(0, 0, 0, 0);
    var daysAgo = Math.round((today - comparisonDate) / 86400000);

    if (daysAgo === 0) return 'Hari ini';
    if (daysAgo === 1) return 'Kemarin';
    return new Intl.DateTimeFormat('id-ID', {
      day: 'numeric', month: 'long', year: 'numeric'
    }).format(messageDate);
  }

  function renderEmptyMessages() {
    container.innerHTML = '<div class="chat-empty-messages"><svg class="i" aria-hidden="true"><use href="#i-chat"></use></svg><b>Belum ada pesan</b><span>Mulai percakapan dengan mengirim pesan pertama.</span></div>';
  }

  function ensureNotice() {
    if (newMessageNotice) return;
    newMessageNotice = document.createElement('button');
    newMessageNotice.type = 'button';
    newMessageNotice.className = 'chat-new-message';
    newMessageNotice.textContent = 'Pesan baru ↓';
    newMessageNotice.addEventListener('click', function () {
      container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
      newMessageNotice.remove();
      newMessageNotice = null;
    });
    container.parentElement.appendChild(newMessageNotice);
  }

  function ensureDate(message) {
    var dateLabel = container.querySelector('[data-date-label="' + message.date + '"]');
    if (dateLabel) return;

    var lastBubble = container.querySelector('.chat-bubble:last-of-type');
    var lastDate = lastBubble ? lastBubble.dataset.date : '';
    if (lastDate !== message.date) {
      var date = document.createElement('div');
      date.className = 'chat-date';
      date.dataset.dateLabel = message.date;
      date.textContent = localDateLabel(message.date);
      container.appendChild(date);
    }
  }

  function appendMessage(message, forceBottom) {
    var id = Number(message.id);
    if (!id || container.querySelector('[data-message-id="' + id + '"]')) return;

    var wasNearBottom = forceBottom || isNearBottom();
    var emptyState = container.querySelector('.chat-empty-messages');
    if (emptyState) emptyState.remove();
    ensureDate(message);

    var bubble = document.createElement('div');
    bubble.className = 'chat-bubble ' + (Number(message.sender_id) === currentUser ? 'outgoing' : 'incoming');
    bubble.dataset.messageId = id;
    bubble.dataset.date = message.date;
    bubble.innerHTML = messageMarkup(message);
    container.appendChild(bubble);
    lastId = Math.max(lastId, id);

    if (wasNearBottom || initialLoad) {
      container.scrollTop = container.scrollHeight;
      if (newMessageNotice) {
        newMessageNotice.remove();
        newMessageNotice = null;
      }
    } else if (Number(message.sender_id) !== currentUser) {
      ensureNotice();
    }
  }

  function renderMessages(messages) {
    var sorted = messages.slice().sort(function (a, b) {
      var dateCompare = String(a.date || '').localeCompare(String(b.date || ''));
      if (dateCompare !== 0) return dateCompare;
      var timeCompare = String(a.time || '').localeCompare(String(b.time || ''));
      if (timeCompare !== 0) return timeCompare;
      return Number(a.id) - Number(b.id);
    });

    container.innerHTML = '';
    if (!sorted.length) {
      renderEmptyMessages();
      initialLoad = false;
      return;
    }

    var previousDate = '';
    sorted.forEach(function (message) {
      if (message.date !== previousDate) {
        var date = document.createElement('div');
        date.className = 'chat-date';
        date.dataset.dateLabel = message.date;
        date.textContent = localDateLabel(message.date);
        container.appendChild(date);
        previousDate = message.date;
      }

      var bubble = document.createElement('div');
      bubble.className = 'chat-bubble ' + (Number(message.sender_id) === currentUser ? 'outgoing' : 'incoming');
      bubble.dataset.messageId = message.id;
      bubble.dataset.date = message.date;
      bubble.innerHTML = messageMarkup(message);
      container.appendChild(bubble);
      lastId = Math.max(lastId, Number(message.id));
    });

    container.scrollTop = container.scrollHeight;
    initialLoad = false;
  }

  function loadMessages() {
    var wasNearBottom = isNearBottom();
    fetch(messagesUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (response) { if (!response.ok) throw new Error('Gagal memuat pesan'); return response.json(); })
      .then(function (data) {
        if (!data.messages) return;
        if (initialLoad) {
          renderMessages(data.messages);
          return;
        }

        data.messages.forEach(function (message) {
          if (Number(message.id) > lastId) appendMessage(message, wasNearBottom);
        });
      })
      .catch(function () {});
  }

  container.addEventListener('scroll', function () {
    if (isNearBottom() && newMessageNotice) {
      newMessageNotice.remove();
      newMessageNotice = null;
    }
  });

  loadMessages();
  setInterval(loadMessages, 3000);

  if (window.Pusher) {
    var pusher = new window.Pusher('pengaduan-key', {
      wsHost: '127.0.0.1', wsPort: 8080, wssPort: 8080,
      forceTLS: false, enabledTransports: ['ws', 'wss'],
      authEndpoint: '/broadcasting/auth',
      auth: { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' } }
    });
    var channel = pusher.subscribe('private-complaint.' + conversationId);
    channel.bind('ComplaintMessageSent', loadMessages);
  }

  var form = document.getElementById('chat-form');
  var textarea = document.getElementById('chat-text');

  if (form && textarea) {
    function resizeTextarea() {
      textarea.style.height = 'auto';
      textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
    }
    textarea.addEventListener('input', resizeTextarea);

    textarea.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        if (!isSending) form.requestSubmit();
      }
    });

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var message = textarea.value.trim();
      if (!message || isSending) return;

      isSending = true;
      var submitButton = form.querySelector('button[type="submit"]');
      if (submitButton) {
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
      }
      var token = form.querySelector('[name="_token"]')?.value;

      fetch(sendUrl, {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token || '' },
        body: JSON.stringify({ pesan: message })
      }).then(function (response) {
        if (!response.ok) throw new Error('Pesan gagal dikirim');
        return response.json();
      }).then(function (data) {
        appendMessage(data.message, true);
        textarea.value = '';
        textarea.style.height = 'auto';
      }).catch(function () {
        // Keep a server-authoritative retry opportunity; polling will reconcile any accepted message.
      }).finally(function () {
        isSending = false;
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.removeAttribute('aria-busy');
        }
      });
    });
  }

  var search = document.getElementById('chat-search');
  if (search) {
    search.addEventListener('input', function () {
      var keyword = search.value.toLowerCase().trim();
      document.querySelectorAll('[data-chat-search]').forEach(function (item) {
        item.style.display = !keyword || item.dataset.chatSearch.includes(keyword) ? '' : 'none';
      });
    });
  }
})();
