// main.js

// Auto-dismiss alerts after 4s
document.querySelectorAll('.alert').forEach(el => {
  setTimeout(() => el.remove(), 4000);
});

// Upload drag & drop
const dropzone = document.getElementById('dropzone');
const fileInput = document.getElementById('photo_file');
const previewImg = document.getElementById('preview-img');

if (dropzone && fileInput) {
  dropzone.addEventListener('click', () => fileInput.click());

  dropzone.addEventListener('dragover', e => {
    e.preventDefault();
    dropzone.classList.add('drag-over');
  });

  dropzone.addEventListener('dragleave', () => dropzone.classList.remove('drag-over'));

  dropzone.addEventListener('drop', e => {
    e.preventDefault();
    dropzone.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file) {
      fileInput.files = e.dataTransfer.files;
      showPreview(file);
    }
  });

  fileInput.addEventListener('change', () => {
    if (fileInput.files[0]) showPreview(fileInput.files[0]);
  });

  function showPreview(file) {
    const reader = new FileReader();
    reader.onload = e => {
      previewImg.src = e.target.result;
      previewImg.style.display = 'block';
      dropzone.querySelector('p').textContent = file.name;
    };
    reader.readAsDataURL(file);
  }
}

// Confirm delete
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm || 'Una uhakika?')) e.preventDefault();
  });
});

// Like button toggle
document.querySelectorAll('.like-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const photoId = btn.dataset.id;
    const res = await fetch(`${btn.dataset.url}?photo_id=${photoId}`, { method: 'POST' });
    const data = await res.json();
    if (data.liked !== undefined) {
      btn.classList.toggle('liked', data.liked);
      btn.querySelector('.like-count').textContent = data.count;
    }
  });
});

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = btn.dataset.tab;
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
    btn.classList.add('active');
    document.getElementById(target).style.display = 'block';
  });
});
// Show first tab
const firstPane = document.querySelector('.tab-pane');
if (firstPane) firstPane.style.display = 'block';
