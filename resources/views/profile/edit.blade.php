<x-layout>
    <x-form title="Edit your Profile" description="Need to change your profile?">
        <form action="{{ route('profile.edit') }}" method="POST" class="mt-10 space-y-4">
            @csrf
            @method('PATCH')

            <x-form.field label="name" name="name" :value="$user->name" />

            <x-form.field label="email" name="email" type="email" :value="$user->email" />

            <x-form.field label="New password" name="password" type="password" />

            <button type="submit" class="btn m-2 h-10 w-full">Update Account</button>
        </form>
    </x-form>
</x-layout>

