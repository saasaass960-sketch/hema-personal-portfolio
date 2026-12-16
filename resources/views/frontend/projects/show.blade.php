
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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #111827;
            line-height: 1.7;
        }

        .container {
            width: min(1100px, 90%);
            margin: auto;
            padding: 50px 0;
        }

        .back {
            display: inline-block;
            margin-bottom: 30px;
            color: #2563eb;
            text-decoration: none;
        }

        h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .description {
            color: #64748b;
            margin: 20px 0;
            white-space: pre-line;
        }

        .main-image {
            width: 100%;
            max-height: 550px;
            object-fit: cover;
            border-radius: 15px;
            margin: 25px 0;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }

        .gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
        }

        .technologies {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 15px 0 30px;
        }

        .technology {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 14px;
            border-radius: 20px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            text-decoration: none;
        }

        .btn.secondary {
            background: #111827;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ url('/') }}#projects" class="back">
        ← {{ app()->getLocale() === 'ar' ? 'العودة للمشاريع' : 'Back to Projects' }}
    </a>

    <h1>
        {{ app()->getLocale() === 'ar' ? $project->title_ar : $project->title_en }}
    </h1>

    <p class="description">
        {{ app()->getLocale() === 'ar'
            ? $project->short_description_ar
            : $project->short_description_en }}
    </p>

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

    <p class="description">
        {{ app()->getLocale() === 'ar'
            ? ($project->description_ar ?: $project->short_description_ar)
            : ($project->description_en ?: $project->short_description_en) }}
    </p>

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
