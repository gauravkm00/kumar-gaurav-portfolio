
@extends('layouts.app')

@section('title', 'My Projects | Kumar Gaurav')

@section('content')

<section class="projects-page">

    {{-- HERO SECTION --}}
    <div class="projects-hero">

        <span class="projects-label">MY SELECTED WORK</span>

        <h1>
            Turning Ideas Into <span>Reality.</span>
        </h1>

        <p>
            A collection of projects where I explore ideas,
            solve problems and build meaningful digital experiences
            using modern web technologies.
        </p>

    </div>


    {{-- PROJECTS GRID --}}
    <div class="projects-grid">

        {{-- PROJECT 01 --}}
        <div class="project-card">

            <div class="project-image portfolio-image">
                <span>01</span>
                <div class="project-placeholder">KG.</div>
            </div>

            <div class="project-info">

                <div class="project-meta">
                    <span>PERSONAL PROJECT</span>
                    <span>2026</span>
                </div>

                <h2>Personal Developer Portfolio</h2>

                <p>
                    A professional personal portfolio website to
                    showcase my skills, experience, projects and
                    development journey.
                </p>

                <div class="project-tech">
                    <span>Laravel</span>
                    <span>PHP</span>
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                </div>

                <a href="https://github.com/gauravkm00/kumar-gaurav-portfolio"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="project-link">
                    View on GitHub ↗
                </a>

            </div>

        </div>


        {{-- PROJECT 02 --}}
        <div class="project-card">

            <div class="project-image medical-image">
                <span>02</span>
                <div class="project-placeholder">GS MEDICAL</div>
            </div>

            <div class="project-info">

                <div class="project-meta">
                    <span>DEVELOPMENT PROJECT</span>
                    <span>IN PROGRESS</span>
                </div>

                <h2>GS Medical ERP</h2>

                <p>
                    An ERP project concept focused on managing
                    medical business operations through a
                    centralized web application.
                </p>

                <div class="project-tech">
                    <span>Laravel</span>
                    <span>PHP</span>
                    <span>MySQL</span>
                    <span>HTML</span>
                    <span>CSS</span>
                </div>

                <span class="project-status">Currently In Progress</span>

            </div>

        </div>


        {{-- PROJECT 03 --}}
        <div class="project-card">

            <div class="project-image college-image">
                <span>03</span>
                <div class="project-placeholder">GS COLLEGE</div>
            </div>

            <div class="project-info">

                <div class="project-meta">
                    <span>WEB DESIGN PRACTICE</span>
                    <span>LEARNING</span>
                </div>

                <h2>College Website</h2>

                <p>
                    A college website practice project featuring
                    navigation, admission information, courses
                    and responsive page layouts.
                </p>

                <div class="project-tech">
                    <span>HTML5</span>
                    <span>CSS3</span>
                    <span>JavaScript</span>
                </div>

                <span class="project-status">Learning Project</span>

            </div>

        </div>

    </div>


    {{-- BOTTOM CTA --}}
    <section class="projects-cta">

        <span>HAVE A PROJECT IN MIND?</span>

        <h2>
            Let's Create Something
            <span>Remarkable.</span>
        </h2>

        <p>
            I'm always interested in exploring new ideas,
            learning technologies and working on exciting projects.
        </p>

        <a href="{{ url('/contact') }}">
            Start a Conversation ↗
        </a>

    </section>

</section>

@endsection
