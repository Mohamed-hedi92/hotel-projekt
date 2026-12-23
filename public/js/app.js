'use strict';

// Menü auf kleinen Bildschirmen auf- und zuklappen
const toggle = document.querySelector('.nav-toggle');

toggle.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!open));
});

// Vor dem Löschen nachfragen
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// Preisvorschau im Buchungsformular. Der Server rechnet den gültigen Preis selbst.
const booking = document.querySelector('form[data-booking]');

if (booking) {
    const { kategorie, anreise, abreise, zimmer } = booking.elements;
    const output = document.querySelector('#preis');
    const euro = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR' });
    const dayInMs = 24 * 60 * 60 * 1000;

    const update = () => {
        if (anreise.value) {
            const nextDay = new Date(anreise.valueAsNumber + dayInMs);
            abreise.min = nextDay.toISOString().slice(0, 10);
        }

        const price = Number(kategorie.selectedOptions[0].dataset.preis);
        const nights = Math.round((abreise.valueAsNumber - anreise.valueAsNumber) / dayInMs);
        const rooms = Number(zimmer.value);

        output.textContent = price > 0 && nights > 0 && rooms > 0
            ? `${nights} ${nights === 1 ? 'Nacht' : 'Nächte'}, ${rooms} Zimmer: ${euro.format(price * nights * rooms / 100)}`
            : '';
    };

    booking.addEventListener('input', update);
    update();
}
