<x-guest-layout>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-weight: 300;
            font-size: 15px;
            line-height: 1.7;
            color: #e0e0e0;
            background: linear-gradient(135deg, #4a2a2a 0%, #2a2a2a 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            cursor: pointer;
            transition: all 200ms linear;
        }
        
        a:hover {
            text-decoration: none;
        }

        .link {
            color: #b87373;
            font-size: 14px;
            font-weight: 500;
            position: relative;
            padding-bottom: 2px;
        }

        .link:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: linear-gradient(90deg, #8b0000, #5a5a5a);
            transition: width 0.3s ease;
        }

        .link:hover {
            color: #d48e8e;
        }

        .link:hover:after {
            width: 100%;
        }

        p {
            font-weight: 500;
            font-size: 14px;
            line-height: 1.7;
        }

        h4 {
            font-weight: 700;
            font-size: 28px;
            color: #ffffff;
            letter-spacing: 0.5px;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #ffffff, #b87373);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h6 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #ffffff;
        }

        h6 span {
            padding: 0 20px;
            text-transform: uppercase;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        h6 span:first-child {
            color: #b87373;
        }

        h6 span:last-child {
            color: #9a9a9a;
        }

        .section {
            position: relative;
            width: 100%;
            display: block;
            padding: 0 15px;
        }

        .full-height {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            width: 100%;
        }

        .col-12 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .text-center {
            text-align: center;
        }

        .align-self-center {
            align-self: center;
        }

        .py-5 {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        /* Custom Checkbox Toggle - Maroon & Gray */
        [type="checkbox"]:checked,
        [type="checkbox"]:not(:checked) {
            position: absolute;
            left: -9999px;
        }

        .checkbox:checked + label,
        .checkbox:not(:checked) + label {
            position: relative;
            display: block;
            text-align: center;
            width: 100px;
            height: 28px;
            border-radius: 14px;
            padding: 0;
            margin: 25px auto;
            cursor: pointer;
            background: rgba(139, 0, 0, 0.2);
            border: 2px solid rgba(139, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .checkbox:checked + label:before,
        .checkbox:not(:checked) + label:before {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            color: #ffffff;
            background: linear-gradient(135deg, #8b0000, #4a4a4a);
            font-family: 'unicons';
            content: '\eb4f';
            z-index: 20;
            top: -14px;
            left: -8px;
            line-height: 52px;
            text-align: center;
            font-size: 28px;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 5px 20px rgba(139, 0, 0, 0.4);
            border: 2px solid rgba(139, 0, 0, 0.8);
        }

        .checkbox:checked + label:before {
            transform: translateX(68px) rotate(-360deg);
            background: linear-gradient(135deg, #9b2e2e, #5a5a5a);
            border-color: #b87373;
        }

        /* 3D Card - Maroon & Gray Theme */
        .card-3d-wrap {
            position: relative;
            width: 100%;
            max-width: 1400px;
            height: 720px;
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
            perspective: 1000px;
            margin: 20px auto;
            min-height: calc(100vh - 80px);
        }

        .card-3d-wrapper {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
            transition: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .card-front,
        .card-back {
            width: 100%;
            height: 100%;
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 0, 0, 0.4);
            background-image: radial-gradient(circle at 30% 30%, rgba(139, 0, 0, 0.1) 0%, transparent 70%);
            position: absolute;
            border-radius: 28px;
            left: 0;
            top: 0;
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
            -webkit-backface-visibility: hidden;
            -moz-backface-visibility: hidden;
            -o-backface-visibility: hidden;
            backface-visibility: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
            padding: 30px;
        }

        .card-back {
            transform: rotateY(180deg);
        }

        .checkbox:checked ~ .card-3d-wrap .card-3d-wrapper {
            transform: rotateY(180deg);
        }

        .center-wrap {
            position: absolute;
            width: 100%;
            padding: 0 30px;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            z-index: 20;
            display: block;
        }

        /* Form Elements - Maroon & Gray */
        .form-group {
            position: relative;
            display: block;
            margin: 0 0 25px;
            width: 100%;
        }

        .form-style {
            padding: 18px 20px;
            padding-left: 60px;
            height: 62px;
            width: 100%;
            font-weight: 500;
            border-radius: 20px;
            font-size: 15px;
            line-height: 24px;
            letter-spacing: 0.5px;
            outline: none;
            color: #ffffff;
            background: rgba(31, 31, 31, 0.9);
            border: 2px solid rgba(139, 0, 0, 0.4);
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .form-style:hover {
            background: rgba(31, 31, 31, 0.95);
            border-color: rgba(139, 0, 0, 0.6);
        }

        .form-style:focus {
            border-color: #8b0000;
            background: #1f1f1f;
            box-shadow: 0 0 0 4px rgba(139, 0, 0, 0.2),
                        inset 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 22px;
            transform: translateY(-50%);
            font-size: 24px;
            color: #8b0000;
            transition: all 0.3s ease;
            opacity: 0.8;
            pointer-events: none;
        }

        .form-group:focus-within .input-icon {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
            color: #b87373;
        }

        /* Placeholder Styling */
        .form-style::placeholder {
            color: rgba(160, 160, 160, 0.6);
            font-weight: 400;
            transition: all 0.3s ease;
        }

        .form-style:focus::placeholder {
            opacity: 0;
            transform: translateX(10px);
        }

        /* Remember Me Checkbox */
        .checkbox-remember {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            margin: 28px 0;
            padding-left: 5px;
        }

        .checkbox-remember input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #8b0000;
            transition: all 0.2s ease;
        }

        .checkbox-remember input[type="checkbox"]:hover {
            transform: scale(1.1);
        }

        .checkbox-remember label {
            font-size: 14px;
            color: #c4c3ca;
            cursor: pointer;
            user-select: none;
            transition: all 0.2s ease;
        }

        .checkbox-remember label:hover {
            color: #b87373;
        }

        /* Button Styling - Maroon & Gray */
        .btn {
            border-radius: 20px;
            height: 58px;
            width: 100%;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s ease;
            border: none;
            background: linear-gradient(135deg, #8b0000 0%, #4a4a4a 100%);
            color: #ffffff;
            box-shadow: 0 10px 30px rgba(139, 0, 0, 0.3);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover:before {
            left: 100%;
        }

        .btn:hover {
            background: linear-gradient(135deg, #9b2e2e 0%, #5a5a5a 100%);
            box-shadow: 0 15px 40px rgba(139, 0, 0, 0.5);
            transform: translateY(-3px);
        }

        .btn:active {
            transform: translateY(-1px);
            box-shadow: 0 10px 30px rgba(139, 0, 0, 0.4);
        }

        /* Error Messages */
        .error-message {
            color: #ff8a8a;
            font-size: 12px;
            margin-top: 6px;
            margin-bottom: 10px;
            text-align: left;
            padding-left: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message:before {
            content: '⚠';
            font-size: 12px;
        }

        .is-invalid {
            border-color: #ff8a8a !important;
            background: rgba(255, 138, 138, 0.1) !important;
        }

        /* Forgot Password Link */
        .forgot-link {
            margin-top: 22px;
            text-align: center;
        }

        /* Logo */
        .logo {
            position: fixed;
            top: 30px;
            right: 30px;
            display: block;
            z-index: 1000;
            transition: all 0.3s ease;
            background: rgba(139, 0, 0, 0.3);
            padding: 10px 20px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 0, 0, 0.5);
        }

        .logo:hover {
            transform: translateY(-3px);
            background: rgba(139, 0, 0, 0.4);
            border-color: rgba(139, 0, 0, 0.8);
        }

        .logo span {
            color: white;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 1px;
        }

        /* Container fixes */
        .section {
            position: relative;
            width: 100%;
            max-width: 100%;
            display: block;
            padding: 0 12px;
            margin: 0 auto;
        }

        .container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .card-front,
        .card-back {
            padding: 40px;
        }

        .center-wrap {
            position: absolute;
            width: 92%;
            max-width: 1200px;
            padding: 0 30px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 20;
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .card-3d-wrap {
                max-width: 100%;
                height: 580px;
            }
            
            .center-wrap {
                padding: 0 25px;
            }
            
            h4 {
                font-size: 26px;
                margin-bottom: 25px;
            }
            
            .form-style {
                padding-left: 55px;
                height: 58px;
                font-size: 14px;
            }
            
            .input-icon {
                left: 20px;
                font-size: 22px;
            }
            
            .btn {
                height: 54px;
                font-size: 15px;
            }
        }

        @media (max-width: 768px) {
            .card-3d-wrap {
                height: 650px;
            }
            
            .card-front, .card-back {
                padding: 25px;
            }
            
            .center-wrap {
                padding: 0 25px;
            }
            
            h4 {
                font-size: 24px;
                margin-bottom: 20px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-style {
                padding: 16px 15px 16px 50px;
                height: 54px;
                font-size: 13px;
            }
            
            .input-icon {
                left: 18px;
                font-size: 20px;
            }
            
            .checkbox-remember {
                margin: 22px 0;
            }
            
            .btn {
                height: 50px;
                font-size: 14px;
                letter-spacing: 1.5px;
            }
            
            .checkbox:checked + label,
            .checkbox:not(:checked) + label {
                width: 90px;
                height: 26px;
                margin: 22px auto;
            }
            
            .checkbox:checked + label:before,
            .checkbox:not(:checked) + label:before {
                width: 48px;
                height: 48px;
                font-size: 24px;
                line-height: 48px;
                top: -13px;
                left: -9px;
            }
            
            .checkbox:checked + label:before {
                transform: translateX(60px) rotate(-360deg);
            }
        }

        @media (max-width: 576px) {
            .card-3d-wrap {
                height: 620px;
            }
            
            .card-front, .card-back {
                padding: 20px;
            }
            
            .center-wrap {
                padding: 0 20px;
            }
            
            h4 {
                font-size: 22px;
                margin-bottom: 18px;
            }
            
            .form-style {
                padding-left: 45px;
                height: 50px;
                font-size: 12px;
            }
            
            .input-icon {
                left: 16px;
                font-size: 18px;
            }
            
            .btn {
                height: 48px;
                font-size: 13px;
            }
            
            .checkbox:checked + label,
            .checkbox:not(:checked) + label {
                width: 80px;
                height: 24px;
                margin: 20px auto;
            }
            
            .checkbox:checked + label:before,
            .checkbox:not(:checked) + label:before {
                width: 44px;
                height: 44px;
                font-size: 22px;
                line-height: 44px;
                top: -12px;
                left: -10px;
            }
            
            .checkbox:checked + label:before {
                transform: translateX(54px) rotate(-360deg);
            }
            
            .logo {
                top: 15px;
                right: 15px;
                padding: 8px 16px;
            }
            
            .logo span {
                font-size: 13px;
            }
        }

        @media (max-width: 380px) {
            .card-3d-wrap {
                height: 590px;
            }
            
            .form-style {
                padding-left: 42px;
                height: 46px;
                font-size: 11px;
            }
            
            .input-icon {
                left: 14px;
                font-size: 16px;
            }
            
            .btn {
                height: 44px;
                font-size: 12px;
            }
            
            h4 {
                font-size: 20px;
                margin-bottom: 15px;
            }
        }

        /* Additional styling */
        .pb-5 {
            padding-bottom: 3rem;
        }
        
        .pt-5 {
            padding-top: 3rem;
        }
        
        .mb-0 {
            margin-bottom: 0;
        }
        
        .pb-3 {
            padding-bottom: 1rem;
        }
        
        .mb-4 {
            margin-bottom: 1.5rem;
        }
    </style>

    <!-- Logo -->
    <a href="{{ url('/') }}" class="logo">
        <span>Back</span>
    </a>

    <div class="section">
        <div class="container">
            <div class="row full-height justify-content-center">
                <div class="col-12 text-center align-self-center py-5">
                    <div class="section pb-5 pt-5 pt-sm-2 text-center">
                        <h6 class="mb-0 pb-3">
                            <span>LOG IN</span>
                            <span>SIGN UP</span>
                        </h6>
                        
                        <!-- Toggle Checkbox -->
                        <input class="checkbox" type="checkbox" id="reg-log" name="reg-log"/>
                        <label for="reg-log"></label>
                        
                        <!-- 3D Card Container -->
                        <div class="card-3d-wrap mx-auto">
                            <div class="card-3d-wrapper">
                                <!-- LOGIN FORM -->
                                <div class="card-front">
                                    <div class="center-wrap">
                                        <div class="section text-center">
                                            <h4 class="mb-4 pb-3">Welcome Back</h4>
                                            
                                            <form method="POST" action="{{ route('login') }}">
                                                @csrf
                                                
                                                <div class="form-group">
                                                    <input type="email" name="email" 
                                                           class="form-style @error('email') is-invalid @enderror" 
                                                           placeholder="Your Email" 
                                                           value="{{ old('email') }}" 
                                                           required 
                                                           autofocus>
                                                    <i class="input-icon uil uil-at"></i>
                                                </div>
                                                
                                                @error('email')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                                
                                                <div class="form-group">
                                                    <input type="password" name="password" 
                                                           class="form-style @error('password') is-invalid @enderror" 
                                                           placeholder="Your Password" 
                                                           required>
                                                    <i class="input-icon uil uil-lock-alt"></i>
                                                </div>
                                                
                                                @error('password')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                                
                                                <div class="checkbox-remember">
                                                    <input type="checkbox" name="remember" id="remember" 
                                                           {{ old('remember') ? 'checked' : '' }}>
                                                    <label for="remember">Remember me</label>
                                                </div>
                                                
                                                <button type="submit" class="btn">
                                                    <span>Log In</span>
                                                </button>
                                                
                                                @if (Route::has('password.request'))
                                                    <div class="forgot-link">
                                                        <a href="{{ route('password.request') }}" class="link">
                                                            Forgot your password?
                                                        </a>
                                                    </div>
                                                @endif
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- REGISTER FORM -->
                                <div class="card-back">
                                    <div class="center-wrap">
                                        <div class="section text-center">
                                            <h4 class="mb-4 pb-3">Create Account</h4>
                                            
                                            <form method="POST" action="{{ route('register') }}">
                                                @csrf
                                                
                                                <div class="form-group">
                                                    <input type="text" name="name" 
                                                           class="form-style @error('name') is-invalid @enderror" 
                                                           placeholder="Full Name" 
                                                           value="{{ old('name') }}" 
                                                           required>
                                                    <i class="input-icon uil uil-user"></i>
                                                </div>
                                                
                                                @error('name')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                                
                                                <div class="form-group">
                                                    <input type="email" name="email" 
                                                           class="form-style @error('email') is-invalid @enderror" 
                                                           placeholder="Email" 
                                                           value="{{ old('email') }}" 
                                                           required>
                                                    <i class="input-icon uil uil-at"></i>
                                                </div>
                                                
                                                @error('email')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                                
                                                <div class="form-group">
                                                    <input type="password" name="password" 
                                                           class="form-style @error('password') is-invalid @enderror" 
                                                           placeholder="Password" 
                                                           required>
                                                    <i class="input-icon uil uil-lock-alt"></i>
                                                </div>
                                                
                                                @error('password')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                                
                                                <div class="form-group">
                                                    <input type="password" name="password_confirmation" 
                                                           class="form-style" 
                                                           placeholder="Confirm Password" 
                                                           required>
                                                    <i class="input-icon uil uil-lock-alt"></i>
                                                </div>
                                                
                                                <button type="submit" class="btn">
                                                    <span>Register</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>