<header class="navbar">

    {{-- LOGO --}}
    <a href="/" class="logo">
        KG<span>.</span>
    </a>

    {{-- NAVIGATION --}}
    <nav class="nav-menu" id="navMenu">

        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
            Home
        </a>

        <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">
            About
        </a>

        <a href="/projects" class="{{ request()->is('projects') ? 'active' : '' }}">
            Projects
        </a>

        <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">
            Contact
        </a>

    </nav>

    {{-- RIGHT SIDE --}}
    <div class="nav-right">

        <a href="/contact" class="nav-btn">
            Let's Talk <span>↗</span>
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Toggle navigation"
                aria-expanded="false"
                aria-controls="navMenu">

            <span></span>
            <span></span>

        </button>

    </div>

</header>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    menuToggle.addEventListener('click', function () {

        const isOpen = navMenu.classList.toggle('show');

        menuToggle.classList.toggle('open', isOpen);

        menuToggle.setAttribute('aria-expanded', isOpen);

    });

    navMenu.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            navMenu.classList.remove('show');
            menuToggle.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');

        });

    });
</script>
