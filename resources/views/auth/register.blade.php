@extends('templates.app')

@section('title', 'Register')

@section('content')

<style>

    body {
        background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
        min-height: 100vh;
        margin: 0;
        padding: 0;
        backdrop-filter: blur(30px);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.10);
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        box-shadow: 
            0 0 30px rgba(255, 255, 255, 0.05),
            inset 0 0 10px rgba(255, 255, 255, 0.15);
        transition: 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-3px);
        box-shadow:
            0 0 40px rgba(255, 255, 255, 0.07),
            inset 0 0 14px rgba(255, 255, 255, 0.20);
    }

    h4 {
        color: #ffffff;
        letter-spacing: 0.6px;
        font-weight: 600;
    }

    label {
        color: #ffffff;
        font-size: 14px;
        opacity: 0.85;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fff;
        border-radius: 12px;
        padding: 10px 13px;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.20);
        color: #fff;
        border-color: #9ecbff;
        box-shadow: 0 0 10px rgba(158, 203, 255, 0.4);
    }

    .btn-primary {
        background: linear-gradient(135deg, #6eb6ff, #3c8dff);
        border: none;
        border-radius: 14px;
        padding: 10px;
        font-weight: 600;
        letter-spacing: 0.3px;
        transition: 0.2s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #87c6ff, #5da0ff);
        transform: translateY(-2px);
    }

    p, a {
        color: #ffffff;
        opacity: 0.8;
    }
    a:hover {
        opacity: 1;
    }

    .alert-danger {
        border-radius: 12px;
        background: rgba(255, 80, 80, 0.15);
        color: #ffb3b3;
        border: 1px solid rgba(255, 0, 0, 0.2);
    }
</style>


<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="glass-card">
                <h4 class="text-center mb-4">Register New Account</h4>

                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name">Full Name</label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="password">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-1">
                        Register
                    </button>
                </form>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="{{ url('/login') }}">Login Here</a>
                </p>
            </div>

        </div>
    </div>
</div>

@endsection
