const inquiryLink = document.querySelector('#header-menu a[href$="#inquiry"]');

inquiryLink?.addEventListener('click', () => {
    if (headerMenuButton?.getAttribute('aria-expanded') === 'true') {
        headerMenuButton.click();
    }
});

const propertyGallery = document.querySelector('[data-property-gallery]');

if (propertyGallery) {
    const photos = JSON.parse(propertyGallery.dataset.propertyGallery);
    const dialog = propertyGallery.querySelector('dialog');
    const image = dialog.querySelector('[data-gallery-image]');
    const count = dialog.querySelector('[data-photo-count]');
    let currentIndex = 0;

    function showPhoto(index) {
        currentIndex = (index + photos.length) % photos.length;
        const photo = photos[currentIndex];
        image.src = photo.url;
        image.alt = photo.alt || `Property photo ${currentIndex + 1}`;
        count.textContent = `${currentIndex + 1} / ${photos.length}`;
    }

    propertyGallery.addEventListener('click', (event) => {
        const link = event.target.closest('[data-photo-index]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        showPhoto(Number(link.dataset.photoIndex));
        dialog.showModal();
    });

    dialog.addEventListener('click', (event) => {
        const button = event.target.closest('[data-photo-step]');
        if (button) showPhoto(currentIndex + Number(button.dataset.photoStep));
        if (event.target === dialog) {
            const bounds = dialog.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right ||
                event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') showPhoto(currentIndex - 1);
        if (event.key === 'ArrowRight') showPhoto(currentIndex + 1);
    });
}

const propertySort = document.querySelector('.property-sort');

if (propertySort) {
    document.addEventListener('click', (event) => {
        if (event.target.closest('.property-sort .select__button')) {
            propertySort.closest('form').requestSubmit();
        }
    });
}

const officeMap = document.querySelector('[data-office-map]');

if (officeMap) {
    const mapImage = officeMap.querySelector('img');
    const zoomIn = officeMap.querySelector('[data-zoom="plus"]');
    const zoomOut = officeMap.querySelector('[data-zoom="minus"]');
    let zoom = 1;

    function setZoom(value) {
        zoom = value;
        mapImage.style.transform = `scale(${zoom})`;
        zoomIn.disabled = zoom === 3;
        zoomOut.disabled = zoom === 1;
    }

    setZoom(zoom);
    zoomIn.addEventListener('click', () => setZoom(zoom + 0.5));
    zoomOut.addEventListener('click', () => setZoom(zoom - 0.5));
}
