@extends('layouts.app')

@section('title', 'About Me | Kumar Gaurav')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')

<div class="about-page">

    <!-- About Hero -->
    <section class="about-hero">
        <span class="about-label">GET TO KNOW ME</span>

        <h1>
            More Than<br>
            Just A <span>Developer.</span>
        </h1>

        <p class="about-intro">
            I'm Kumar Gaurav, a passionate developer interested in
            building modern websites and meaningful digital experiences.
            I enjoy transforming creative ideas into practical web solutions.
        </p>
    </section>

    <!-- About Profile -->
    <section class="about-content">

        <div class="about-image">
            <img src="{{ asset('images/profile_x.jpg') }}"
                 alt="Kumar Gaurav - Web Developer">
        </div>

        <div class="about-text">

            <span class="about-label">WHO I AM</span>

            <h2>Hello, I'm <span>Kumar Gaurav.</span></h2>

            <p>
                I am passionate about web development and technology.
                I enjoy creating responsive, user-friendly and visually
                appealing websites.
            </p>

            <p>
                My development journey involves learning, experimenting
                and building projects using technologies like Laravel,
                PHP, HTML, CSS and JavaScript.
            </p>

            <p>
                I believe that good development is not just about writing
                code. It's about understanding problems, finding solutions
                and creating better experiences for users.
            </p>

            <p>
                I am continuously improving my technical knowledge and
                looking forward to working on exciting real-world projects.
            </p>

            <a href="{{ url('/projects') }}" class="about-btn">
                Explore My Projects ↗
            </a>

        </div>
    </section>

    <!-- Stats -->
    <section class="about-stats">

        <div class="stat-item">
            <h3>01</h3>
            <p>Passion for Technology</p>
        </div>

        <div class="stat-item">
            <h3>02</h3>
            <p>Continuous Learning</p>
        </div>

        <div class="stat-item">
            <h3>03</h3>
            <p>Creative Problem Solving</p>
        </div>

    </section>

    <!-- My Approach -->
    <section class="about-approach">

        <span class="about-label">MY APPROACH</span>

        <h2>How I Think & Work.</h2>

        <div class="approach-grid">

            <div class="approach-card">
                <span class="number">01</span>
                <h3>Creative Thinking</h3>
                <p>
                    I focus on turning ideas into attractive,
                    meaningful and user-friendly digital experiences.
                </p>
            </div>

            <div class="approach-card">
                <span class="number">02</span>
                <h3>Clean Development</h3>
                <p>
                    I believe in organized code, responsive layouts
                    and building websites with a strong foundation.
                </p>
            </div>

            <div class="approach-card">
                <span class="number">03</span>
                <h3>Continuous Growth</h3>
                <p>
                    I keep learning new technologies, improving my
                    skills and exploring better ways to solve problems.
                </p>
            </div>

        </div>
    </section>

    <!-- Contact CTA -->
    <section class="about-cta">

        <h2>Let's Build Something Great.</h2>

        <p>
            Have an idea, project or opportunity?
            Let's connect and create something meaningful together.
        </p>

        <a href="{{ url('/contact') }}">
            Let's Talk ↗
        </a>

    </section>

</div>

@endsection