<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Management')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f8;
            font-family: Arial, sans-serif;
        }

        .main-header {
            background: #2f6f4e;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .main-header h1 {
            font-size: 24px;
            margin: 0;
        }

        .main-header a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
            font-weight: 500;
        }

        .main-header a:hover {
            text-decoration: underline;
        }

        .content-wrapper {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .form-wrapper {
            min-height: 75vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-card {
            width: 420px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-card h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #080c10;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #090404;
        }

        .form-group input {
            width: 100%;
            height: 42px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #39a368;
        }

        .btn-full {
            width: 100%;
            height: 44px;
            background: #39a368;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-full:hover {
            background: #2a7d4f;
        }

        .error-box {
            background: #ffecec;
            color: red;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error-box ul {
            margin: 0;
        }
    </style>
</head>

<body>

    <div class="main-header">
        <h1>Product Management</h1>

        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="/products">Products</a>
            <a href="/categories">Category</a>
        </div>
    </div>

    <div class="content-wrapper">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>