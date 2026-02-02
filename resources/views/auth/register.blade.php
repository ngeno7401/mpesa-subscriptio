<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        .background-animation {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            top: 0;
            left: 0;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: #64ed88;
            opacity: 0.1;
            animation: float 15s infinite ease-in-out;
        }

        .circle:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .circle:nth-child(2) {
            width: 200px;
            height: 200px;
            bottom: -50px;
            right: -50px;
            animation-delay: 2s;
        }

        .circle:nth-child(3) {
            width: 150px;
            height: 150px;
            top: 50%;
            right: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        .register-container {
            width: 100%;
            max-width: 600px;
            position: relative;
            z-index: 10;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-title {
            color: #64ed88;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 0 0 20px rgba(100, 237, 136, 0.5);
            margin-bottom: 8px;
        }

        .register-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            font-weight: 400;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .form-input,
        .form-select,
        .form-file {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-input:focus,
        .form-select:focus,
        .form-file:focus {
            border-color: #64ed88;
            background: rgba(100, 237, 136, 0.1);
            box-shadow: 0 0 15px rgba(100, 237, 136, 0.3);
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23fff' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 40px;
        }

        .form-select option {
            background: #2c5364;
            color: #fff;
        }

        .form-file {
            padding: 10px;
            cursor: pointer;
        }

        .form-file::file-selector-button {
            background: rgba(100, 237, 136, 0.2);
            border: 1px solid #64ed88;
            color: #64ed88;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .form-file::file-selector-button:hover {
            background: rgba(100, 237, 136, 0.3);
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .login-link {
            color: #64ed88;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .login-link:hover {
            text-shadow: 0 0 10px rgba(100, 237, 136, 0.8);
        }

        .register-button {
            background: linear-gradient(135deg, #64ed88 0%, #4ecf71 100%);
            color: #0f2027;
            border: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(100, 237, 136, 0.4);
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(100, 237, 136, 0.6);
        }

        .register-button:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .register-card {
                padding: 30px 20px;
            }

            .form-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .register-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1 class="register-title">Create Account</h1>
                <p class="register-subtitle">Join us today and get started</p>
            </div>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-row">
                    <!-- Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input 
                            id="name" 
                            class="form-input" 
                            type="text" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required 
                            autofocus
                            placeholder="Enter your name"
                        />
                        @error('name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            id="email" 
                            class="form-input" 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required
                            placeholder="Enter your email"
                        />
                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <!-- Phone -->
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input 
                            id="phone" 
                            class="form-input" 
                            type="text" 
                            name="phone" 
                            placeholder="2547XXXXXXXX" 
                            required
                        />
                        @error('phone')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="form-group">
                        <label for="age" class="form-label">Age</label>
                        <input 
                            id="age" 
                            class="form-input" 
                            type="number" 
                            name="age" 
                            min="18" 
                            max="100" 
                            required
                            placeholder="Enter your age"
                        />
                        @error('age')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Profile Picture -->
                <div class="form-group">
                    <label for="profile_photo" class="form-label">Profile Picture</label>
                    <input 
                        type="file" 
                        name="profile_photo" 
                        id="profile_photo"
                        accept="image/*"
                        class="form-file"
                    />
                    @error('profile_photo')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-row">
                    <!-- County -->
                    <div class="form-group">
                        <label for="county" class="form-label">County</label>
                        <select id="county" name="county" class="form-select" required>
                            <option value="">Select County</option>
                            <option value="Nairobi">Nairobi</option>
                            <option value="Kiambu">Kiambu</option>
                            <option value="Mombasa">Mombasa</option>
                            <option value="Nakuru">Nakuru</option>
                            <option value="Kisumu">Kisumu</option>
                        </select>
                        @error('county')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Town -->
                    <div class="form-group">
                        <label for="town" class="form-label">Town</label>
                        <select id="town" name="town" class="form-select" required>
                            <option value="">Select Town</option>
                        </select>
                        @error('town')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

              <div class="form-row">
    <!-- Password -->
    <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <div style="position: relative;">
            <input 
                id="password" 
                class="form-input" 
                type="password" 
                name="password" 
                required 
                autocomplete="new-password"
                placeholder="Enter password"
                style="padding-right: 2.5rem;"
            />
            <button 
                type="button" 
                onclick="const input = document.getElementById('password'); const icon = this.querySelector('span'); if (input.type === 'password') { input.type = 'text'; icon.textContent = '🙈'; } else { input.type = 'password'; icon.textContent = '👁️'; }"
                style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 0.25rem;"
            >
                <span>👁️</span>
            </button>
        </div>
        @error('password')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <div style="position: relative;">
            <input 
                id="password_confirmation" 
                class="form-input" 
                type="password" 
                name="password_confirmation" 
                required
                placeholder="Confirm password"
                style="padding-right: 2.5rem;"
            />
            <button 
                type="button" 
                onclick="const input = document.getElementById('password_confirmation'); const icon = this.querySelector('span'); if (input.type === 'password') { input.type = 'text'; icon.textContent = '🙈'; } else { input.type = 'password'; icon.textContent = '👁️'; }"
                style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 0.25rem;"
            >
                <span>👁️</span>
            </button>
        </div>
        @error('password_confirmation')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>
</div>

                <!-- Footer -->
                <div class="form-footer">
                    <a class="login-link" href="{{ route('login') }}">
                        Already registered? Sign in
                    </a>

                    <button type="submit" class="register-button">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- County → Town Script -->
    <script>
        const towns = {
Nairobi: [
  "Westlands",
  "Kilimani",
  "Kileleshwa",
  "Lavington",
  "Karen",
  "Langata",
  "Runda",
  "Muthaiga",
  "Parklands",
  "Ngara",
  "Upper Hill",
  "CBD",
  "Carwash",
  "South B",
  "South C",
  "Eastleigh",
  "Pangani",
  "Kasarani",
  "Roysambu",
  "Kahawa",
  "Kahawa West",
  "Githurai",
  "Zimmerman",
  "Ruaka",
  "Donholm",
  "Umoja",
  "Buruburu",
  "Embakasi",
  "Pipeline",
  "Fedha",
  "Tassia",
  "Nyayo Estate",
  "Komarock",
  "Kayole",
  "Dandora",
  "Huruma",
  "Mathare",
  "Kawangware",
  "Dagoretti",
  "Ngong Road",
  "Gigiri",
  "Highridge",
  "Mountain View"
],
Kiambu: [
  "Banana",
  "Gatundu",
  "Gatundu North",
  "Gatundu South",
  "Gitaru",
  "Githunguri",
  "Gwa Kairu",
  "JUJA",
  "Kabete",
  "Kahawa Sukari",
  "Kahawa Wendani",
  "Kahawa West",
  "Kenyatta Road",
  "Kiambo Town",
  "Kihara",
  "Kikuyu",
  "Kimbo",
  "Kirigiti",
  "KU Referral",
  "Lari",
  "Limuru",
  "Membley",
  "Muchatha",
  "Ndeiya",
  "Ndenderu",
  "OJ",
  "Ridgeways",
  "Ruaka",
  "Ruiru",
  "Ruiru Bypass",
  "Spur Mall",
  "Thika",
  "Tigoni",
  "Uplands",
  "Wangige"
],
            Mombasa: ["Nyali", "Likoni", "Kisauni", "Changamwe"],
            Nakuru: ["Naivasha", "Gilgil", "Molo", "Njoro"],
            Kisumu: ["Kisumu Central", "Ahero", "Maseno"]
        };

        document.getElementById('county').addEventListener('change', function () {
            const townSelect = document.getElementById('town');
            townSelect.innerHTML = '<option value="">Select Town</option>';

            if (towns[this.value]) {
                towns[this.value].forEach(town => {
                    let opt = document.createElement('option');
                    opt.value = town;
                    opt.textContent = town;
                    townSelect.appendChild(opt);
                });
            }
        });
    </script>
</body>
</html>