{{--
    Componente QR reutilizable para Jump Desktop.
--}}
@props(['url', 'id' => 'qr-' . uniqid(), 'size' => 180])

<div class="text-center">
    <div id="{{ $id }}" class="d-inline-block p-2 bg-white rounded border" data-qr-url="{{ $url }}" data-qr-size="{{ (int) $size }}"></div>
    <p class="text-muted mt-2 mb-0" style="font-size:.75rem;word-break:break-all;">{{ $url }}</p>
</div>

@once
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-qr-url]').forEach(function(el) {
                if (el.dataset.rendered || typeof QRCode === 'undefined') return;
                el.dataset.rendered = '1';
                new QRCode(el, {
                    text: el.dataset.qrUrl,
                    width: parseInt(el.dataset.qrSize || 180, 10),
                    height: parseInt(el.dataset.qrSize || 180, 10),
                    colorDark: '#1e293b',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
            });
        });
    </script>
    @endpush
@endonce
