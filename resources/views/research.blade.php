<x-filament-panels::page>
    @unless ($hasKey)
        <x-filament::callout color="warning" icon="heroicon-o-key">
            <x-slot name="description">{{ __('automatio-filament::research.no_key') }}</x-slot>
        </x-filament::callout>
    @endunless
    <x-filament::section>
        <div wire:ignore>
            <div
                class="automatio-section"
                data-automatio-desk
                data-url="{{ $url }}"
                data-headers="{{ json_encode(['X-CSRF-TOKEN' => csrf_token()]) }}"
                data-labels="{{ json_encode($labels) }}"
                @if ($hasDraft) data-draft="1" @endif
            ></div>
        </div>
    </x-filament::section>
</x-filament-panels::page>
