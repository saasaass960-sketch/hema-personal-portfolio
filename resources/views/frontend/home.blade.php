
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $profile?->name_en ?? 'Portfolio' }} | Portfolio
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>

<body>

@php
    $isAr = app()->getLocale() === 'ar';

    $field = fn($item, $name) => $item
        ? ($item->{$name . ($isAr ? '_ar' : '_en')} ?? '')
        : '';

    $dateFormat = fn($date) => $date
        ? \Carbon\Carbon::parse($date)->format('M Y')
        : ($isAr ? 'حتى الآن' : 'Present');
@endphp

<!-- Navbar -->
<nav class="navbar">
    <div class="container nav-content">

        <a href="{{ url('/') }}" class="logo">Portfolio.</a>
        <button type="button" class="menu-toggle" id="menuToggle">
    ☰
</button>
        <div class="nav-links">
            <a href="#home">{{ $isAr ? 'الرئيسية' : 'Home' }}</a>
            <a href="#about">{{ $isAr ? 'عني' : 'About' }}</a>
            <a href="#education">{{ $isAr ? 'التعليم' : 'Education' }}</a>
            <a href="#experience">{{ $isAr ? 'الخبرة' : 'Experience' }}</a>
            <a href="#skills">{{ $isAr ? 'المهارات' : 'Skills' }}</a>
            <a href="#projects">{{ $isAr ? 'المشاريع' : 'Projects' }}</a>
            <a href="#services">{{ $isAr ? 'الخدمات' : 'Services' }}</a>
            <a href="#contact-form">{{ $isAr ? 'تواصل' : 'Contact' }}</a>


            <a href="{{ route('language.switch', $isAr ? 'en' : 'ar') }}"
               class="nav-button">
                {{ $isAr ? 'English' : 'العربية' }}
            </a>
            <button type="button" class="theme-button" id="themeToggle">
    🌙
</button>
        </div>

    </div>
</nav>


<!-- Hero -->
<section class="hero" id="home">
    <div class="container">

        @if($profile?->profile_image)
            <img class="hero-image"
                 src="{{ asset('storage/' . $profile->profile_image) }}"
                 alt="Profile Image">
        @endif

        <p>{{ $isAr ? 'مرحباً، أنا' : "Hello, I'm" }}</p>

        <h1>{{ $field($profile, 'name') }}</h1>

        <h2>{{ $field($profile, 'job_title') }}</h2>

        <p>{{ $field($profile, 'tagline') }}</p>

        <div class="buttons">
            <a href="#projects" class="btn">
                {{ $isAr ? 'مشاريعي' : 'View My Work' }}
            </a>

            @if($profile?->cv_en || $profile?->cv_ar)
                <a href="{{ asset('storage/' . ($isAr ? ($profile->cv_ar ?: $profile->cv_en) : ($profile->cv_en ?: $profile->cv_ar))) }}"
                   target="_blank" class="btn btn-outline">
                    {{ $isAr ? 'تحميل السيرة الذاتية' : 'Download CV' }}
                </a>
            @endif
        </div>

        <div class="buttons">
            @if($settings?->github_url)
                <a href="{{ $settings->github_url }}" target="_blank" rel="noopener noreferrer">GitHub</a>
            @endif

            @if($settings?->linkedin_url)
                <a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            @endif
        </div>

    </div>
</section>


<!-- About -->
<section class="section" id="about">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'نبذة عني' : 'About Me' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'تعرف عليّ أكثر' : 'Get to know me better' }}
        </p>

        <div class="about-content">

            @if($profile?->profile_image)
                <img src="{{ asset('storage/' . $profile->profile_image) }}"
                     alt="About Me">
            @endif

            <div>
                <h3>{{ $field($profile, 'name') }}</h3>

                <p class="about-text">{{ $field($profile, 'about') }}</p>

                @if($field($profile, 'location'))
                    <p style="margin-top:15px;">
                        <strong>{{ $isAr ? 'الموقع:' : 'Location:' }}</strong>
                        {{ $field($profile, 'location') }}
                    </p>
                @endif
            </div>

        </div>
    </div>
