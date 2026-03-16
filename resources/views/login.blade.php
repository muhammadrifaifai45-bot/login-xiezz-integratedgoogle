{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LOG IN XIEZZ SHOP</title>
</head>
<body>
    <div style="text-align: center; margin-top: 100px;">
        <h2>Register / Login</h2>
        <a href="/auth/google" style="background: #db4437; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">
            Login dengan Google
        </a>
    </div>
</body>
</html> --}}


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to bottom, #cfe9f5, #eaf6fb);
        }

        .container {
            width: 380px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .icon {
            width: 55px;
            height: 55px;
            background: #f2f2f2;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 22px;
        }

        h2 {
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #4aa3df;
        }

        .forgot {
            text-align: right;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .forgot a {
            text-decoration: none;
            color: #555;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(to right, #222, #444);
            color: white;
            font-size: 15px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        button:hover {
            opacity: 0.9;
        }

        button svg{
    width:20px;
    height:20px;
}

        .divider {
            font-size: 13px;
            color: #888;
            margin-bottom: 15px;
        }

        .social {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .social button {
            background: white;
            border: 1px solid #ddd;
            color: #333;
            width: 100px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="icon">↪</div>

        <h2>Sign in with email</h2>

        <p class="subtitle">
            Make a new doc to bring your words, data,
            and teams together. For free
        </p>
       <form action="route{{}}">
        <div class="input-group">
            <input type="email" placeholder="Email">
        </div>

        <div class="input-group">
            <input type="password" placeholder="Password">
        </div>

    </form>

        <div class="forgot">
            <a href="#">Forgot password?</a>
        </div>

        <button>Get Started</button>

        <div class="divider">Or sign in with</div>

        {{-- <div class="social">
            <button>Google</button>
            <button>Facebook</button>
            <button>Apple</button>
        </div> --}}

        <form action="/auth/google">
            <button type="submit"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48">
                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                </svg>GOOGLE</button>
        </form>

    </div>

</body>

</html>
