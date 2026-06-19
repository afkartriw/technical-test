<script src="{{ asset('assets/js/sweetalert2.11.js') }}"></script>
@php
    $clipboardMessages = [
        'copied' => __('clipboard.copied'),
        'empty' => __('clipboard.empty'),
        'failed' => __('clipboard.failed'),
        'not_found' => __('clipboard.not_found'),
    ];
@endphp
<style>
    .erp-toast.swal2-popup.swal2-toast {
        width: min(25rem, calc(100vw - 2rem)) !important;
        padding: 1rem 1rem 1rem 1.125rem !important;
        border: 1px solid rgba(15, 23, 42, 0.08) !important;
        border-radius: 0.875rem !important;
        background: rgba(255, 255, 255, 0.98) !important;
        box-shadow: 0 1.25rem 3rem rgba(15, 23, 42, 0.14), 0 0.25rem 0.75rem rgba(15, 23, 42, 0.08) !important;
        overflow: hidden !important;
    }

    .erp-toast.swal2-popup.swal2-toast::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 0.25rem;
        background: var(--erp-toast-accent);
        content: '';
    }

    .erp-toast-success {
        --erp-toast-accent: #16a34a;
        --erp-toast-surface: #ecfdf5;
        --erp-toast-icon: #15803d;
    }

    .erp-toast-error {
        --erp-toast-accent: #dc2626;
        --erp-toast-surface: #fef2f2;
        --erp-toast-icon: #b91c1c;
    }

    .erp-toast-warning {
        --erp-toast-accent: #d97706;
        --erp-toast-surface: #fffbeb;
        --erp-toast-icon: #b45309;
    }

    .erp-toast-info {
        --erp-toast-accent: #2563eb;
        --erp-toast-surface: #eff6ff;
        --erp-toast-icon: #1d4ed8;
    }

    .erp-toast-icon.swal2-icon {
        width: 2.5rem !important;
        min-width: 2.5rem !important;
        height: 2.5rem !important;
        margin: 0 0.875rem 0 0 !important;
        border: 0 !important;
        border-radius: 999px !important;
        background: var(--erp-toast-surface) !important;
        color: var(--erp-toast-icon) !important;
        font-size: 1.35rem !important;
        line-height: 2.5rem !important;
    }

    .erp-toast-icon .swal2-icon-content {
        font-size: 1.35rem !important;
    }

    .erp-toast-icon .swal2-icon-content svg {
        width: 1.25rem;
        height: 1.25rem;
        display: block;
    }

    .erp-toast-title.swal2-title {
        margin: 0 !important;
        padding: 0 !important;
        color: #1e293b !important;
        font-size: 0.9375rem !important;
        font-weight: 600 !important;
        line-height: 1.45 !important;
        text-align: left !important;
    }

    .erp-toast-close.swal2-close {
        width: 1.75rem !important;
        height: 1.75rem !important;
        margin: 0 0 0 0.75rem !important;
        border-radius: 999px !important;
        color: #64748b !important;
        font-size: 1.25rem !important;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .erp-toast-close.swal2-close:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    .erp-toast-progress.swal2-timer-progress-bar {
        height: 0.1875rem !important;
        background: var(--erp-toast-accent) !important;
        opacity: 0.85 !important;
    }
</style>
<script>
    function toastIcon(type) {
        const icons = {
            success: '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6 9 17l-5-5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            error: '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
            warning: '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v5m0 4h.01M10.3 4.3 2.8 17.2A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.8L13.7 4.3a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            info: '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 17v-6m0-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
        };

        return icons[type] || icons.info;
    }

    function toast(type, message) {
        const toastType = ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            showCloseButton: true,
            timer: 3500,
            timerProgressBar: true,
            iconColor: 'var(--erp-toast-icon)',
            showClass: {
                popup: 'swal2-show'
            },
            hideClass: {
                popup: 'swal2-hide'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: toastType,
            iconHtml: toastIcon(toastType),
            title: message,
            customClass: {
                popup: `erp-toast erp-toast-${toastType}`,
                icon: 'erp-toast-icon',
                title: 'erp-toast-title',
                closeButton: 'erp-toast-close',
                timerProgressBar: 'erp-toast-progress'
            }
        });
    }

    const clipboardMessages = {{ Illuminate\Support\Js::from($clipboardMessages) }};

    function getCopyableText(element) {
        if (! element) {
            return '';
        }

        if (typeof element.value !== 'undefined') {
            return element.value;
        }

        return element.dataset.copyValue || element.textContent || '';
    }

    function fallbackCopyToClipboard(value) {
        const textarea = document.createElement('textarea');

        textarea.value = value;
        textarea.setAttribute('readonly', 'readonly');
        textarea.style.position = 'fixed';
        textarea.style.top = '-9999px';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);
        textarea.select();
        textarea.setSelectionRange(0, textarea.value.length);

        const copied = document.execCommand('copy');

        document.body.removeChild(textarea);

        return copied;
    }

    async function copyToClipboard(value) {
        const text = String(value ?? '').trim();

        if (! text) {
            toast('warning', clipboardMessages.empty);

            return false;
        }

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else if (! fallbackCopyToClipboard(text)) {
                throw new Error('Clipboard fallback failed.');
            }

            toast('success', clipboardMessages.copied);

            return true;
        } catch (error) {
            toast('error', clipboardMessages.failed);

            return false;
        }
    }

    window.copyByID = function (id) {
        const element = document.getElementById(id);

        if (! element) {
            toast('error', clipboardMessages.not_found);

            return Promise.resolve(false);
        }

        return copyToClipboard(getCopyableText(element));
    };

    window.copyByClass = function (className) {
        const element = document.getElementsByClassName(className)[0];

        if (! element) {
            toast('error', clipboardMessages.not_found);

            return Promise.resolve(false);
        }

        return copyToClipboard(getCopyableText(element));
    };

    window.copyByValue = function (value) {
        return copyToClipboard(value);
    };

    /**
     * SweetAlert2 confirm dialog returning a Promise.
     * @param {Object} options - title, text, icon, confirmButtonText, etc.
     * @returns {Promise<boolean>}
     */
    window.confirmDialog = function (options) {
        var defaults = {
            title: 'Are you sure?',
            text: '',
            icon: 'warning',
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel',
            showCancelButton: true,
            buttonsStyling: true,
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-label-secondary'
            }
        };

        var config = Object.assign({}, defaults, options || {});

        return Swal.fire(config).then(function (result) {
            return !!result.isConfirmed;
        });
    };
</script>

@php
    $toastType = session('success') ? 'success' : (session('error') ? 'error' : null);
    $toastMessage = session('success') ?? session('error');
@endphp

@if ($toastMessage)
    <script>
        toast({{ Illuminate\Support\Js::from($toastType) }}, {{ Illuminate\Support\Js::from($toastMessage) }});
    </script>
@endif