</section>


<!-- Education -->
<section class="section section-dark" id="education">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'التعليم' : 'Education' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'المؤهلات والدراسة' : 'My educational background' }}
        </p>

        <div class="cards">
            @foreach($educations as $education)
                <div class="card">

                    <div class="card-date">
                        {{ $dateFormat($education->start_date) }}
                        -
                        {{ $education->is_current ? ($isAr ? 'حتى الآن' : 'Present') : $dateFormat($education->end_date) }}
                    </div>

                    <h3>{{ $field($education, 'institution') }}</h3>

                    <p>{{ $field($education, 'degree') }}</p>
                    <p>{{ $field($education, 'field') }}</p>

                    @if($education->grade)
                        <p>{{ $education->grade }}</p>
                    @endif

                    <p>{{ $field($education, 'description') }}</p>

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- Experience -->
<section class="section" id="experience">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'الخبرات' : 'Experience' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'خبراتي العملية' : 'My professional experience' }}
        </p>

        <div class="cards">
            @foreach($experiences as $experience)
                <div class="card">

                    @if($experience->company_logo)
                        <img src="{{ asset('storage/' . $experience->company_logo) }}"
                             style="width:65px;height:65px;object-fit:contain;margin-bottom:15px;"
                             alt="Company Logo">
                    @endif

                    <div class="card-date">
                        {{ $dateFormat($experience->start_date) }}
                        -
                        {{ $experience->is_current ? ($isAr ? 'حتى الآن' : 'Present') : $dateFormat($experience->end_date) }}
                    </div>

                    <h3>{{ $field($experience, 'position') }}</h3>

                    <p>{{ $field($experience, 'company') }}</p>
                    <p>{{ $field($experience, 'description') }}</p>

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- Skills -->
<section class="section section-dark" id="skills">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'المهارات' : 'My Skills' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'التقنيات والأدوات التي أستخدمها' : 'Technologies and tools I use' }}
        </p>

        <div class="skills-grid">
            @foreach($skills as $skill)
                <div class="skill">

                    <strong>{{ $field($skill, 'name') }}</strong>

                    <small>{{ $skill->category }}</small>

                    <div style="background:#e2e8f0;height:6px;border-radius:10px;margin-top:10px;">
                        <div style="background:var(--primary);height:6px;border-radius:10px;width:{{ $skill->proficiency_level }}%;"></div>
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- Projects -->
<section class="section" id="projects">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'مشاريعي' : 'My Projects' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'بعض المشاريع التي قمت بتنفيذها' : 'Some of the projects I have worked on' }}
        </p>

        <div class="cards">

            @foreach($projects as $project)
                <div class="card">

                    @if($project->featured_image)
                        <img class="project-image"
                             src="{{ asset('storage/' . $project->featured_image) }}"
                             alt="{{ $field($project, 'title') }}">
                    @endif

                    <h3>{{ $field($project, 'title') }}</h3>

                    <p>{{ $field($project, 'short_description') }}</p>

                    <div class="technologies">
                        @foreach($project->technologies as $technology)
                            <span class="technology">
                                {{ $isAr ? ($technology->name_ar ?: $technology->name_en) : $technology->name_en }}
                            </span>
                        @endforeach
                    </div>

                    <div class="card-links">

                        <!-- Project Details Link -->
                        <a href="{{ route('projects.show', $project->slug) }}">
                            {{ $isAr ? 'تفاصيل المشروع' : 'View Details' }}
                        </a>

                        @if($project->github_url)
                            <a href="{{ $project->github_url }}"
                               target="_blank" rel="noopener noreferrer">
                                GitHub
                            </a>
                        @endif

                        @if($project->live_demo_url)
                            <a href="{{ $project->live_demo_url }}"
                               target="_blank" rel="noopener noreferrer">
                                Live Demo
                            </a>
                        @endif

                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>


