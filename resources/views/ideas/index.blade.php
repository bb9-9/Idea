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

        <x-modal name="create-idea" title="New Idea">
            <form
                x-data="{
            status : 'pending',
            newLink: '',
            links: [],
            newStep: '',
            steps: [],
            hasImage: false
            }"
                action="{{ route('idea.store') }}"
                method="POST"
                class="space-y-4"
                x-bind:enctype="hasImage ? 'multipart/form-data' : false"
            >

                @csrf

                <div class="space-y-6">
                    <x-form.field
                        label="Title"
                        name="title"
                        placeholder="Enter an idea for your title"
                        autofocus
                        required
                    />

                    <div class="space-y-2">
                        <label for="status" class="label">Status</label>

                        <div class="flex gap-x-3">
                            @foreach (App\IdeaStatus::cases() as $status)
                                <button type="button"
                                        @click="status = @js($status->value)"
                                        class="btn flex-1 h-10"
                                        data-test="button-status-{{ $status->value }}"
                                        :class="status === @js($status->value) ? '' : 'btn-outlined'">
                                    {{ $status->label() }}
                                </button>
                            @endforeach

                            <input type="hidden" name="status" x-model="status">
                        </div>

                        <x-form.error name="status"/>
                    </div>

                    <x-form.field
                        label="Description"
                        name="description"
                        type="textarea"
                        placeholder="Describe your idea..."
                    />

                    <div class="space-y-2">
                        <label for="image" class="label">Featured Image</label>

                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            @change="hasImage = $event.target.files.length > 0"
                        />
                        <x-form.error name="image"/>
                    </div>

                    <div>
                        <fieldset class="space-y-3">
                            <legend class="label">Actionable Steps</legend>

                            <template x-for="(step, index) in steps" :key="step">
                                <div class="flex gap-x-2 items-center">
                                    <input name="steps[]" x-model="step" class="input" readonly>

                                    <button
                                        type="button"
                                        @click="steps.splice(index, 1)"
                                        class="form-muted-icon"
                                    >
                                        x
                                    </button>
                                </div>
                            </template>

                            <div class="flex gap-x-2 items-center">
                                <input
                                    x-model="newStep"
                                    id="new-Step"
                                    data-test="new-Step"
                                    placeholder="what you need to do"
                                    class="input flex-1"
                                    spellcheck="false"
                                >

                                <button
                                    type="button"
                                    data-test="add-step"
                                    @click="steps.push(newStep.trim()); newStep = '';"
                                    :disabled="newStep.trim().length === 0"
                                    class="form-muted-icon"
                                >
                                    +
                                </button>
                            </div>
                        </fieldset>
                    </div>

                    <div>
                        <fieldset class="space-y-3">
                            <legend class="label">Links</legend>

                            <template x-for="(link, index) in links" :key="link">
                                <div class="flex gap-x-2 items-center">
                                    <input name="links[]" x-model="link" class="input">

                                    <button
                                        type="button"
                                        @click="links.splice(index, 1)"
                                        class="form-muted-icon"
                                    >
                                        x
                                    </button>
                                </div>
                            </template>

                            <div class="flex gap-x-2 items-center">
                                <input
                                    x-model="newLink"
                                    type="url"
                                    id="new-link"
                                    data-test="new-link"
                                    placeholder="https://example.com"
                                    autocomplete="url"
                                    class="input flex-1"
                                    spellcheck="false"
                                >

                                <button
                                    type="button"
                                    data-test="add-link"
                                    @click="links.push(newLink.trim()); newLink = '';"
                                    :disabled="newLink.trim().length === 0"
                                    class="form-muted-icon"
                                >
                                    +
                                </button>
                            </div>
                        </fieldset>
                    </div>

                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>

                        <button type="submit" class="btn">Create</button>
                    </div>
                </div>
            </form>
        </x-modal>
    </div>
</x-layout>
