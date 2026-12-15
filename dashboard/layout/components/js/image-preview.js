document.addEventListener('DOMContentLoaded', function() {
document.querySelectorAll('input[type="file"][data-image-preview]').forEach(function(input) {
    const preview = document.createElement('img');
    let previewUrl = null;
    preview.alt = input.dataset.imagePreviewAlt || 'Preview gambar';
    preview.className = 'mt-3 hidden max-h-56 max-w-full rounded-xl border border-gray-200 object-cover';
    input.insertAdjacentElement('afterend', preview);

    input.addEventListener('change', function() {
      if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
        previewUrl = null;
      }

      const file = input.files[0];
      if (!file) {
        preview.removeAttribute('src');
        preview.classList.add('hidden');
        return;
      }

      previewUrl = URL.createObjectURL(file);
      preview.src = previewUrl;
      preview.classList.remove('hidden');
    });

    window.addEventListener('beforeunload', function() {
      if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
      }
    });
  });
});
