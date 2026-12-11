'use strict';

const menuButton = document.querySelector('.menu-toggle');
const menu = document.querySelector('#main-nav');
const mobileMenu = window.matchMedia('(max-width: 740px)');

function setMenu(open) {
    menuButton.setAttribute('aria-expanded', String(open));
    menu.classList.toggle('is-open', open);
}

function updateMenu() {
    const buttonHadFocus = document.activeElement === menuButton;
    const linkHadFocus = menu.contains(document.activeElement);
    setMenu(false);
    menuButton.hidden = !mobileMenu.matches;
    if (mobileMenu.matches && linkHadFocus) {
        menuButton.focus();
    } else if (!mobileMenu.matches && buttonHadFocus) {
        menu.querySelector('a').focus();
    }
}

menuButton.closest('.header').classList.add('is-enhanced');
menuButton.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') === 'false'));
menu.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (link && mobileMenu.matches) {
        setMenu(false);
        const destination = document.querySelector(link.hash);
        destination.tabIndex = -1;
        destination.focus({ preventScroll: true });
    }
});
menuButton.closest('.header').addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        menuButton.focus();
    }
});
mobileMenu.addEventListener('change', updateMenu);
updateMenu();

document.querySelectorAll('[data-comparison]').forEach((frame) => {
    const input = frame.querySelector('input');
    const updateSplit = () => frame.style.setProperty('--split', `${input.value}%`);
    input.addEventListener('input', updateSplit);
    updateSplit();
    frame.classList.add('is-active');
    input.hidden = false;
});

const lightbox = document.querySelector('#lightbox');
const tiles = [...document.querySelectorAll('[data-gallery-item]')];

if (typeof lightbox.showModal === 'function' && tiles.length > 0) {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const title = lightbox.querySelector('#lightbox-title');
    let current = 0;
    let opener;

    function showImage(index) {
        current = (index + tiles.length) % tiles.length;
        const tile = tiles[current];
        image.src = tile.href;
        image.alt = tile.querySelector('img').alt;
        title.textContent = tile.querySelector('[data-caption]').textContent;
    }

    tiles.forEach((tile, index) => {
        tile.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.altKey || event.shiftKey) return;
            event.preventDefault();
            opener = tile;
            showImage(index);
            lightbox.showModal();
        });
    });

    lightbox.querySelectorAll('[data-step]').forEach((button) => {
        button.addEventListener('click', () => showImage(current + Number(button.dataset.step)));
    });
    lightbox.querySelector('[data-close]').addEventListener('click', () => lightbox.close());
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) lightbox.close();
    });
    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            showImage(current + (event.key === 'ArrowLeft' ? -1 : 1));
        }
    });
    lightbox.addEventListener('close', () => opener?.focus({ preventScroll: true }));
}
