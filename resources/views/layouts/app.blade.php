<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'TIX ID')</title>

    {{-- style --}}
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/card.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/detail.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/booking.css') }}">

    {{-- fonts --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>

<body>
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        (function() {
            const themeToggleBtn = document.getElementById('theme-toggle');
            const currentTheme = localStorage.getItem('theme');

            // Cek tema saat halaman dimuat
            if (currentTheme === 'dark') {
                document.body.classList.add('dark-theme');
                if (themeToggleBtn) themeToggleBtn.innerText = '☀️ Light Mode';
            }

            // Jalankan fungsi klik jika tombol terdeteksi di navbar
            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    document.body.classList.toggle('dark-theme');
                    
                    let theme = 'light';
                    if (document.body.classList.contains('dark-theme')) {
                        theme = 'dark';
                        themeToggleBtn.innerText = '☀️ Light Mode';
                    } else {
                        themeToggleBtn.innerText = '🌙 Dark Mode';
                    }
                    localStorage.setItem('theme', theme);
                });
            }
        })();
    </script>
</body>
</html>