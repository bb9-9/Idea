<x-layout>
    <x-form title="Register an Account" description="Start tracking your ideas today">
        <form action="/register" method="POST" class="mt-10 space-y-4">
            @csrf

            <x-form.field label="name" name="name" />

            <x-form.field label="email" name="email" type="email" />

            <x-form.field label="password" name="password" type="password" />

            <button type="submit" class="btn m-2 h-10 w-full">Create Account</button>
        </form>
    </x-form>
</x-layout>

