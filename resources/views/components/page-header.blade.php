@props([
'title',
'subtitle' => null,
'background' => 'assets/img/education/lapangan.webp',
'breadcrumbs' => [],
])

<div class="page-title dark-background position-relative"
    style="background-image: url({{ asset($background) }});">
    <div class="container position-relative">
        <h1>{{ $title }}</h1>
        @if ($subtitle)
        <p class="subtitle mt-2">{{ $subtitle }}</p>
        @endif
        @if (count($breadcrumbs))
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <ol>
                @foreach ($breadcrumbs as $breadcrumb)
                @if (! empty($breadcrumb['url']))
                <li>
                    <a wire:navigate href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                </li>
                @else
                <li class="current">{{ $breadcrumb['label'] }}</li>
                @endif
                @endforeach
            </ol>
        </nav>
        @endif
    </div>
</div>