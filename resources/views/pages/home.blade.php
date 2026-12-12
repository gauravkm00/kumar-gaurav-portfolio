@extends('layouts.app')

@section('title', 'Kumar Gaurav | Developer Portfolio')

@section('content')

{{-- HERO SECTION --}}
<section class="hero">

    <div class="hero-content">

        <p class="intro">HELLO, I'M KUMAR GAURAV</p>

        <h1>
            Crafting Digital
            <span>Experiences.</span>
        </h1>

        <p class="hero-description">
            I am a passionate developer who loves building
            modern websites and digital experiences with
            clean, creative and scalable code.
        </p>

        <div class="hero-buttons">
            <a href="/projects" class="primary-btn">
                Explore My Work ↗
            </a>

            <a href="/contact" class="secondary-btn">
                Contact Me
            </a>
        </div>

        <div class="hero-info">
            <span>WEB DEVELOPER</span>
            <span>CREATIVE THINKER</span>
            <span>TECH ENTHUSIAST</span>
        </div>

    </div>

    <div class="hero-image">

        <div class="image-frame">
            <img src="{{ asset('images/profile_f1.jpg') }}"
                 alt="Kumar Gaurav">
        </div>

        <div class="floating-card">
            {{-- <span>✦</span> --}}
            Building the Future
        </div>

        <div class="image-number">01 / DEVELOPER</div>

    </div>

</section>


{{-- MARQUEE SECTION --}}
<div class="marquee-section">
    <div class="marquee-track">
        <span>WEB DEVELOPMENT ✳</span>
        <span>CREATIVE DESIGN ✳</span>
        <span>DIGITAL SOLUTIONS ✳</span>
        <span>WEB DEVELOPMENT ✳</span>
        <span>CREATIVE DESIGN ✳</span>
        <span>DIGITAL SOLUTIONS ✳</span>
    </div>
</div>


{{-- ABOUT SECTION --}}
<section class="about-section" id="about">

    <div class="section-top">
        <span>01 / ABOUT ME</span>
        <span>GET TO KNOW ME</span>
    </div>

    <div class="about-grid">

        <div class="about-heading">
            <h2>
                A Developer
                With A Passion
                For <span>Creating.</span>
            </h2>

            <div class="about-symbol">✳</div>
        </div>

        <div class="about-content">

            <p class="about-highlight">
                I believe every great digital experience
                starts with a simple idea and the right
                approach to technology.
            </p>

            <p>
                I'm Kumar Gaurav, a passionate developer
                interested in building modern websites,
                web applications and innovative digital products.
            </p>

            <p>
                I enjoy learning new technologies, solving
                real-world problems and transforming creative
                ideas into functional digital experiences.
            </p>

            <a href="/about" class="text-link">
                MORE ABOUT ME ↗
            </a>

        </div>

    </div>

    <div class="about-bottom">

        <div>
            <h3>Creative</h3>
            <p>Thinking beyond boundaries.</p>
        </div>

        <div>
            <h3>Technical</h3>
            <p>Building with modern technologies.</p>
        </div>

        <div>
            <h3>Dedicated</h3>
            <p>Always learning and improving.</p>
        </div>

    </div>

</section>


{{-- SKILLS SECTION --}}
<section class="skills-section" id="skills">

    <div class="section-top">
        <span>02 / MY EXPERTISE</span>
        <span>TOOLS I WORK WITH</span>
    </div>

    <div class="section-heading">
        <h2>
            Skills & <span>Technologies.</span>
        </h2>

        <p>
            A combination of creativity, technical knowledge
            and modern development tools.
        </p>
    </div>

    <div class="skills-grid">

        <div class="skill-card">
            <span class="skill-number">01</span>
            <div class="skill-icon">🌐</div>
            <h3>HTML & CSS</h3>
            <p>Modern, responsive and structured web interfaces.</p>
        </div>

        <div class="skill-card">
            <span class="skill-number">02</span>
            <div class="skill-icon">JS</div>
            <h3>JavaScript</h3>
            <p>Interactive and dynamic user experiences.</p>
        </div>

        <div class="skill-card">
            <span class="skill-number">03</span>
            <div class="skill-icon">PHP</div>
            <h3>PHP & Laravel</h3>
            <p>Backend development and powerful web applications.</p>
        </div>

        <div class="skill-card">
            <span class="skill-number">04</span>
            <div class="skill-icon">DB</div>
            <h3>MySQL</h3>
            <p>Database management and structured data.</p>
        </div>

        <div class="skill-card">
            <span class="skill-number">05</span>
            <div class="skill-icon">PY</div>
            <h3>Python</h3>
            <p>Programming, automation and problem-solving.</p>
        </div>

        <div class="skill-card">
            <span class="skill-number">06</span>
            <div class="skill-icon">GH</div>
            <h3>Git & GitHub</h3>
            <p>Version control and project collaboration.</p>
        </div>

    </div>

