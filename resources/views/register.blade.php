<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Calerra</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 700px;
            position: relative;
        }

        .header {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            padding: 50px 60px 70px;
            text-align: center;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="70" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="80" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="60" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .logo-text {
            color: white;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .welcome-title {
            color: white;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .welcome-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            max-width: 500px;
            margin: 0 auto;
        }

        .form-container {
            padding: 60px;
        }

        .form-row {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
            flex: 1;
        }

        .form-group.full-width {
            flex: 1 1 100%;
        }

        .form-label {
            display: block;
            color: #4a90e2;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .form-input {
            width: 100%;
            padding: 18px 24px;
            border: 2px solid #e8f2ff;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8fbff;
        }

        .form-input:focus {
            outline: none;
            border-color: #4a90e2;
            background: white;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        .form-input::placeholder {
            color: #a0b4d0;
        }

        .register-btn {
            width: 100%;
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            border: none;
            padding: 20px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .register-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .register-btn:hover::before {
            left: 100%;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(74, 144, 226, 0.3);
        }

        .register-btn:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 30px;
            color: #6b7280;
            font-size: 16px;
        }

        .login-link a {
            color: #4a90e2;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 30%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @media (max-width: 768px) {
            .container {
                max-width: 500px;
            }
            
            .form-container {
                padding: 40px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .header {
                padding: 40px 40px 60px;
            }
            
            .welcome-title {
                font-size: 32px;
            }
            
            .welcome-subtitle {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .container {
                margin: 10px;
                max-width: 100%;
            }
            
            .header {
                padding: 30px 30px 50px;
            }
            
            .form-container {
                padding: 30px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        
        <div class="header">
            <div class="logo">
                <span class="logo-text">Calerra</span>
            </div>
            <h1 class="welcome-title">Bergabung dengan Kami</h1>
            <p class="welcome-subtitle">Mulai perjalanan sehat Anda bersama kalkulator kalori terpercaya</p>
        </div>

        <div class="form-container">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap:</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email:</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="contoh@email.com" required value="{{ old('email') }}">
                    @error('email')
                        <p style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                 </div>
                 
                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi:</label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Ulangi kata sandi Anda" required>
                    </div>
                </div>

                <button type="submit" class="register-btn">
                    Daftar Sekarang
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        // Smooth form validation feedback
        const inputs = document.querySelectorAll('.form-input');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value && this.checkValidity()) {
                    this.style.borderColor = '#10b981';
                    this.style.background = '#f0fdf4';
                } else if (this.value && !this.checkValidity()) {
                    this.style.borderColor = '#ef4444';
                    this.style.background = '#fef2f2';
                }
            });

            input.addEventListener('input', function() {
                if (this.style.borderColor === '#ef4444' || this.style.borderColor === '#10b981') {
                    this.style.borderColor = '#e8f2ff';
                    this.style.background = '#f8fbff';
                }
            });
        });

        // Password confirmation validation
        const password = document.getElementById('password');
        const passwordConfirmation = document.getElementById('password_confirmation');

        passwordConfirmation.addEventListener('input', function() {
            if (password.value !== this.value) {
                this.setCustomValidity('Kata sandi tidak cocok');
            } else {
                this.setCustomValidity('');
            }
        });

        // Form submission with loading state
        const form = document.querySelector('form');
        const submitBtn = document.querySelector('.register-btn');

        form.addEventListener('submit', function(e) {
            submitBtn.innerHTML = 'Mendaftarkan...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>