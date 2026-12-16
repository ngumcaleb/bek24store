<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign in — BEK24Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bek24store.css?v=6') }}">
</head>
<body class="login-body">
    <div class="login-card">
        <a class="brand" href="{{ route('shop.home') }}"><img class="brand-logo-image" src="{{ asset('images/bek24store-logo.png') }}" alt=""><span>BEK24Store<small>STORE MANAGEMENT</small></span></a>
        <span class="eyebrow">ADMIN WORKSPACE</span>
        <h1>Welcome <em>back.</em></h1>
        <p>Sign in to manage your BEK24Store storefront.</p>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
            <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
            <label class="remember"><input type="checkbox" name="remember"> Keep me signed in</label>
            <button class="button button-dark button-large" type="submit">Sign in to dashboard <span>→</span></button>
        </form>
        <a class="login-back" href="{{ route('shop.home') }}">← Back to BEK24Store</a>
    </div>
</body>
</html>