</section>


{{-- SERVICES SECTION --}}
<section class="services-section" id="services">

    <div class="section-top">
        <span>03 / WHAT I DO</span>
        <span>MY SERVICES</span>
    </div>

    <div class="section-heading">
        <h2>
            Turning Ideas Into
            <span>Solutions.</span>
        </h2>
    </div>

    <div class="service-list">

        <div class="service-item">
            <span class="service-number">01</span>
            <div>
                <h3>Website Development</h3>
                <p>Modern and responsive websites.</p>
            </div>
            <span class="service-arrow">↗</span>
        </div>

        <div class="service-item">
            <span class="service-number">02</span>
            <div>
                <h3>Frontend Development</h3>
                <p>Beautiful and user-friendly interfaces.</p>
            </div>
            <span class="service-arrow">↗</span>
        </div>

        <div class="service-item">
            <span class="service-number">03</span>
            <div>
                <h3>Backend Development</h3>
                <p>Secure and scalable application logic.</p>
            </div>
            <span class="service-arrow">↗</span>
        </div>

        <div class="service-item">
            <span class="service-number">04</span>
            <div>
                <h3>Database Management</h3>
                <p>Efficient data storage and management.</p>
            </div>
            <span class="service-arrow">↗</span>
        </div>

    </div>

</section>


{{-- PROJECTS SECTION --}}
<section class="projects-section" id="projects">

    <div class="section-top">
        <span>04 / SELECTED WORK</span>
        <span>MY PROJECTS</span>
    </div>

    <div class="projects-heading">
        <h2>
            Selected <span>Projects.</span>
        </h2>

        <a href="/projects" class="text-link">
            VIEW ALL PROJECTS ↗
        </a>
    </div>

    <div class="projects-grid">

        <div class="project-card">

            <div class="project-image project-one">
                <span>GS</span>
                <small>01 / 2026</small>
            </div>

            <div class="project-details">
                <div>
                    <h3>GS Tech Solutions</h3>
                    <p>Software Company Website</p>
                </div>

                <a href="/projects">↗</a>
            </div>

            <div class="project-tags">
                <span>Laravel</span>
                <span>PHP</span>
                <span>MySQL</span>
            </div>

        </div>


        <div class="project-card">

            <div class="project-image project-two">
                <span>ERP</span>
                <small>02 / 2026</small>
            </div>

            <div class="project-details">
                <div>
                    <h3>GS Medical ERP</h3>
                    <p>Healthcare Management System</p>
                </div>

                <a href="/projects">↗</a>
            </div>

            <div class="project-tags">
                <span>Laravel</span>
                <span>PHP</span>
                <span>MySQL</span>
            </div>

        </div>

    </div>

</section>


{{-- EXPERIENCE / EDUCATION --}}
<section class="journey-section">

    <div class="section-top">
        <span>05 / MY JOURNEY</span>
        <span>EXPERIENCE & LEARNING</span>
    </div>

    <h2>
        The Journey Of
        <span>Growth.</span>
    </h2>

    <div class="journey-item">
        <span>01</span>
        <div>
            <h3>Web Development</h3>
            <p>Learning and building modern web applications.</p>
        </div>
        <span class="journey-label">DEVELOPMENT</span>
    </div>

    <div class="journey-item">
        <span>02</span>
        <div>
            <h3>Programming & Technology</h3>
            <p>Exploring programming languages and new technologies.</p>
        </div>
        <span class="journey-label">LEARNING</span>
    </div>

    <div class="journey-item">
        <span>03</span>
        <div>
            <h3>Creative Projects</h3>
            <p>Turning ideas into practical digital products.</p>
        </div>
        <span class="journey-label">PROJECTS</span>
    </div>

</section>


{{-- CONTACT SECTION --}}
<section class="contact-section" id="contact">

    <p>06 / LET'S WORK TOGETHER</p>

    <h2>
        Have An Idea?
        Let's Make It
        <span>Happen.</span>
    </h2>

    <p class="contact-description">
        I'm always interested in discussing new ideas,
        creative projects and opportunities.
    </p>

    <a href="/contact" class="contact-button">
        LET'S TALK ↗
    </a>

</section>

@endsection
