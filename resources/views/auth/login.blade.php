<x-layout>
    <x-form title="Login" description="Glad to see you again">
        <form action="/login" method="POST" class="mt-10 space-y-4">
            @csrf

            <x-form.field label="email" name="email" type="email" />
            <x-form.field label="password" name="password" type="password" />

            <button type="submit" class="btn m-2 h-10 w-full">Sign in!</button>
        </form>
    </x-form>
</x-layout>

