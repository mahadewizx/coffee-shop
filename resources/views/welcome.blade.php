<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classic Coffee Shop</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
            height: 100vh;
            color: #fff;
            overflow: hidden;
        }

        .overlay {
            background: rgba(0, 0, 0, .55);
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
        }

        .content {
            position: relative;
            z-index: 2;
            text-align: center;
            top: 50%;
            transform: translateY(-50%);
            padding: 0 20px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            margin: 5px;
            font-size: 1rem;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid #c9a86a;
        }

        .btn-login {
            background: #c9a86a;
            color: #000;
        }

        .btn-login:hover {
            background: #b89452;
        }

        .btn-register {
            background: transparent;
            color: #fff;
        }

        .btn-register:hover {
            background: rgba(255,255,255,.2);
        }
    </style>
</head>
<body>

    <div class="overlay"></div>

    <div class="content">
        <h1>Welcome to Classic Coffee Shop</h1>
        <p>Nikmati cita rasa kopi terbaik dengan sentuhan klasik yang hangat.</p>

        {{-- Tombol Login & Register langsung menuju form --}}
        <div>
            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn btn-register">Register</a>
        </div>
    </div>

</body>
</html>
