document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itemForm');
    const cards = document.querySelectorAll('.card');

    // Stagger animation entry speeds for grid lookups
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.06}s`;
    });

    if (form) {
        const button = form.querySelector('button');
        form.addEventListener('submit', () => {
            button.textContent = 'Posting...';
            button.style.opacity = '0.7';
            button.style.pointerEvents = 'none';
        });
    }
});