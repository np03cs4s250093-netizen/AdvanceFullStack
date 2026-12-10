<x-layouts.app title="Sign in">
    <h1>Sign in</h1>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <x-form-input name="email" label="Email" type="email" autocomplete="username" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
        <button class="btn" type="submit">Sign in</button>
    </form>
</x-layouts.app>
