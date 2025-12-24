document.addEventListener('DOMContentLoaded', () => {
    highlightExpiring();
    wireSearchInputs();
    wireTogglePanels();
});

function highlightExpiring() {
    const today = new Date();
    document.querySelectorAll('[data-expiry]').forEach(card => {
        const expiry = card.dataset.expiry;
        if (!expiry) {
            return;
        }

        const exp = new Date(expiry);
        const diffDays = Math.round((exp - today) / 86400000);

        if (diffDays < 0) {
            card.classList.add('is-overdue');
        } else if (diffDays <= 30) {
            card.classList.add('is-expiring');
        }
    });
}

function wireSearchInputs() {
    document.querySelectorAll('[data-role="search"]')
        .forEach(input => {
            const selector = input.dataset.target;
            const target = selector ? document.querySelector(selector) : null;

            if (!target) {
                return;
            }

            input.addEventListener('input', () => {
                const term = input.value.toLowerCase();
                target.querySelectorAll('[data-filterable]')
                    .forEach(card => {
                        const text = card.innerText.toLowerCase();
                        card.style.display = text.includes(term) ? '' : 'none';
                    });
            });
        });
}

function wireTogglePanels() {
    document.querySelectorAll('[data-toggle-target]').forEach(button => {
        button.addEventListener('click', () => {
            const selector = button.dataset.toggleTarget;
            const target = selector ? document.querySelector(selector) : null;
            if (!target) {
                return;
            }

            target.hidden = !target.hidden;
            if (!target.hidden) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}
