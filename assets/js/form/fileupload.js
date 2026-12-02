/*
 * The file upload with a preview: a ".file-upload" with "data-file-upload"
 * shows the image the user picked in its "img.file-upload-image", names
 * the file in ".file-upload-name" and gets the class "has-new". A button
 * with "data-file-upload-reset" takes the pick back and shows the current
 * image again.
 *
 * Before that the file is checked: against the types in the "accept" of
 * the input (mime types, "image/*" or extensions) and against
 * "data-max-size" in bytes. A file that fails is not kept; the message
 * stands in ".file-upload-error". "data-error-type" and "data-error-size"
 * set other messages, "%size%" and "%max%" stand for the sizes.
 *
 * Events on the ".file-upload", both bubble: "fileupload:pick" with
 * {file} in detail, "fileupload:reset".
 */
const formatSize = (bytes) => bytes >= 1048576
    ? `${(bytes / 1048576).toFixed(1).replace(/\.0$/, '')} MB`
    : `${Math.max(1, Math.round(bytes / 1024))} kB`;

const isAccepted = (file, accept) => {
    const types = accept.split(',').map((type) => type.trim().toLowerCase()).filter(Boolean);
    if (types.length === 0) {
        return true;
    }
    const name = file.name.toLowerCase();
    const mime = file.type.toLowerCase();

    return types.some((type) => {
        if (type.startsWith('.')) {
            return name.endsWith(type);
        }
        if (type.endsWith('/*')) {
            return mime.startsWith(type.slice(0, -1));
        }
        return mime === type;
    });
};

const showCurrent = (root) => {
    const image = root.querySelector('.file-upload-image');
    if (image && root.dataset.fileUploadUrl) {
        URL.revokeObjectURL(root.dataset.fileUploadUrl);
        delete root.dataset.fileUploadUrl;
    }
    if (image && 'fileUploadCurrent' in root.dataset) {
        const current = root.dataset.fileUploadCurrent;
        if (current) {
            image.src = current;
        } else {
            image.removeAttribute('src');
        }
        image.hidden = !current;
    }
    root.classList.remove('has-new');
    const status = root.querySelector('.file-upload-status');
    if (status) {
        status.hidden = true;
    }
};

const showError = (root, input, message) => {
    const error = root.querySelector('.file-upload-error');
    input.classList.toggle('is-invalid', message !== '');
    if (error) {
        error.textContent = message;
        error.hidden = message === '';
    }
};

document.addEventListener('change', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.type !== 'file') {
        return;
    }
    const root = input.closest('[data-file-upload]');
    if (!root) {
        return;
    }
    showError(root, input, '');
    const file = input.files[0];
    if (!file) {
        showCurrent(root);
        return;
    }
    const maxSize = parseInt(root.dataset.maxSize || '0', 10);
    let message = '';
    if (!isAccepted(file, input.accept || '')) {
        message = root.dataset.errorType || 'This type of file is not allowed.';
    } else if (maxSize > 0 && file.size > maxSize) {
        message = (root.dataset.errorSize || 'The file is too large (%size%). The largest size is %max%.')
            .replace('%size%', formatSize(file.size))
            .replace('%max%', formatSize(maxSize));
    }
    if (message !== '') {
        input.value = '';
        showCurrent(root);
        showError(root, input, message);
        return;
    }
    const image = root.querySelector('.file-upload-image');
    if (image && file.type.startsWith('image/')) {
        if (!('fileUploadCurrent' in root.dataset)) {
            root.dataset.fileUploadCurrent = image.hidden ? '' : (image.getAttribute('src') || '');
        }
        if (root.dataset.fileUploadUrl) {
            URL.revokeObjectURL(root.dataset.fileUploadUrl);
        }
        root.dataset.fileUploadUrl = URL.createObjectURL(file);
        image.src = root.dataset.fileUploadUrl;
        image.hidden = false;
    }
    const name = root.querySelector('.file-upload-name');
    if (name) {
        name.textContent = `${file.name} (${formatSize(file.size)})`;
    }
    const status = root.querySelector('.file-upload-status');
    if (status) {
        status.hidden = false;
    }
    root.classList.add('has-new');
    root.dispatchEvent(new CustomEvent('fileupload:pick', {bubbles: true, detail: {file}}));
});

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-file-upload-reset]');
    const root = button ? button.closest('[data-file-upload]') : null;
    if (!root) {
        return;
    }
    const input = root.querySelector('input[type="file"]');
    if (input) {
        input.value = '';
        showError(root, input, '');
        input.focus();
    }
    showCurrent(root);
    root.dispatchEvent(new CustomEvent('fileupload:reset', {bubbles: true}));
});
