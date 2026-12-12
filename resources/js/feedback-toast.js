for (const toast of document.querySelectorAll('[data-feedback-toast]')) {
    const dismiss = toast.querySelector('[data-feedback-dismiss]');
    dismiss.hidden = false;
    dismiss.addEventListener('click', () => toast.remove());
}
