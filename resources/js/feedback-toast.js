for (const toast of document.querySelectorAll('[data-feedback-toast]')) {
    const dismiss = toast.querySelector('[data-feedback-dismiss]');
    dismiss.hidden = false;
    const timeout = Number(toast.dataset.feedbackTimeout);
    const timer = timeout > 0 ? setTimeout(() => toast.remove(), timeout) : undefined;
    dismiss.addEventListener('click', () => {
        clearTimeout(timer);
        toast.remove();
    });
}
