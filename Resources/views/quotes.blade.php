<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes</title>
    @foreach(glob(public_path('vendor/quotes/assets/*.css')) as $css)
        <link rel="stylesheet" href="{{ asset('vendor/quotes/assets/' . basename($css)) }}">
    @endforeach
</head>
<body>
    <div style="font-family: sans-serif; padding: 20px;">
        <h1>📚 Quotes Browser</h1>
        <hr>
        <div id="quote-finder"></div>
        <hr>
        <div id="quote-list"></div>
    </div>

    @foreach(glob(public_path('vendor/quotes/assets/*.js')) as $js)
        <script src="{{ asset('vendor/quotes/assets/' . basename($js)) }}"></script>
    @endforeach
</body>
</html>