<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
        body { 
            font-family: Arial; 
            background:#f2f2f2; 
        }

        .box {
            width:300px;
            margin:100px auto;
            padding:20px;
            background:white;
            border-radius:8px;
            box-shadow:0 0 10px #ccc;
        }

        input {
            width:100%;
            padding:8px;
            margin:5px 0;
            box-sizing: border-box;
        }

        button {
            width:100%;
            padding:8px;
            background:#3490dc;
            color:white;
            border:none;
            cursor: pointer;
        }

        button:hover {
            background:#2779bd;
        }

        .error-box {
            background: #f8d7da;
            color: #842029;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .error {
            color:red;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .link { 
            text-align:center; 
            margin-top:10px; 
        }

        .link a { 
            color:#3490dc; 
            text-decoration:none; 
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Login</h2>

    {{-- Invalid login message --}}
    @if(session('error'))
        <div class="error-box">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation error messages --}}
    @if($errors->any())
        <div class="error-box">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <input 
            type="email" 
            name="email" 
            placeholder="Email" 
            value="{{ old('email') }}"
        >

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <input 
            type="password" 
            name="password" 
            placeholder="Password"
        >

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Login</button>
    </form>

    <div class="link">
        <a href="{{ route('register') }}">Don't have an account? Register here</a>
    </div>
</div>
</body>
</html>