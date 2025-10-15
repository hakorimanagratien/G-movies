document.getElementById('videoInput')?.addEventListener('change', function(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('preview');
  const videoPreview = document.getElementById('videoPreview');

  if (file) {
    videoPreview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
  } else {
    preview.style.display = 'none';
  }
});
