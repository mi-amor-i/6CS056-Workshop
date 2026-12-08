<x-layouts.app title="Login">
    <h1>Login</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <p>No account? <a href="/register">Register</a></p>
</x-layouts.app>