<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
        }

        .glow::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 1rem;
            background: linear-gradient(120deg, rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0));
            opacity: 0.4;
            filter: blur(14px);
            z-index: -1;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #fff;
            padding: 0.6rem 1rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }

        .glass-input:focus {
            border-color: #fff;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.6);
            outline: none;
        }

        .glass-btn {
            background: linear-gradient(135deg, #0D3B66, #0b3157);
            color: #fff;
            padding: 0.7rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .glass-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
        }

        .login-logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 1rem auto;
        }

        .login-frame {
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 1.5rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            position: relative;
            width: 90%;
            max-width: 320px;
        }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center relative overflow-hidden"
        style="background: url('{{ asset('assets/img/umibg.png') }}') no-repeat center center; background-size: cover;">

        <div class="relative login-frame glow transition duration-500 hover:scale-[1.02]">
            <!-- Logo Kampus -->
            <img src="{{ asset('assets/img/LOGO UMI.png') }}" alt="Logo Kampus" class="login-logo" />

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="text-white font-medium">{{ __('Name') }}</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="glass-input w-full mt-1" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-300" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="text-white font-medium">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="glass-input w-full mt-1" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="text-white font-medium">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="glass-input w-full mt-1" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="text-white font-medium">{{ __('Confirm Password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="glass-input w-full mt-1" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-300" />
                </div>

                <input type="hidden" name="role" value="user">

                <div class="flex items-center justify-between">
                    <a class="text-sm text-white/70 hover:text-white underline" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button type="submit" class="glass-btn">
                        {{ __('Register') }}</button>
                </div>

            </form>
        </div>

    </div>

</body>

</html>
