<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        /* Reset default margin & padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0F172A, #1E3A8A);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .alert {
        background-color: #f8d7da; /* Merah muda untuk error */
        color: #721c24; /* Teks merah gelap */
        padding: 5px 20px 5px 20px;
        margin: 0 0 10px 0;
        border: 1px solid #f5c6cb;
        border-radius: 5px;
        width: 250px;
        text-align: center;
        font-size: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        animation: fadeIn 0.5s ease-in-out;
        }

        /* Animasi muncul */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-container {
            background: rgba(255, 255, 255, 0.15);
            padding: 40px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            width: auto;
            animation: fadeIn 0.8s ease-in-out;
        }

        .login-container h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            color: #fff;
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            outline: none;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            font-size: 14px;
            transition: 0.3s;
            holder
        }

        .input-group input:hover {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
        }

        .input-group input:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
        }

        .input-group input::placeholder {
            color: #9CA3AF;
        }

        .btn-login {
            width: 100px;
            height: 40px;
            margin: 0 12px 0 11px;
            padding: 5px 5px 6px 5px;
            background: linear-gradient(135deg, #2563EB, #1E3A8A);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            background: #1E3A8A;
        }

        .btn-reset {
            width: 100px;
            height: 40px;
            text-align: center;
            padding: 5px 5px 6px 5px;
            background: #DC2626;
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-reset:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            background: #B91C1C;
        }

        .login-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
            color: #ddd;
        }

        .login-footer a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h2>LOGIN PAGE</h2>
        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="" method="POST">
            @csrf
            
            <div class="input-group">
                <label for="username">Username</label>
                <input type="email" id="email" name="email" placeholder="Input Username" value="{{ old('email') }}" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Input Password" required>
            </div>
            <table align="center">
                <tr>
                    <td><button type="submit" class="btn-login">LogIn</button></td>
                    <td><button type="reset" class="btn-reset">Cancel</button></td>
                </tr>
            </table>
        </form>
        <div class="login-footer">
            <a href="#">Forgot Password?</a>
        </div>
    </div>

</body>

</html>