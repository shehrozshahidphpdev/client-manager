@props(['type' => 'success', 'message', 'id' => 'alertMessage'])
<div class="alert alert-{{ $type }} bg-{{ $type === 'success' ? 'green' : 'red' }}-200 text-black border-start ps-3 small shadow-sm mb-4 d-flex justify-content-between align-items-center"
    id="{{ $id }}">
    <span>{{ $message }}</span>
    <button type="button" class="btn-close" onclick="document.getElementById('{{ $id }}').style.display='none';"
        aria-label="Close"></button>
</div>
@push('scripts')
    <script>
        setTimeout(() => {
            const message = document.getElementById('{{ $id }}');
            if (message) {
                message.style.transition = 'opacity 0.5s';
                message.style.opacity = '0';
                setTimeout(() => {
                    message.style.display = 'none';
                }, 500); // Wait for fade-out to complete
            }
        }, 5000); // Show for 5 seconds
    </script>
@endpush
```
