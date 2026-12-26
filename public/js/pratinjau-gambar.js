(function () {
  document.querySelectorAll('[data-image-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var files = input.files ? Array.from(input.files) : [];
      var field = input.closest('.field');
      var preview = field ? field.querySelector('[data-image-preview-container]') : null;
      if (!preview) preview = input.closest('form').querySelector('.profile-image-preview');
      if (!files.length || !preview) return;

      preview.querySelectorAll('img[data-preview-url]').forEach(function (image) {
        URL.revokeObjectURL(image.dataset.previewUrl);
      });
      if (preview.classList.contains('profile-image-preview')) preview.querySelectorAll('img').forEach(function (image) { image.remove(); });
      else preview.replaceChildren();

      files.forEach(function (file) {
        var image = document.createElement('img');
        image.alt = preview.classList.contains('profile-image-preview') ? 'Pratinjau foto profil' : 'Pratinjau ' + file.name;
        image.dataset.previewUrl = URL.createObjectURL(file);
        image.src = image.dataset.previewUrl;
        preview.appendChild(image);
      });
      preview.hidden = false;
      var fallback = preview.querySelector('.avatar-fallback');
      if (fallback) fallback.hidden = true;
    });
  });
})();