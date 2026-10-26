@props(['name', 'title'])

<div
    x-data="{ show: false, name: @js($name) }"
    x-show="show"
    x-cloak
    x-on:open-modal.window="if ($event.detail === name) show = true"
    x-on:close-modal="show = false"
    x-on:click.self="show = false"
    x-on:keydown.escape.window="show = false"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-{{ $name }}-title"
>
    <x-idea.card
        class="shadow-xl max-w-2xl w-full max-h-[80dvh] overflow-auto"
        x-on:click.away="show = false"
        is="div"
    >
        <div>
            <h2 id="modal-{{ $name }}-title">{{ $title }}</h2>
        </div>

        {{ $slot }}
    </x-idea.card>
</div>
