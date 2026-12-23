@if(config('app.storefront_enabled', false))
    @include('pages.404')
@else
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>404 Not Found</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #fff; color: #333; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .box { text-align: center; }
        h1 { font-size: 20px; font-weight: 500; margin: 0; letter-spacing: 0.05em; }
    </style>
</head>
<body>
    <div class="box">
        <h1>404 | NOT FOUND</h1>
    </div>
</body>
</html>
@endif
