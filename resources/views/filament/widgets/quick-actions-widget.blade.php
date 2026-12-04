<x-filament-widgets::widget>
    <x-filament::section heading="Aksi Cepat Operator" description="Pintasan 1-klik untuk tugas redaksi dan pengelolaan konten harian.">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($this->getActions() as $action)
                <a href="{{ $action['url'] }}"
                    wire:navigate
                    class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-3.5 transition hover:border-primary-500 hover:shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:hover:border-primary-400">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg ring-1 {{ $action['color'] }}">
                        <x-filament::icon :icon="$action['icon']" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 group-hover:text-primary-600 dark:text-white dark:group-hover:text-primary-400">
                            {{ $action['label'] }}
                        </p>
                        <p class="mt-0.5 line-clamp-2 text-xs text-gray-500 dark:text-gray-400">
                            {{ $action['description'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
