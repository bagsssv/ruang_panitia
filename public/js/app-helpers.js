function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('hidden');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('hidden');
}

function previewImageModal(imageUrl, title = 'Preview Lampiran') {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('imagePreviewTarget');
    const caption = document.getElementById('imagePreviewCaption');

    if (modal && img) {
        img.src = imageUrl;
        if (caption) caption.innerText = title;
        modal.classList.remove('hidden');
    }
}

document.addEventListener('submit', function (e) {
    const confirmMessage = e.target.getAttribute('data-confirm');
    if (confirmMessage && !confirm(confirmMessage)) {
        e.preventDefault();
    }
});