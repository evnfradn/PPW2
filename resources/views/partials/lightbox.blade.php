<!-- Gallery Lightbox Modal -->
<div id="galleryLightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Preview Galeri">
    <div class="lightbox-dialog">
        <div class="lightbox-bar">
            <strong id="lightboxCounter" class="lightbox-counter">1 / 1</strong>
            <button type="button" id="lightboxClose" class="btn btn-secondary btn-sm">Tutup</button>
        </div>
        <div class="lightbox-stage">
            <img id="lightboxImage" src="" alt="Preview" width="900" height="600">
        </div>
        <div class="lightbox-foot">
            <p id="lightboxCaption" class="lightbox-caption"></p>
            <div class="lightbox-nav">
                <button type="button" id="lightboxPrev" class="btn btn-secondary btn-sm">Sebelumnya</button>
                <button type="button" id="lightboxNext" class="btn btn-primary btn-sm">Berikutnya</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const triggers = Array.from(document.querySelectorAll('.gallery-lightbox-trigger'));
    const modal = document.getElementById('galleryLightbox');
    const imgEl = document.getElementById('lightboxImage');
    const captionEl = document.getElementById('lightboxCaption');
    const counterEl = document.getElementById('lightboxCounter');
    const closeBtn = document.getElementById('lightboxClose');
    const prevBtn = document.getElementById('lightboxPrev');
    const nextBtn = document.getElementById('lightboxNext');

    if (!modal || triggers.length === 0) return;

    let currentIndex = 0;

    function openAt(index) {
        currentIndex = (index + triggers.length) % triggers.length;
        const item = triggers[currentIndex];
        imgEl.src = item.dataset.src || '';
        imgEl.alt = item.dataset.caption || 'Preview Galeri';
        captionEl.textContent = item.dataset.caption || '';
        counterEl.textContent = `${currentIndex + 1} / ${triggers.length}`;
        modal.style.display = 'flex';
        closeBtn.focus();
    }

    function closeModal() {
        modal.style.display = 'none';
        triggers[currentIndex].focus();
    }

    triggers.forEach((btn, idx) => btn.addEventListener('click', () => openAt(idx)));
    closeBtn.addEventListener('click', closeModal);
    prevBtn.addEventListener('click', () => openAt(currentIndex - 1));
    nextBtn.addEventListener('click', () => openAt(currentIndex + 1));
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    const focusables = [closeBtn, prevBtn, nextBtn];

    document.addEventListener('keydown', (e) => {
        if (modal.style.display !== 'flex') return;
        if (e.key === 'Tab') {
            // Jebakan fokus
            e.preventDefault();
            const i = focusables.indexOf(document.activeElement);
            const next = e.shiftKey ? (i <= 0 ? focusables.length - 1 : i - 1) : (i === focusables.length - 1 ? 0 : i + 1);
            focusables[next].focus();
        }
        if (e.key === 'Escape') closeModal();
        if (e.key === 'ArrowLeft') openAt(currentIndex - 1);
        if (e.key === 'ArrowRight') openAt(currentIndex + 1);
    });
});
</script>
