<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OLX Price Tracker</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 540px; margin: 60px auto; padding: 0 20px; color: #1a1a1a; }
        h1 { font-size: 1.5rem; }
        label { display: block; margin-top: 16px; font-weight: 600; }
        input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 20px; padding: 10px 18px; background: #0a7d2e; color: #fff; border: 0; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .flash { background: #e6f4ea; border: 1px solid #0a7d2e; padding: 12px; border-radius: 6px; margin-bottom: 20px; }
        .error { color: #b00020; margin-top: 6px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <h1>Track an OLX listing price</h1>
    <p>Get an email when the price of an OLX.ua listing changes.</p>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('subscriptions.store') }}">
        @csrf
        <label for="url">OLX listing URL</label>
        <input type="text" id="url" name="url" value="{{ old('url') }}" placeholder="https://www.olx.ua/d/uk/obyavlenie/...-IDxxxxx.html">
        @error('url') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Subscribe</button>
    </form>
</body>
</html>
