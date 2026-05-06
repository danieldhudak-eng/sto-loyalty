@props(['title' => 'Sto Loyalty'])
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background: var(--color-soft); font-family: var(--font-body); color: var(--color-ink); min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="width: 100%; max-width: 420px; padding: 1rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <img src="{{ asset('logo-sk.svg') }}" alt="Sto" style="height: 40px;">
        </div>
        <div style="background: var(--color-paper); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); padding: 2rem;">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
