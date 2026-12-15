import { getFileValidationMessage } from './file-validation';

const characterCount = new Intl.NumberFormat('id-ID');
const messageDuration = 4000;


function bindCharacterLimit(field) {
    const counter = document.getElementById(field.dataset.characterCounter);
    const feedback = document.getElementById(field.dataset.characterFeedback);
    const maximum = field.maxLength;
    const limitMessage = `Batas ${characterCount.format(maximum)} karakter sudah tercapai.`;
    let noticeTimer;

    function setLimitNotice(visible) {
        field.classList.toggle('form-field-limit-reached', visible);
        counter.classList.toggle('form-field-counter--limit', visible);
        feedback.textContent = visible ? limitMessage : '';
        feedback.hidden = !visible;
    }

    function showLimitNotice() {
        clearTimeout(noticeTimer);
        setLimitNotice(true);
        noticeTimer = setTimeout(() => setLimitNotice(false), messageDuration);
    }

    function updateCounter() {
        counter.textContent = `${characterCount.format(field.value.length)} / ${characterCount.format(maximum)} karakter`;
    }

    updateCounter();
    field.addEventListener('input', () => {
        updateCounter();

        if (field.value.length >= maximum) {
            showLimitNotice();
        } else {
            clearTimeout(noticeTimer);
            setLimitNotice(false);
        }
    });
    field.addEventListener('beforeinput', (event) => {
        if (event.inputType.startsWith('insert') && field.value.length >= maximum
            && field.selectionStart === field.selectionEnd) {
            showLimitNotice();
        }
    });
}

const initialized = new WeakSet();
const feedbackNodes = new WeakMap();
const states = new WeakMap();
let nextFieldId = 0;
const serverErrors = JSON.parse(document.querySelector('[data-field-errors]')?.dataset.errors ?? '{}');

function feedbackFor(field) {
    if (feedbackNodes.has(field)) return feedbackNodes.get(field);
    const ids = field.getAttribute('aria-describedby')?.split(/\s+/) ?? [];
    const describedError = ids.map((id) => document.getElementById(id)).find((element) => element?.matches(
        '.form-field-message, .landing-field-error, .field-error-text, [role="alert"]',
    ));
    const customError = field.dataset.validationError || field.dataset.fileFeedback;
    const feedback = (customError && document.getElementById(customError)) || describedError || document.createElement('span');
    if (!feedback.isConnected) {
        feedback.id = 'field-error-' + ++nextFieldId;
        feedback.hidden = true;
        feedback.setAttribute('role', 'alert');
        const group = field.closest('[data-validation-surface], [data-teacher-upload], .input-wrapper, .tagihan-drop');
        (group || field).after(feedback);
    }
    feedback.classList.add('form-field-message');
    if (!ids.includes(feedback.id)) field.setAttribute('aria-describedby', [...ids, feedback.id].join(' '));
    feedbackNodes.set(field, feedback);
    return feedback;
}

export function showFieldMessage(field, message) {
    const feedback = feedbackFor(field);
    feedback.textContent = message;
    feedback.hidden = !message;
    field.classList.toggle('form-field-error-visible', Boolean(message));
    if (message) field.setAttribute('aria-invalid', 'true');
    else field.removeAttribute('aria-invalid');
}

function validateField(field, showAllErrors) {
    const { validity, dataset } = field;
    const textIsBlank = field.required && ['text', 'textarea'].includes(field.type) && !field.value.trim();
    let message = '';

    if (field.matches('input[type="file"]:is([data-file-max-bytes], [accept])')) {
        message = getFileValidationMessage(field);
        field.setCustomValidity(message);
    }

    if (showAllErrors && (validity.valueMissing || textIsBlank)) {
        message = dataset.requiredMessage || (field.name === 'nama_lengkap'
            ? 'Nama wajib diisi.'
            : field.name === 'nominal' ? 'Nominal pembayaran harus diisi.' : 'Kolom ini wajib diisi.');
    } else if (showAllErrors && field.maxLength >= 0 && field.value.length > field.maxLength) {
        message = 'Maksimal ' + characterCount.format(field.maxLength) + ' karakter.';
    } else if (showAllErrors && !message && !validity.valid) {
        message = dataset.invalidMessage || (validity.typeMismatch && field.type === 'email'
            ? 'Format email tidak valid.' : field.validationMessage);
    }

    if (message || feedbackNodes.has(field)) showFieldMessage(field, message);
    return !message;
}

const fieldsFor = (form) => [...form.elements].filter((field) =>
    field.matches('input, select, textarea') && field.willValidate
    && (field.getClientRects().length || (field.type === 'file' && field.files.length && form.getClientRects().length)));

function prepareInlineForm(form) {
    if (initialized.has(form)) return;
    initialized.add(form);
    form.noValidate = true;
    form.setAttribute('data-inline-validation', '');
    const state = { attempted: false };
    states.set(form, state);

    for (const field of fieldsFor(form)) {
        const name = field.name?.replace(/\[([^\]]*)\]/g, '.$1');
        const serverMessage = form.matches('[method="post" i]') && serverErrors[name]?.[0];
        const existing = document.getElementById(field.dataset.validationError ?? '')?.textContent.trim();
        if (existing || serverMessage) showFieldMessage(field, existing || serverMessage);
    }

    for (const field of form.querySelectorAll('[maxlength][data-character-counter]')) {
        bindCharacterLimit(field);
    }

    function updateField(event) {
        const field = event.target;
        if (!fieldsFor(form).includes(field)) return;
        const revisit = state.attempted || field.getAttribute('aria-invalid') === 'true' || event.type === 'focusout';
        if (revisit || field.type === 'file') validateField(field, revisit);
    }

    form.addEventListener('input', updateField);
    form.addEventListener('change', updateField);
    form.addEventListener('focusout', (event) => {
        if (event.target.value || feedbackNodes.has(event.target)) updateField(event);
    });
    form.addEventListener('reset', () => {
        state.attempted = false;
        for (const field of fieldsFor(form)) {
            field.setCustomValidity('');
            if (feedbackNodes.has(field)) showFieldMessage(field, '');
        }
    });
}

export function validateInlineForm(form) {
    prepareInlineForm(form);
    states.get(form).attempted = true;
    const invalidFields = fieldsFor(form).filter((field) => !validateField(field, true));
    invalidFields[0]?.focus();
    return invalidFields.length === 0;
}

const isRevampRole = document.body?.matches('.guru-page, .kepala-sekolah-page, .operator-page, .wali-page') ?? false;
const inlineSelector = isRevampRole
    ? 'form[data-inline-validation]:not([data-proof-form])'
    : 'form:is([method="post" i], [data-inline-validation], [data-confirm-action]):not([data-proof-form])';

for (const form of document.querySelectorAll(inlineSelector)) {
    prepareInlineForm(form);
}
