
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

    <style>
        :root {
            --primary: #2563eb;
            --cyan: #38bdf8;
            --dark: #111827;
            --light: #f8fafc;
            --text: #64748b;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

      
body {
    font-family: {{ app()->getLocale() === 'ar' ? "'Cairo'" : "'Inter'" }}, sans-serif;
    background: var(--light);
    color: var(--dark);
    line-height: 1.8;
    font-size: 16px;
    font-weight: 400;
}

h1, h2, h3, h4, button, input, textarea {
    font-family: inherit;
}

.section-title {
    font-size: clamp(28px, 4vw, 38px);
    font-weight: 800;
    line-height: 1.4;
}

.section-subtitle {
    font-size: 16px;
    line-height: 1.8;
}


        a {
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        .container {
            width: min(1150px, 90%);
            margin: auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .nav-content {
            min-height: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: var(--dark);
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-button {
            background: var(--primary);
            color: white !important;
            padding: 9px 15px;
            border-radius: 8px;
        }

        .hero {
            min-height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: linear-gradient(135deg, #eff6ff, #f8fafc);
            padding: 70px 0;
        }


.hero-image {
    width: 300px;
    height: 300px;
    object-fit: cover;
    object-position: center;
    border-radius: 50%;
    border: 6px solid white;
    box-shadow: 0 15px 40px #00000020;
    margin-bottom: 25px;
}

.hero h1 {
    font-size: clamp(36px, 5vw, 58px);
    font-weight: 800;
    line-height: 1.4;
    margin: 12px 0;
}

.hero h2 {
    color: var(--primary);
    font-size: clamp(20px, 3vw, 27px);
    font-weight: 700;
    margin-bottom: 18px;
}


        .hero p {
            color: var(--text);
            max-width: 650px;
            margin: 0 auto 25px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: 600;
            border: 0;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .section {
            padding: 85px 0;
        }

        .section-dark {
            background: var(--dark);
            color: white;
        }

        .section-title {
            text-align: center;
            font-size: 34px;
            margin-bottom: 12px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text);
            margin-bottom: 45px;
        }

        .section-dark .section-subtitle {
            color: #cbd5e1;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
            align-items: center;
        }

        .about-content img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 15px;
        }

        .about-text {
            color: var(--text);
            white-space: pre-line;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 5px 20px #00000008;
        }

        .section-dark .card {
            background: #1f2937;
            border-color: #374151;
            color: white;
        }

        .card h3 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .card p {
            color: var(--text);
            font-size: 14px;
            white-space: pre-line;
        }

        .section-dark .card p {
            color: #cbd5e1;
        }

        .card-date {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .skill {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 15px 20px;
            min-width: 150px;
            text-align: center;
        }

        .skill strong {
            display: block;
        }

        .skill small {
            color: var(--text);
        }

        .project-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .technologies {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin: 15px 0;
        }

        .technology {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .card-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .card-links a {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
        }

        .section-dark .card-links a {
            color: var(--cyan);
        }

        .achievement-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .contact-form {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid var(--border);
        }
        



/* Contact Section */
#contact-form {
    padding: 85px 0;
    background: linear-gradient(135deg, #eff6ff, #f8fafc);
    color: var(--dark);
}

#contact-form .contact-header {
    text-align: center;
    margin-bottom: 40px;
}

#contact-form .section-title {
    margin-bottom: 12px;
}

#contact-form .contact-subtitle {
    color: var(--text);
    max-width: 600px;
    margin: auto;
}

.contact-wrapper {
    display: grid;
    grid-template-columns: 0.8fr 1.2fr;
    gap: 30px;
    align-items: stretch;
}

.contact-info {
    background: var(--dark);
    color: white;
    padding: 35px;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 25px;
}

.contact-info h3 {
    font-size: 23px;
}

.contact-info p {
    color: #cbd5e1;
    overflow-wrap: anywhere;
}

.contact-info-item {
    display: flex;
    align-items: center;
    gap: 14px;
}

.contact-info-icon {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    background: #1e3a8a;
    color: var(--cyan);
    border-radius: 10px;
    font-size: 20px;
}

.contact-form {
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 35px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: 0 10px 30px #0000000a;
}

.contact-form h3 {
    font-size: 22px;
    margin-bottom: 22px;
}

.contact-form .form-group {
    margin-bottom: 18px;
}

.contact-form .form-group label {
    display: block;
    margin-bottom: 7px;
    font-weight: 600;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid var(--border);
    border-radius: 9px;
    font: inherit;
    background: #f8fafc;
    color: var(--dark);
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.contact-form input:focus,
.contact-form textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px #2563eb18;
}

.contact-form textarea {
    resize: vertical;
    min-height: 140px;
}

.contact-form .btn {
    width: 100%;
    font: inherit;
    font-weight: 700;
}

.contact-alert {
    padding: 14px 16px;
    border-radius: 9px;
    margin-bottom: 20px;
}

.contact-success {
    background: #dcfce7;
    color: #166534;
}

.contact-error {
    background: #fee2e2;
    color: #991b1b;
}

/* Contact Dark Mode */
body.dark-mode #contact-form {
    background: linear-gradient(135deg, #1e293b, #111827);
    color: #f8fafc;
}

body.dark-mode .contact-form {
    background: #1f2937;
    border-color: #374151;
    color: #f8fafc;
}

body.dark-mode .contact-form input,
body.dark-mode .contact-form textarea {
    background: #111827;
    color: white;
    border-color: #4b5563;
}

body.dark-mode .contact-form input::placeholder,
body.dark-mode .contact-form textarea::placeholder {
    color: #9ca3af;
}

@media (max-width: 768px) {
    #contact-form {
        padding: 60px 0;
    }

    .contact-wrapper {
        grid-template-columns: 1fr;
    }

    .contact-info,
    .contact-form {
        padding: 25px;
    }
}




        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font: inherit;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 30px 0;
        }

        footer a {
            color: var(--cyan);
            margin: 0 8px;
        }

/* Dark Mode */
body.dark-mode {
    background: #111827;
    color: #f8fafc;
}

body.dark-mode .navbar {
    background: rgba(17, 24, 39, .96);
    border-color: #374151;
}

body.dark-mode .nav-links a:not(.nav-button) {
    color: #f8fafc;
}

body.dark-mode .hero {
    background: linear-gradient(135deg, #1e293b, #111827);
}

body.dark-mode .hero p,
body.dark-mode .about-text {
    color: #cbd5e1;
}

body.dark-mode .section:not(.section-dark) {
    background: #111827;
    color: #f8fafc;
}

body.dark-mode .card,
body.dark-mode .skill,
body.dark-mode .contact-form {
    background: #1f2937;
    color: #f8fafc;
    border-color: #374151;
}

body.dark-mode .card p,
body.dark-mode .skill small {
    color: #cbd5e1;
}

body.dark-mode .form-group input,
body.dark-mode .form-group textarea {
    background: #111827;
    color: white;
    border-color: #4b5563;
}

.theme-button {
    border: 1px solid var(--border);
    background: transparent;
    color: var(--dark);
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    font: inherit;
}

body.dark-mode .theme-button {
    color: white;
    border-color: #4b5563;
}


.menu-toggle {
    display: none;
    background: var(--primary);
    color: white;
    border: none;
    padding: 9px 13px;
    border-radius: 7px;
    font-size: 20px;
    cursor: pointer;
}

@media(max-width: 768px) {
    .nav-content {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .menu-toggle {
        display: block;
    }

    .nav-links {
        display: none;
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        padding: 15px 0;
    }

    .nav-links.active {
        display: flex;
    }

    .nav-links a,
    .nav-links button {
        text-align: center;
    }
}



        @media(max-width: 768px) {
            .nav-content {
                flex-direction: column;
                padding: 15px 0;
            }

            .nav-links {
                justify-content: center;
                gap: 12px;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 60px 0;
            }
        }
    </style>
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

                <p class="about-text">
                    {{ $field($profile, 'about') }}
                </p>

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
