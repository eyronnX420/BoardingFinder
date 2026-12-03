
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#173D3A">
    <title>@yield('title') | BoardingFinder</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page">

    <main class="auth-shell">

        <!-- LEFT: LOGIN / REGISTER -->
        <section class="auth-form-panel">

            <div class="auth-form-content">

                <a class="logo auth-logo" href="{{ route('home') }}">
                    <i class="fa-solid fa-house-chimney"></i>
                    BoardingFinder
                </a>

                <div class="auth-form-inner">
                    @yield('content')
                </div>

                <div class="auth-card-decoration" aria-hidden="true">
                    <span></span>
                    <span></span>
                </div>

            </div>

            <p class="auth-form-footer">
                © {{ date('Y') }} BoardingFinder. All rights reserved.
            </p>

        </section>

        <!-- RIGHT: DECORATIVE PANEL -->
        <aside class="auth-visual-panel">

            <a class="auth-visual-back" href="{{ route('home') }}">
                <i class="fa-solid fa-arrow-left"></i>
                Back to website
            </a>

            <div class="visual-orb visual-orb-one"></div>
            <div class="visual-orb visual-orb-two"></div>

            <div class="auth-visual-content">

                <span class="visual-eyebrow">
                    <i class="fa-solid fa-location-dot"></i>
                    FIND YOUR PLACE
                </span>

                <h2>
                    Your next home
                    <span>is closer than you think.</span>
                </h2>

                <p>
                    Discover comfortable and affordable boarding houses
                    that fit your lifestyle, location, and budget.
                </p>

                <div class="visual-house">
                    <div class="house-icon">
                        <i class="fa-solid fa-house-chimney"></i>
                    </div>

                    <div>
                        <strong>Find a place to call home</strong>
                        <span>Explore boarding houses with ease.</span>
                    </div>

                    <i class="fa-solid fa-arrow-up-right-from-square visual-arrow"></i>
                </div>

                <div class="visual-feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <strong>Explore different locations</strong>
                        <span>Find a place that feels right for you.</span>
                    </div>
                </div>


            </div>

            <div class="auth-visual-footer">
                A better way to find a place to call home.
            </div>

        </aside>

    </main>

    <script>
        document.querySelectorAll('.password-toggle').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const targetId = toggle.dataset.target || 'password';
                const passwordInput = document.getElementById(targetId);

                if (!passwordInput) return;

                const showPassword = passwordInput.type === 'password';
                passwordInput.type = showPassword ? 'text' : 'password';

                toggle.setAttribute(
                    'aria-label',
                    showPassword ? 'Hide password' : 'Show password'
                );

                toggle.setAttribute('aria-pressed', String(showPassword));

                toggle.innerHTML = showPassword
                    ? '<i class="fa-regular fa-eye-slash"></i>'
                    : '<i class="fa-regular fa-eye"></i>';
            });
        });
    </script>

</body>
</html>
