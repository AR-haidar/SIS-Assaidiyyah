const inputs = document.querySelectorAll('[data-keuangan-live-search]');

inputs.forEach(input => {
    const form = input.form;
    if (!form) return;

    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form.requestSubmit(), 300);
    });
});
