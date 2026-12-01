<!DOCTYPE html>
<html lang="en" class="h-full bg-[#14221C]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Portal Login — Sumi's Beauty World</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%231A2C24' stroke='%23C5A880' stroke-width='2'/><text x='50%' y='58%' dominant-baseline='middle' text-anchor='middle' font-family='Georgia,serif' font-size='42' fill='%23C5A880'>S</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes cardEntrance {
            0% {
                opacity: 0;
                transform: translateY(22px) scale(0.98);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes floatOrb1 {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            50% {
                transform: translate(25px, 20px) scale(1.08);
            }
        }

        @keyframes floatOrb2 {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            50% {
                transform: translate(-20px, -25px) scale(1.12);
            }
        }

        @keyframes shimmerLine {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        @keyframes buttonShimmer {
            0% {
                transform: translateX(-150%) skewX(-20deg);
            }
            100% {
                transform: translateX(250%) skewX(-20deg);
            }
        }

        @keyframes floatDust {
            0% {
                transform: translateY(0) scale(0.8);
                opacity: 0;
            }
            40% {
                opacity: 0.6;
            }
            80% {
                opacity: 0.3;
            }
            100% {
                transform: translateY(-90px) scale(1.1);
                opacity: 0;
            }
        }

        .animate-card-entrance {
            animation: cardEntrance 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-orb-1 {
            animation: floatOrb1 15s ease-in-out infinite;
        }

        .animate-orb-2 {
            animation: floatOrb2 18s ease-in-out infinite;
        }

        .shimmer-accent-line {
            background: linear-gradient(90deg, transparent 0%, rgba(197, 168, 128, 0.2) 20%, rgba(212, 175, 55, 0.95) 50%, rgba(197, 168, 128, 0.2) 80%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmerLine 4s ease-in-out infinite;
        }

        .btn-shine {
            position: relative;
            overflow: hidden;
        }

        .btn-shine::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: translateX(-150%) skewX(-20deg);
            pointer-events: none;
        }

        .btn-shine:hover::after {
            animation: buttonShimmer 1.1s ease-in-out infinite;
        }

        .dust-particle {
            position: absolute;
            border-radius: 50%;
            background: #C5A880;
            pointer-events: none;
        }
    </style>
</head>
<body class="h-full antialiased selection:bg-[#C5A880]/30 selection:text-white flex items-center justify-center p-4 sm:p-6 relative overflow-hidden bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#1F362C] via-[#14221C] to-[#0D1612]">

    <!-- Animated Ambient Luxury Glow Orbs -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#C5A880]/15 rounded-full blur-3xl pointer-events-none animate-orb-1"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#3F6E56]/20 rounded-full blur-3xl pointer-events-none animate-orb-2"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[38rem] h-[38rem] bg-[#1A2C24]/40 rounded-full blur-[140px] pointer-events-none"></div>

    <!-- Ethereal Sanctuary Dust Particles -->
    <div class="dust-particle w-1.5 h-1.5 top-1/4 left-1/5 [animation:floatDust_7s_ease-in-out_infinite]"></div>
    <div class="dust-particle w-1 h-1 top-1/3 right-1/4 [animation:floatDust_9s_ease-in-out_1.5s_infinite]"></div>
    <div class="dust-particle w-1.5 h-1.5 bottom-1/3 left-1/3 [animation:floatDust_8s_ease-in-out_3s_infinite]"></div>
    <div class="dust-particle w-1 h-1 bottom-1/4 right-1/5 [animation:floatDust_10s_ease-in-out_0.5s_infinite]"></div>

    <div class="w-full max-w-md relative z-10 animate-card-entrance">

        <!-- Header Brand Lockup -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block transition-transform hover:scale-105 duration-300">
                <img src="{{ asset('images/logo-white.svg') }}" alt="Sumi's Beauty World" class="h-14 sm:h-16 w-auto mx-auto drop-shadow-[0_4px_16px_rgba(0,0,0,0.4)]">
            </a>
            <div class="inline-flex items-center gap-2 mt-4 px-3.5 py-1 rounded-full bg-[#C5A880]/15 border border-[#C5A880]/30 text-[#C5A880] text-xs font-semibold uppercase tracking-[0.2em] shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#C5A880] animate-pulse"></span>
                <span>Admin Sanctuary</span>
            </div>
            <p class="mt-2 text-xs text-[#FAF7F2]/60 font-light tracking-wide">
                Sign in with your verified administrator credentials
            </p>
        </div>

        <!-- Login Card with Original Theme & Elevated Polish -->
        <div class="relative bg-[#1A2C24]/90 backdrop-blur-xl border border-[#C5A880]/30 rounded-3xl p-6 sm:p-10 shadow-[0_20px_60px_rgba(0,0,0,0.5)] overflow-hidden transition-all duration-300 hover:border-[#C5A880]/45">

            <!-- Top Gold Shimmer Accent Line -->
            <div class="absolute top-0 left-0 right-0 h-[2px] shimmer-accent-line"></div>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-200 text-xs flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-950/60 border border-rose-500/40 text-rose-200 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-start gap-2">
                            <svg class="w-3.5 h-3.5 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs uppercase tracking-wider font-semibold text-[#FAF7F2]/80 mb-2">
                        Email Address
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#C5A880] group-focus-within:text-[#D4AF37] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="example@mail.com"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-[#FAF7F2]/15 text-[#FAF7F2] placeholder-[#FAF7F2]/30 text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880] focus:bg-white/[0.08] transition duration-200">
                    </div>
                </div>

                <!-- Password Input with Show/Hide Eye Toggle -->
                <div>
                    <label for="password" class="block text-xs uppercase tracking-wider font-semibold text-[#FAF7F2]/80 mb-2">
                        Password
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#C5A880] group-focus-within:text-[#D4AF37] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input type="password" name="password" id="password" required placeholder="••••••••••••"
                               class="w-full pl-10 pr-12 py-3 rounded-xl bg-white/5 border border-[#FAF7F2]/15 text-[#FAF7F2] placeholder-[#FAF7F2]/30 text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880] focus:bg-white/[0.08] transition duration-200">
                        <button type="button" id="toggle-password-btn" class="absolute right-3.5 top-1/2 -translate-y-1/2 p-1 flex items-center justify-center text-[#C5A880]/70 hover:text-[#FAF7F2] transition cursor-pointer z-10" aria-label="Toggle password visibility">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg id="eye-off-icon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Link -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-[#FAF7F2]/80 select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-white/5 border-[#FAF7F2]/20 text-[#C5A880] focus:ring-[#C5A880] focus:ring-offset-0">
                        <span>Keep me logged in</span>
                    </label>
                    <a href="{{ route('home') }}" class="text-[#C5A880] hover:underline">
                        Return to site
                    </a>
                </div>

                <!-- Animated Shimmer Submit Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-[#C5A880] via-[#D4AF37] to-[#C5A880] text-[#1A2C24] font-semibold text-xs uppercase tracking-[0.18em] shadow-[0_4px_20px_rgba(197,168,128,0.35)] hover:shadow-[0_8px_30px_rgba(197,168,128,0.55)] hover:brightness-105 active:scale-[0.99] transition duration-200 btn-shine flex items-center justify-center gap-2 group cursor-pointer">
                    <span>Authorize &amp; Sign In</span>
                    <svg class="w-4 h-4 text-[#1A2C24] transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </div>

        <!-- Back to Website Footer -->
        <div class="text-center mt-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs text-[#FAF7F2]/50 hover:text-[#C5A880] transition group">
                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Sumi's Beauty World portal</span>
            </a>
        </div>

    </div>

    <!-- Password Visibility Toggle Script -->
    <script>
        (function() {
            var toggleBtn = document.getElementById('toggle-password-btn');
            var passwordInput = document.getElementById('password');
            var eyeIcon = document.getElementById('eye-icon');
            var eyeOffIcon = document.getElementById('eye-off-icon');

            if (toggleBtn && passwordInput && eyeIcon && eyeOffIcon) {
                toggleBtn.addEventListener('click', function() {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        eyeIcon.classList.add('hidden');
                        eyeOffIcon.classList.remove('hidden');
                    } else {
                        passwordInput.type = 'password';
                        eyeIcon.classList.remove('hidden');
                        eyeOffIcon.classList.add('hidden');
                    }
                });
            }
        })();
    </script>

</body>
</html>
