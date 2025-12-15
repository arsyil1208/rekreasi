@extends('templates.app')

@section('title', 'Login')

@section('content')

<style>

    .glass-card {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 18px;
        padding: 30px;
        backdrop-filter: blur(18px) saturate(180%);
        -webkit-backdrop-filter: blur(18px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
        color: white;
    }

    .glass-card h4 {
        color: #fff;
        font-weight: 600;
        letter-spacing: 1px;
    }

    /* Inputs */
    .glass-input {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        backdrop-filter: blur(8px);
        border-radius: 10px;
    }

    .glass-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .glass-input:focus {
        background: rgba(255, 255, 255, 0.28);
        border-color: rgba(255, 255, 255, 0.55);
        color: #fff;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.25);
    }

    .glass-btn {
        background: rgba(46, 154, 255, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 10px;
        font-size: 17px;
        transition: 0.2s ease-in-out;
    }

    .glass-btn:hover {
        background: rgba(46, 154, 255, 0.55);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 102, 255, 0.35);
    }

    /* Register link */
    .glass-card a {
        color: #d3e8ff;
        text-decoration: underline;
    }

    .glass-card a:hover {
        color: #ffffff;
    }

    .alert-danger {
        background: rgba(255, 0, 0, 0.25);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(6px);
    }
</style>


<div class="container mt-5 pt-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="glass-card">

                <h4 class="text-center mb-4">Login</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label text-white">Email</label>
                        <input type="email" name="email" id="email" class="form-control glass-input" required autofocus placeholder="Enter email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label text-white">Password</label>
                        <input type="password" name="password" id="password" class="form-control glass-input" required placeholder="Enter password">
                    </div>
                    <button type="submit" class="btn glass-btn w-100 mt-2">Enter</button>
                </form>

                <p class="text-center mt-3 text-white">
                    Don't have an account yet?
                    <a href="{{ url('/register') }}">Register Here</a>
                </p>

            </div>

        </div>
    </div>
</div>

@endsection
