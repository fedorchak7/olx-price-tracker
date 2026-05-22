<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subscription confirmation</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 540px; margin: 80px auto; padding: 0 20px; color: #1a1a1a; text-align: center; }
        h1 { font-size: 1.4rem; }
        a { color: #0a7d2e; }
    </style>
</head>
<body>
    @if ($subscription)
        <h1>Subscription confirmed</h1>
        <p>You will now receive price change alerts at <strong>{{ $subscription->email }}</strong>.</p>
    @else
        <h1>Invalid or expired link</h1>
        <p>This confirmation link is not valid. It may have already been used.</p>
    @endif
    <p><a href="{{ route('home') }}">Back to home</a></p>
</body>
</html>
