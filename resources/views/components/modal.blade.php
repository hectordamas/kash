@props(['id', 'title' => null, 'footer' => null])

<div class="modal-backdrop" id="{{ $id }}">
    <div class="modal-content">
        @if($title)
            <div class="modal-header">
                <h3 class="modal-title">{{ $title }}</h3>
                <button type="button" class="modal-close" onclick="closeModal('{{ $id }}')">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        @endif

        <div class="modal-body">
            {{ $slot }}
        </div>

        @if($footer)
            <div class="modal-footer">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>

<script>
    if (typeof window.openModal !== 'function') {
        window.openModal = function(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('active');
        }
        window.closeModal = function(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('active');
        }
    }
</script>
