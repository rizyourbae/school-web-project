@props([
'icon' => 'bi-inbox',
'title' => 'Belum ada data',
'message' => null,
])

<div {{ $attributes->merge(['class' => 'text-center py-5 px-4 rounded-3 border bg-white shadow-sm my-3']) }}>
    <div class="mb-3 text-success">
        <i class="bi {{ $icon }} fs-1"></i>
    </div>
    <h4 class="h5 fw-semibold mb-2">{{ $title }}</h4>
    @if ($message)
    <p class="text-muted mb-0">{{ $message }}</p>
    @endif
    @if ($slot->isNotEmpty())
    <div class="mt-3">
        {{ $slot }}
    </div>
    @endif
</div>