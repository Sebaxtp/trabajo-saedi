@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success saedi-alert mb-3']) }} role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ $status }}</span>
    </div>
@endif
