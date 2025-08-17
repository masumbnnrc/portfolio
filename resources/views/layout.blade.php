<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Portfolio')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- THEME OVERRIDES: প্রতি পেজে আলাদা কালার/থিম --}}
    <style>
      /* Default (fallback) */
      :root {
        --bg1:#0b1020; --bg2:#0f1230;
        --card:#111731; --text:#e8ebff; --muted:#aab2e6;
        --accent:#6aa9ff; --accent2:#8affc1;
      }
      body{ background: linear-gradient(120deg, var(--bg1), var(--bg2)); }

      /* Home theme: Blue → Purple neon */
      body[data-page="home"]{
        --bg1:#0e1435; --bg2:#1a114b;
        --card:#141a3a; --text:#ecf0ff; --muted:#b7c0ff;
        --accent:#6da8ff; --accent2:#b58bff;
      }

      /* About theme: Emerald → Teal fresh */
      body[data-page="about"]{
        --bg1:#05251f; --bg2:#0b3c33;
        --card:#0e2f2a; --text:#eafff8; --muted:#a1e7d7;
        --accent:#34e5a7; --accent2:#6af7d2;
      }

      /* Projects theme: Orange → Pink creative */
      body[data-page="projects"]{
        --bg1:#28130a; --bg2:#3b0f1f;
        --card:#2b1a16; --text:#fff2ec; --muted:#ffcbb6;
        --accent:#ff9a4d; --accent2:#ff6fa8;
      }

      /* Blog theme: Indigo → Fuchsia editorial */
      body[data-page="blog"]{
        --bg1:#120a2b; --bg2:#2a0d3c;
        --card:#1a1336; --text:#f3e9ff; --muted:#c9b6ff;
        --accent:#8b76ff; --accent2:#ff75d8;
      }

      /* Contact theme: Cyan → Azure calm */
      body[data-page="contact"]{
        --bg1:#062238; --bg2:#083a59;
        --card:#0c2b43; --text:#e6f7ff; --muted:#a6dfff;
        --accent:#36c6ff; --accent2:#9fe7ff;
      }

      /* Base components pick up variables from your existing CSS */
      header .nav a:hover { background: rgba(255,255,255,.08); }
      .card { background: var(--card); }
      .btn { background: var(--accent); color:#000; }
      .btn.btn-outline { color: var(--text); border-color: rgba(255,255,255,.25); }
      .tags li { background: color-mix(in oklab, var(--accent) 18%, transparent); border-color: color-mix(in oklab, var(--accent) 35%, transparent); }
      .footer { background: color-mix(in oklab, var(--bg2) 85%, black); }
    </style>
</head>
<body data-page="{{ Route::currentRouteName() }}">
    <header class="container">
        <nav class="nav">
            <a href="{{ route('home') }}" class="brand">My Portfolio</a>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('projects') }}">Projects</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="container content">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Ostad Laravel Dhaka.</p>
        </div>
    </footer>

    <script>
      // Demo contact form safeguard (unchanged)
      document.addEventListener('DOMContentLoaded', () => {
          const form = document.querySelector('#contact-form');
          if (form) {
              form.addEventListener('submit', (e) => {
                  e.preventDefault();
                  alert('Thanks! (demo form)');
              });
          }
      });
    </script>
</body>
</html>
