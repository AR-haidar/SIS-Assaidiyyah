const choice = document.querySelector('[data-keuangan-method-choice]');

if (choice) {
    const continueLink = document.querySelector('[data-payment-method-continue]');
    const tunaiUrl = choice.dataset.tunaiUrl;
    const qrisUrl = choice.dataset.qrisUrl;

    function updateChoice() {
        const selected = choice.querySelector('input[name="metode_pembayaran"]:checked');
        choice.querySelectorAll('.keuangan-method-choice-card').forEach(card => {
            card.classList.toggle('is-selected', card.querySelector('input') === selected);
        });
        if (continueLink) continueLink.href = selected?.value === 'qris' && qrisUrl ? qrisUrl : tunaiUrl;
    }

    choice.addEventListener('change', updateChoice);
    updateChoice();
}
