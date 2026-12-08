
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1F2A44">

    <title>@yield('title') | BoardingFinder</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-page">

    <main class="auth-shell">

        <section class="auth-main">

            <a class="logo auth-logo" href="{{ route('home') }}">
                <i class="fa-solid fa-house-chimney"></i>
                BoardingFinder
            </a>

            <div class="auth-content">
                @yield('content')
            </div>

            <p class="auth-footnote">
                © {{ date('Y') }} BoardingFinder · Local Boarding House Locator
            </p>

        </section>

        <aside class="auth-aside">

            <div class="auth-orbit orbit-one"></div>
            <div class="auth-orbit orbit-two"></div>

            <div class="auth-aside-content">

                <span class="auth-kicker">
                    <i class="fa-solid fa-location-dot"></i>
                    YOUR NEXT PLACE STARTS HERE
                </span>

                <h2>
                    Find a place<br>
                    closer to <em>home.</em>
                </h2>

                <p>
                    Explore boarding houses around Calauan, San Pablo, Los Baños, and Bay.
                </p>

                <div class="auth-feature">
                    <span>
                        <i class="fa-solid fa-map-location-dot"></i>
                    </span>
                    <div>
                        <strong>Explore local places</strong>
                        <small>Browse by municipality and barangay</small>
                    </div>
                </div>

                <div class="auth-feature">
                    <span>
                        <i class="fa-solid fa-house-user"></i>
                    </span>
                    <div>
                        <strong>For renters and owners</strong>
                        <small>Find a room or manage your property</small>
                    </div>
                </div>

                <div class="auth-campus">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Campus reference</span>
                    <strong>PUP Calauan Campus</strong>
                    <small>Barangay Kanluran, Calauan</small>
                </div>

            </div>

            <div class="auth-aside-bottom">
                BOARDINGFINDER <span>•</span> LAGUNA, PHILIPPINES
            </div>

        </aside>

    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);

                if (!input) return;

                const show = input.type === 'password';

                input.type = show ? 'text' : 'password';

                button.setAttribute(
                    'aria-label',
                    show ? 'Hide password' : 'Show password'
                );

                button.innerHTML = show
                    ? '<i class="fa-regular fa-eye-slash"></i>'
                    : '<i class="fa-regular fa-eye"></i>';
            });
        });
    </script>

</body>
</html>
