<div
    id="galeri-modal"
    class="fixed inset-0 z-[80] hidden items-center justify-center p-gutter-md sm:p-gutter-lg"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-label="Pratinjau gambar galeri"
>
    <div data-galeri-close class="absolute inset-0 bg-ink/85"></div>

    <div class="relative z-10 w-full max-w-5xl max-h-[calc(100vh-2rem)] bg-surface border border-line rounded-lg overflow-hidden shadow-none flex flex-col">
        <div class="flex items-start justify-between gap-gutter-sm border-b border-line px-gutter-md py-gutter-sm bg-surface">
            <div class="min-w-0">
                <p id="galeri-modal-caption" class="font-title text-title-md text-on-surface text-balance">Galeri</p>
                <p id="galeri-modal-meta" class="font-body text-body-sm text-on-surface-muted"></p>
            </div>
            <button
                type="button"
                data-galeri-close
                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-line text-on-surface hover:border-ink hover:bg-surface-container transition-colors duration-state-change"
                aria-label="Tutup gambar"
            >
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
        </div>

        <div class="bg-surface-container p-gutter-sm sm:p-gutter-md overflow-auto flex items-center justify-center">
            <img
                id="galeri-modal-image"
                src=""
                alt=""
                class="max-w-full max-h-[72vh] w-auto h-auto object-contain rounded-sm bg-surface"
            >
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                const modal = document.getElementById('galeri-modal');
                if (!modal) return;

                const image = document.getElementById('galeri-modal-image');
                const caption = document.getElementById('galeri-modal-caption');
                const meta = document.getElementById('galeri-modal-meta');
                const closeButtons = modal.querySelectorAll('[data-galeri-close]');
                let lastTrigger = null;

                const setOpen = (open) => {
                    modal.classList.toggle('hidden', !open);
                    modal.classList.toggle('flex', open);
                    modal.setAttribute('aria-hidden', open ? 'false' : 'true');
                    document.body.classList.toggle('overflow-hidden', open);
                };

                const closeModal = () => {
                    if (modal.classList.contains('hidden')) return;
                    setOpen(false);
                    image.src = '';
                    image.alt = '';
                    caption.textContent = 'Galeri';
                    meta.textContent = '';
                    if (lastTrigger && typeof lastTrigger.focus === 'function') {
                        lastTrigger.focus();
                    }
                };

                const openModal = (trigger) => {
                    const src = trigger.getAttribute('data-galeri-src');
                    if (!src) return;

                    lastTrigger = trigger;
                    image.src = src;
                    image.alt = trigger.getAttribute('data-galeri-alt') || 'Foto galeri';
                    caption.textContent = trigger.getAttribute('data-galeri-title') || 'Galeri';
                    meta.textContent = trigger.getAttribute('data-galeri-meta') || '';
                    setOpen(true);

                    const closeButton = modal.querySelector('button[data-galeri-close]');
                    if (closeButton) closeButton.focus();
                };

                document.addEventListener('click', (event) => {
                    const trigger = event.target.closest('[data-galeri-open]');
                    if (trigger) {
                        event.preventDefault();
                        openModal(trigger);
                        return;
                    }

                    if (event.target.matches('[data-galeri-close]')) {
                        event.preventDefault();
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeModal();
                    }
                });
            })();
        </script>
    @endpush
@endonce