<!-- Services -->
<section class="section section-dark" id="services">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'الخدمات' : 'Services' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'الخدمات التي أقدمها' : 'What I can do for you' }}
        </p>

        <div class="cards">
            @foreach($services as $service)
                <div class="card">

                    <h3>{{ $field($service, 'title') }}</h3>

                    <p>{{ $field($service, 'description') }}</p>

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- Achievements -->
<section class="section" id="achievements">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'الإنجازات والشهادات' : 'Achievements' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'الشهادات والإنجازات' : 'Certificates and achievements' }}
        </p>

        <div class="cards">
            @foreach($achievements as $achievement)
                <div class="card">

                    @if($achievement->certificate_image)
                        <img class="achievement-image"
                             src="{{ asset('storage/' . $achievement->certificate_image) }}"
                             alt="{{ $field($achievement, 'title') }}">
                    @endif

                    <h3>{{ $field($achievement, 'title') }}</h3>

                    <p>{{ $field($achievement, 'organization') }}</p>

                    <p>{{ $field($achievement, 'description') }}</p>

                    @if($achievement->certificate_url)
                        <div class="card-links">
                            <a href="{{ $achievement->certificate_url }}"
                               target="_blank" rel="noopener noreferrer">
                                {{ $isAr ? 'عرض الشهادة' : 'View Certificate' }}
                            </a>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- Testimonials -->
@if($testimonials->count())
<section class="section section-dark" id="testimonials">
    <div class="container">

        <h2 class="section-title">{{ $isAr ? 'آراء العملاء' : 'Testimonials' }}</h2>

        <p class="section-subtitle">
            {{ $isAr ? 'ماذا يقول الآخرون' : 'What people say about me' }}
        </p>

        <div class="cards">
            @foreach($testimonials as $testimonial)
                <div class="card">

                    <h3>{{ $testimonial->person_name }}</h3>

                    <p>{{ $testimonial->person_position }}</p>

                    <p>{{ $testimonial->company_name }}</p>

                    <p>
                        {{ $isAr
                            ? ($testimonial->content_ar ?: $testimonial->content_en)
                            : $testimonial->content_en }}
                    </p>

                </div>
            @endforeach
        </div>

    </div>
</section>
@endif


<!-- Contact -->


