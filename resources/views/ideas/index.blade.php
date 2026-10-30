@php use App\IdeaStatus; @endphp
<x-layout>
    <div x-data="{ show: false }">
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2">
                Capture your thoughts. Make a plan.
            </p>

            <x-idea.card
                x-on:click="$dispatch('open-modal', 'create-idea')"
                is="button"
                type="button"
                data-test="create-idea-button"
                class="mt-10 cursor-pointer h-32 w-full text-left"
            >
                <p>What's the idea?</p>
            </x-idea.card>

        </header>

        <div>
            <a
                href="/ideas"
                class="btn btn-outlined {{ request()->has('status') ? 'btn-outlined' : ''}}"
            >
                All
            </a>

            @foreach (IdeaStatus::cases() as $status)
                <a
                    href="/ideas?status={{ $status->value }}"
                    class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}"
                >
                    {{ $status->label() }} <Span class="test xs pl-3"> {{ $statusCounts->get($status->value) }}</Span>
                </a>
            @endforeach
        </div>

        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($ideas as $idea)
                    <x-idea.card href="{{ route('idea.show', $idea) }}">
                        @if($idea->image_path)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img
                                    src="{{ asset('storage/' . $idea->image_path) }}"
                                    alt="{{ $idea->title }}"
                                    class="w-full h-48 object-cover"
                                >
                            </div>
                        @endif

                        <h3 class="text-foreground text-lg">
                            {{ $idea->title }}
                        </h3>

                        <x-idea.status-label status="{{ $idea->status }}">
                            {{ $idea->status->label() }}
                        </x-idea.status-label>

                        <div class="mt-5 line-clamp-3">
                            {{ $idea->description }}
                        </div>

                        <div class="mt-4">
                            {{ $idea->created_at->diffForHumans() }}
                        </div>
                    </x-idea.card>
                @empty
                    <x-idea.card>
                        <p>No ideas at this time.</p>
                    </x-idea.card>
                @endforelse
            </div>
        </div>
        <x-idea.modal :idea="new App\Models\Idea" />
    </div>
</x-layout>
