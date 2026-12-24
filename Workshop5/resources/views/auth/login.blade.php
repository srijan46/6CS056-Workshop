<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <x-navbar />
    <h1>Login</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
        <p><label>Password <input type="password" name="password" required></label></p>
        <button type="submit">Login</button>
    </form>
</body>
</html>