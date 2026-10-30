<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div x-data class="py-8 max-w-4xl mx-auto">
            <div class="flex justify-between items-center">
                <a href="{{ route('ideas.index') }}" class="flex items-center gap-x-2 text-sm font-medium text-primary">
                    Back to Ideas
                </a>
            </div>

            @if ($idea->image_path)
                <div class="mt-4 rounded-lg overflow-hidden w-full h-auto">
                    <img
                        src="{{ asset('storage/' . $idea->image_path) }}"
                        alt="{{ $idea->title }}"
                        class="w-full h-full object-cover"
                    >
                </div>
            @endif

            <div class="mt-4 flex items-center justify-between gap-x-4">
                <div class="flex items-center gap-x-3">
                    <h1 class="font-bold text-4xl">
                        {{ $idea->title }}
                    </h1>

                    <div class="mt-2 flex items-center gap-x-2">
                        <x-idea.status-label :status="$idea->status->value">
                            {{ $idea->status->label() }}
                        </x-idea.status-label>

                        <div class="text-muted-foreground text-sm">
                            {{ $idea->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <div class="gap-x-3 flex items-center shrink-0">
                    <button
                        type="button"
                        class="btn btn-outlined"
                        data-test="edit-idea-button"
                        @click="$dispatch('open-modal', 'edit-idea')"
                    >
                        Edit Idea
                    </button>

                    <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-outlined text-red-500">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            <x-idea.card class="mt-6">
                <div class="text-foreground max-w-none cursor-pointer">
                    {{ $idea->description }}
                </div>
            </x-idea.card>

            <div>
                <h3 class="font-bold text-xl mt-6">
                    Steps
                </h3>

                <div class="mt-3 space-y-3">
                    @forelse ($idea->steps ?? [] as $step)
                        <x-idea.card class="font-medium flex gap-x-3 items-center">
                            <form method = "POST" action="{{ route('step.update', $step) }}">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-x-3">
                                    <button type="submit" role="checkbox"
                                        class="size-5 flex items-center justify-center rounded-lg
                                     text-primary-foreground border border-primary
                                     {{ $step->completed ? 'bg-primary' : 'border border-b-primary'}}">
                                        &check;
                                    </button>
                                    <span class="{{ $step->completed ? "line-through text-muted-foreground" : ''}}">
                                        {{ $step->description }}
                                    </span>
                                </div>
                            </form>
                        </x-idea.card>
                    @empty
                        <p class="text-muted-foreground text-sm">
                            No steps yet.
                        </p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="font-bold text-xl mt-6">
                    Links
                </h3>

                <div class="mt-3 space-y-3 text-primary">
                    @forelse ($idea->links ?? [] as $link)
                        <x-idea.card :href="$link">
                            {{ $link }}
                        </x-idea.card>
                    @empty
                        <p class="text-muted-foreground text-sm">
                            No links yet.
                        </p>
                    @endforelse
                </div>
            </div>

            <x-idea.modal :idea="$idea"/>
        </div>
    </div>
</x-layout>
