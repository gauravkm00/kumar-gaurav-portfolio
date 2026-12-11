
<header class="navbar">

    {{-- LOGO --}}
    <a href="{{ url('/') }}" class="logo">
        KG<span>.</span>
    </a>

    {{-- NAVIGATION --}}
    <nav class="nav-menu" id="navMenu">

        <a href="{{ url('/') }}"
           class="{{ request()->is('/') ? 'active' : '' }}">
            Home
        </a>

        <a href="{{ url('/about') }}"
           class="{{ request()->is('about') ? 'active' : '' }}">
            About
        </a>
        <a href="{{ url('/skills') }}"
        class="{{ request()->is('skills') ? 'active' : '' }}">
            Skills
        </a>

        <a href="{{ url('/projects') }}"
           class="{{ request()->is('projects') ? 'active' : '' }}">
            Projects
        </a>

        <a href="{{ url('/contact') }}"
           class="{{ request()->is('contact') ? 'active' : '' }}">
            Contact
        </a>

    </nav>

    {{-- RIGHT SIDE --}}
    <div class="nav-right">

        <a href="{{ url('/contact') }}" class="nav-btn">
            Let's Talk <span>↗</span>
        </a>

        {{-- MOBILE MENU BUTTON --}}
        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Toggle navigation"
            aria-expanded="false"
            aria-controls="navMenu">

            <span></span>
            <span></span>

        </button>

    </div>

</header>

{{-- MOBILE MENU SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (!menuToggle || !navMenu) {
        return;
    }

    // Open / Close Mobile Menu
    menuToggle.addEventListener('click', function () {

        const isOpen = navMenu.classList.toggle('show');

        menuToggle.classList.toggle('open', isOpen);

        menuToggle.setAttribute(
            'aria-expanded',
            isOpen ? 'true' : 'false'
        );

    });

    // Close Menu After Clicking a Link
    navMenu.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', function () {

            navMenu.classList.remove('show');
            menuToggle.classList.remove('open');

            menuToggle.setAttribute('aria-expanded', 'false');

        });

    });

});
</script>
