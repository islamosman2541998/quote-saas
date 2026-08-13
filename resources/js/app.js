import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import toastr from 'toastr';
import Swal from 'sweetalert2';

window.toastr = toastr;
window.Swal = Swal;

const isRtl = document.documentElement.getAttribute('dir') === 'rtl';

toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: isRtl ? 'toast-top-left' : 'toast-top-right',
    timeOut: 4000,
    rtl: isRtl,
};

/**
 * Theme (light/dark) persistence.
 * Priority: localStorage > <html data-bs-theme> rendered by the server.
 */
const THEME_KEY = 'quote-saas-theme';

function applyTheme(theme) {
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.querySelectorAll('[data-theme-icon]').forEach((el) => {
        el.classList.toggle('d-none', el.dataset.themeIcon !== theme);
    });
}

function initTheme() {
    const stored = localStorage.getItem(THEME_KEY);
    if (stored) {
        applyTheme(stored);
    }
}

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    localStorage.setItem(THEME_KEY, next);
    applyTheme(next);

    fetch('/theme-preference', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        },
        body: JSON.stringify({ theme: next }),
    }).catch(() => {});
}

function initImagePreviews() {
    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.getElementById(input.dataset.imagePreview);
            const placeholder = document.getElementById(input.dataset.imagePlaceholder);
            const file = input.files?.[0];
            if (!file || !preview) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                placeholder?.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
}

/**
 * Scales the A4 quotation document down to fit narrow screens instead of
 * forcing horizontal scroll, by measuring the document's natural width
 * against its container and applying a CSS transform. The document itself
 * (and the PDF) always renders at true A4 size — only the on-screen
 * preview shrinks visually.
 *
 * `transform: scale()` only affects rendering, not layout — the element
 * still reserves its full unscaled width in the page flow. Left alone that
 * leaves the shrunk document pinned to one edge with dead space beside it,
 * so the scaled element is wrapped in a box sized to match the *scaled*
 * dimensions; the frame centers that box via flexbox.
 */
function fitDocumentPreviews() {
    document.querySelectorAll('.document-preview-frame').forEach((frame) => {
        let doc = frame.querySelector('.document-a4');
        if (!doc) return;

        let wrapper = doc.parentElement;
        if (!wrapper.classList.contains('doc-scale-wrapper')) {
            wrapper = document.createElement('div');
            wrapper.className = 'doc-scale-wrapper';
            doc.parentElement.insertBefore(wrapper, doc);
            wrapper.appendChild(doc);
        }

        doc.style.transform = '';
        doc.style.position = '';
        doc.style.top = '';
        doc.style.left = '';
        wrapper.style.width = '';
        wrapper.style.height = '';
        wrapper.style.position = '';

        const availableWidth = frame.clientWidth - 32;
        const naturalWidth = doc.offsetWidth;
        const naturalHeight = doc.offsetHeight;

        if (naturalWidth > availableWidth) {
            const scale = availableWidth / naturalWidth;
            // The page (and this element) may be RTL, where an oversized
            // block box anchors to its parent's *right* edge and overflows
            // left instead of right — taking it out of flow with an
            // absolute physical left/top pin sidesteps that entirely, so
            // the scale always shrinks toward a predictable corner.
            wrapper.style.position = 'relative';
            doc.style.position = 'absolute';
            doc.style.top = '0';
            doc.style.left = '0';
            doc.style.transform = `scale(${scale})`;
            doc.style.transformOrigin = 'top left';
            wrapper.style.width = `${naturalWidth * scale}px`;
            wrapper.style.height = `${naturalHeight * scale}px`;
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initImagePreviews();
    fitDocumentPreviews();
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', toggleTheme);
    });

    const debouncedFit = () => {
        clearTimeout(window.__docFitTimer);
        window.__docFitTimer = setTimeout(fitDocumentPreviews, 150);
    };

    window.addEventListener('resize', debouncedFit);

    // Livewire swaps the previewed template's markup via DOM morphing (e.g.
    // switching templates), which a plain resize listener never sees —
    // watch for those content swaps directly instead of coupling to a
    // specific Livewire lifecycle event name.
    const previewObserver = new MutationObserver(debouncedFit);
    document.querySelectorAll('.document-preview-frame').forEach((frame) => {
        previewObserver.observe(frame, { childList: true, subtree: true });
    });
});

window.confirmDelete = function confirmDelete({ title, text, confirmButtonText, cancelButtonText }) {
    return Swal.fire({
        title: title ?? 'هل أنت متأكد؟',
        text: text ?? 'لا يمكن التراجع عن هذا الإجراء.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: confirmButtonText ?? 'نعم، احذف',
        cancelButtonText: cancelButtonText ?? 'إلغاء',
        confirmButtonColor: '#dc3545',
        reverseButtons: isRtl,
    });
};