<!-- Contact -->
<section id="contact-form">
    <div class="container">

        <div class="contact-header">
            <h2 class="section-title">
                {{ $isAr ? 'تواصل معي' : 'Get In Touch' }}
            </h2>

            <p class="contact-subtitle">
                {{ $isAr
                    ? 'عندك مشروع أو فرصة عمل؟ يسعدني أسمع منك.'
                    : "Have a project or opportunity? I'd love to hear from you." }}
            </p>
        </div>

        <div class="contact-wrapper">

            <div class="contact-info">
                <div>
                    <h3>{{ $isAr ? 'خلينا نتواصل' : "Let's Connect" }}</h3>

                    <p>
                        {{ $isAr
                            ? 'يسعدني استقبال رسائلك ومناقشة فرص التعاون والمشاريع الجديدة.'
                            : "I'd be happy to hear from you and discuss new projects and opportunities." }}
                    </p>
                </div>

                @if($field($profile, 'location'))
                    <div class="contact-info-item">
                        <div class="contact-info-icon">📍</div>
                        <div>
                            <strong>{{ $isAr ? 'الموقع' : 'Location' }}</strong>
                            <p>{{ $field($profile, 'location') }}</p>
                        </div>
                    </div>
                @endif

                @if($settings?->github_url)
                    <div class="contact-info-item">
                        <div class="contact-info-icon">⌘</div>
                        <div>
                            <strong>GitHub</strong>
                            <p>
                                <a href="{{ $settings->github_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    {{ $isAr ? 'زيارة حسابي' : 'Visit my profile' }}
                                </a>
                            </p>
                        </div>
                    </div>
                @endif

                @if($settings?->linkedin_url)
                    <div class="contact-info-item">
                        <div class="contact-info-icon">in</div>
                        <div>
                            <strong>LinkedIn</strong>
                            <p>
                                <a href="{{ $settings->linkedin_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    {{ $isAr ? 'زيارة حسابي' : 'Visit my profile' }}
                                </a>
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <form action="{{ route('contact.store') }}"
                  method="POST"
                  class="contact-form">

                @csrf

                <h3>{{ $isAr ? 'ابعتلي رسالة' : 'Send Me a Message' }}</h3>

                @if(session('success'))
                    <div class="contact-alert contact-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="contact-alert contact-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="contact-name">
                        {{ $isAr ? 'الاسم' : 'Name' }}
                    </label>

                    <input id="contact-name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="{{ $isAr ? 'اكتب اسمك' : 'Enter your name' }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="contact-email">Email</label>

                    <input id="contact-email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="example@email.com"
                           required>
                </div>

                <div class="form-group">
                    <label for="contact-subject">
                        {{ $isAr ? 'الموضوع' : 'Subject' }}
                    </label>

                    <input id="contact-subject"
                           type="text"
                           name="subject"
                           value="{{ old('subject') }}"
                           placeholder="{{ $isAr ? 'موضوع الرسالة' : 'Message subject' }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="contact-message">
                        {{ $isAr ? 'الرسالة' : 'Message' }}
                    </label>

                    <textarea id="contact-message"
                              name="message"
                              rows="6"
                              placeholder="{{ $isAr ? 'اكتب رسالتك هنا...' : 'Write your message here...' }}"
                              required>{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn">
                    {{ $isAr ? 'إرسال الرسالة' : 'Send Message' }}
                </button>

            </form>

        </div>
    </div>
</section>




<!-- Footer -->
<footer>
    <div class="container">

        <p>
            &copy; {{ date('Y') }}
            {{ $field($profile, 'name') }}.
            {{ $isAr ? 'جميع الحقوق محفوظة.' : 'All Rights Reserved.' }}
        </p>

        <div style="margin-top:15px;">

            @if($settings?->github_url)
                <a href="{{ $settings->github_url }}" target="_blank" rel="noopener noreferrer">GitHub</a>
            @endif

            @if($settings?->linkedin_url)
                <a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            @endif

            @if($settings?->facebook_url)
                <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer">Facebook</a>
            @endif

            @if($settings?->instagram_url)
                <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer">Instagram</a>
            @endif

            @if($settings?->youtube_url)
                <a href="{{ $settings->youtube_url }}" target="_blank" rel="noopener noreferrer">YouTube</a>
            @endif

        </div>

    </div>
</footer>

<script>
    const themeToggle = document.getElementById('themeToggle');

    // Load saved theme
    const savedTheme = localStorage.getItem('portfolio-theme');

    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        themeToggle.textContent = '☀️';
    }

    // Toggle theme
    themeToggle.addEventListener('click', function () {
        document.body.classList.toggle('dark-mode');

        const isDark = document.body.classList.contains('dark-mode');

        localStorage.setItem(
            'portfolio-theme',
            isDark ? 'dark' : 'light'
        );

        themeToggle.textContent = isDark ? '☀️' : '🌙';
    });
    const menuToggle = document.getElementById('menuToggle');
const navLinks = document.querySelector('.nav-links');

menuToggle.addEventListener('click', function () {
    navLinks.classList.toggle('active');

    menuToggle.textContent =
        navLinks.classList.contains('active') ? '✕' : '☰';
});

// Close menu after clicking a navigation link
navLinks.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
        navLinks.classList.remove('active');
        menuToggle.textContent = '☰';
    });
});
</script>

</body>
</html>
