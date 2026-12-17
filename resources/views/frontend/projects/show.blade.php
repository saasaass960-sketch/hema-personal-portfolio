
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ app()->getLocale() === 'ar' ? $project->title_ar : $project->title_en }}
        | Portfolio
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>

<body>

<script>
    if (localStorage.getItem('portfolio-theme') === 'dark') document.body.classList.add('dark-mode');
</script>

<div class="container project-page">

    <a href="{{ url('/') }}#projects" class="back">
        ← {{ app()->getLocale() === 'ar' ? 'العودة للمشاريع' : 'Back to Projects' }}
    </a>

    <h1>
        {{ app()->getLocale() === 'ar' ? $project->title_ar : $project->title_en }}
    </h1>

    <p class="description">{{ app()->getLocale() === 'ar'
            ? $project->short_description_ar
            : $project->short_description_en }}</p>

    @if($project->featured_image)
        <img
            class="main-image"
            src="{{ asset('storage/' . $project->featured_image) }}"
            alt="{{ $project->title_en }}"
        >
    @endif

    <h2>
        {{ app()->getLocale() === 'ar' ? 'عن المشروع' : 'About the Project' }}
    </h2>

    <p class="description">{{ app()->getLocale() === 'ar'
            ? ($project->description_ar ?: $project->short_description_ar)
            : ($project->description_en ?: $project->short_description_en) }}</p>

    <h2>
        {{ app()->getLocale() === 'ar' ? 'التقنيات المستخدمة' : 'Technologies Used' }}
    </h2>

    <div class="technologies">
        @foreach($project->technologies as $technology)
            <span class="technology">
                {{ app()->getLocale() === 'ar'
                    ? ($technology->name_ar ?: $technology->name_en)
                    : $technology->name_en }}
            </span>
        @endforeach
    </div>

    @if($project->images->count())
        <h2>
            {{ app()->getLocale() === 'ar' ? 'صور المشروع' : 'Project Gallery' }}
        </h2>

        <div class="gallery">
            @foreach($project->images as $image)
                <img
                    src="{{ asset('storage/' . $image->image_path) }}"
                    alt="{{ app()->getLocale() === 'ar'
                        ? $image->alt_text_ar
                        : $image->alt_text_en }}"
                >
            @endforeach
        </div>
    @endif

    <div class="buttons">
        @if($project->live_demo_url)
            <a href="{{ $project->live_demo_url }}"
               target="_blank" rel="noopener noreferrer" class="btn">
                {{ app()->getLocale() === 'ar' ? 'عرض المشروع' : 'Live Demo' }}
            </a>
        @endif

        @if($project->github_url)
            <a href="{{ $project->github_url }}"
               target="_blank" rel="noopener noreferrer" class="btn secondary">
                GitHub
            </a>
        @endif
    </div>

</div>

</body>
</html>
