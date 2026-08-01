<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'POS Parfum')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #f5f4f2; margin: 0; color: #2b2b28; }
        .navbar { background: #2b2b28; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .navbar form { margin: 0; }
        .navbar button { background: none; border: 1px solid #6b6a63; color: #fff; padding: 6px 14px; border-radius: 6px; cursor: pointer; }
        .container { max-width: 720px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 10px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
