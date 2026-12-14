document.addEventListener('click', event => {
    const openButton = event.target.closest('[data-open-qris]');
    if (openButton) {
        document.getElementById(openButton.dataset.openQris)?.showModal();
        return;
    }

    if (event.target.closest('[data-close-qris]')) {
        event.target.closest('dialog')?.close();
    }
});

document.querySelectorAll('[data-payment-method]').forEach(select => {
    const row = select.closest('tr');
    const cash = row?.querySelector('[data-payment-cash]');
    const qris = row?.querySelector('[data-payment-qris]');
    const update = () => {
        const useQris = select.value === 'qris';
        if (cash) cash.hidden = useQris;
        if (qris) qris.hidden = !useQris;
    };

    select.addEventListener('change', update);
    update();
});

document.querySelectorAll('.keuangan-qris-dialog').forEach(dialog => {
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
});
