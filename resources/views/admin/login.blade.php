<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        /* Reset dan Font */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #457b9d, #1d3557);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Card Container */
        .login-container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        /* Logo */
        .login-container .logo {
            width: 100px;
            margin: 0 auto 1.5rem;
        }

        .login-container img {
            width: 100%;
            height: auto;
        }

        /* Header */
        .login-container h1 {
            margin-bottom: 1rem;
            color: #1d3557;
            font-size: 1.8rem;
            font-weight: bold;
        }

        /* Form */
        .login-container form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .login-container label {
            text-align: left;
            font-weight: bold;
            font-size: 0.9rem;
            color: #555;
        }

        .login-container input {
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .login-container input:focus {
            border-color: #457b9d;
            box-shadow: 0 0 5px rgba(69, 123, 157, 0.5);
        }

        .login-container button {
            padding: 0.8rem;
            background-color: #1d3557;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .login-container button:hover {
            background-color: #457b9d;
            transform: translateY(-2px);
        }

        /* Error Message */
        .error-messages {
            background-color: #f8d7da;
            color: #721c24;
            padding: 0.8rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: left;
        }

        .error-messages p {
            margin: 0;
        }

        /* KHUSUS HP */
@media (max-width: 768px) {
    body {
        padding: 10px;
        justify-content: center;
        align-items: center; /* Tetap di tengah */
        height: 100vh; /* Fix tinggi supaya tidak goyang */
    }

    .login-container {
        padding: 1.2rem;
        max-width: 320px;
        margin: 0 auto; /* Tengah horizontal */
    }

    .login-container .logo {
        width: 70px;
        margin-bottom: 1rem;
    }

    .login-container h1 {
        font-size: 1.4rem;
        margin-bottom: 0.8rem;
    }

    .login-container label {
        font-size: 0.8rem;
    }

    .login-container input {
        padding: 0.6rem;
        font-size: 0.9rem;
    }

    .login-container button {
        padding: 0.6rem;
        font-size: 0.9rem;
    }

    .error-messages {
        font-size: 0.8rem;
        padding: 0.6rem;
    }
}
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo -->
        <div class="logo">
            <img src="{{ asset('uploads/images/logo.png') }}" alt="Logo" class="img-fluid w-100">
        </div>

        <!-- Header -->
        <h1>Login Admin</h1>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="error-messages">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Masukkan email Anda" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Masukkan password Anda" autocomplete="off" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
