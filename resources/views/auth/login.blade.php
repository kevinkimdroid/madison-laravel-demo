<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <style>
        :root { color-scheme: light dark; font-family: system-ui, sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.5;
            background: Canvas;
            color: CanvasText;
        }
        .login {
            width: 100%;
            max-width: 22rem;
            padding: 1.5rem;
            box-sizing: border-box;
        }
        h1 { font-size: 1.25rem; font-weight: 600; margin: 0 0 1.25rem; }
        label { display: block; margin-bottom: 0.25rem; font-size: 0.875rem; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 0.5rem 0.65rem;
            font-size: 1rem;
            box-sizing: border-box;
            border: 1px solid color-mix(in srgb, CanvasText 25%, Canvas);
            border-radius: 6px;
            background: Field;
            color: FieldText;
        }
        .field { margin-bottom: 1rem; }
        .remember { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; margin-bottom: 1rem; }
        button {
            width: 100%;
            padding: 0.6rem 1rem;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 6px;
            border: 1px solid color-mix(in srgb, CanvasText 30%, Canvas);
            background: CanvasText;
            color: Canvas;
        }
        @media (prefers-color-scheme: light) {
            button { background: #1b1b18; color: #fdfdfc; border-color: #1b1b18; }
        }
        .error { color: #b00020; font-size: 0.8125rem; margin-top: 0.35rem; }
    </style>
</head>
<body>
    <div class="login">
        <h1>Log in</h1>

        <form method="post" action="{{ url('/login') }}" novalidate>
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
                @error('username')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required autocomplete="current-password">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>

            <button type="submit">Sign in</button>
        </form>
    </div>
</body>
</html>
