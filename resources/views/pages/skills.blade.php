@extends('layouts.app')

@section('title', 'My Skills | Kumar Gaurav')

@section('content')

<section class="skills-page">

    <div class="skills-hero">
        <span class="skills-label">MY EXPERTISE</span>

        <h1>
            Skills & <span>Technologies.</span>
        </h1>

        <p>
            The tools and technologies I use to transform ideas
            into modern, functional and responsive web experiences.
        </p>
    </div>

    <div class="skills-grid">

        <div class="skill-card">
            <span class="skill-number">01</span>
            <h2>HTML5</h2>
            <p>Building structured and semantic web pages.</p>
            <span class="skill-tag">Frontend</span>
        </div>

        <div class="skill-card">
            <span class="skill-number">02</span>
            <h2>CSS3</h2>
            <p>Creating responsive layouts and attractive interfaces.</p>
            <span class="skill-tag">Frontend</span>
        </div>

        <div class="skill-card">
            <span class="skill-number">03</span>
            <h2>JavaScript</h2>
            <p>Adding interactivity and dynamic functionality.</p>
            <span class="skill-tag">Programming</span>
        </div>

        <div class="skill-card">
            <span class="skill-number">04</span>
            <h2>PHP</h2>
            <p>Developing server-side logic and web applications.</p>
            <span class="skill-tag">Backend</span>
        </div>

        <div class="skill-card">
            <span class="skill-number">05</span>
            <h2>Laravel</h2>
            <p>Building structured web applications using Laravel.</p>
            <span class="skill-tag">Framework</span>
        </div>

        <div class="skill-card">
            <span class="skill-number">06</span>
            <h2>MySQL</h2>
            <p>Managing and organizing relational database information.</p>
            <span class="skill-tag">Database</span>
        </div>

        <div class="skill-card">
            <span class="skill-number">07</span>
            <h2>Python</h2>
            <p>Writing programs, solving problems and exploring automation and AI fundamentals.</p>
            <span class="skill-tag">Programming</span>
        </div>

    </div>

    <div class="skills-bottom">
        <h2>Always Learning. Always Growing.</h2>
        <p>
            I believe that technology never stops evolving,
            and neither should a developer.
        </p>
        <a href="{{ url('/contact') }}">Let's Work Together ↗</a>
    </div>

</section>

@endsection
