
@extends('layouts.app')

@section('title', 'Contact Me | Kumar Gaurav')

@section('content')

<section class="contact-page">

    {{-- HERO SECTION --}}
    <div class="contact-hero">

        <span class="contact-label">GET IN TOUCH</span>

        <h1>
            Let's Start a<br>
            <span>Conversation.</span>
        </h1>

        <p>
            Have a project idea, collaboration opportunity,
            or just want to say hello? I'd love to hear from you.
        </p>

    </div>


    {{-- CONTACT CONTENT --}}
    <div class="contact-container">

        {{-- LEFT SIDE --}}
        <div class="contact-info">

            <span class="contact-label">CONTACT INFORMATION</span>

            <h2>Let's Connect.</h2>

            <p>
                I'm open to opportunities in web development,
                Laravel development and software development.
            </p>

            <div class="contact-detail">
                <span>EMAIL</span>
               <a href="mailto:gaurav.kmkhg123@gmail.com">
                    gaurav.kmkhg123@gmail.com
                </a>
            </div>

            <div class="contact-detail">
                <span>LOCATION</span>
                <p>Forbesganj, Bihar, India</p>
            </div>

            <div class="contact-detail">
                <span>GITHUB</span>
                <a href="https://github.com/gauravkm00"
                   target="_blank"
                   rel="noopener noreferrer">
                    github.com/gauravkm00 ↗
                </a>
            </div>

            <div class="contact-detail">
                <span>LINKEDIN</span>
                <a href="https://www.linkedin.com/in/gaurav-kumar-279149176/"
                   target="_blank"
                   rel="noopener noreferrer">
                    Connect on LinkedIn ↗
                </a>
            </div>

        </div>


        {{-- RIGHT SIDE: CONTACT FORM --}}
        <div class="contact-form-box">

            <h2>Send Me a Message.</h2>

            <p>Fill in the details below and let's discuss your idea.</p>
              {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="form-success">
                        {{ session('success') }}
                    </div>
                @endif

            <form action="{{ route('contact.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="name">Your Name</label>

                    <input type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your name"
                        required>

                    @error('name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Your Email</label>

                    <input type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required>

                    @error('email')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>

                    <input type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        placeholder="What is this about?"
                        required>

                    @error('subject')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message">Your Message</label>

                    <textarea id="message"
                            name="message"
                            rows="5"
                            placeholder="Write your message..."
                            required>{{ old('message') }}</textarea>

                    @error('message')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="contact-submit">
                    Send Message ↗
                </button>

            </form>

        </div>

    </div>

</section>

@endsection
