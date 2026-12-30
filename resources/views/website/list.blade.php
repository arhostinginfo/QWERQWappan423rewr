<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — {{ $navbar->name ?? 'ग्रामपंचायत' }}</title>
    <link rel="icon" type="image/png" href="{{ (!empty($navbar->logo) && file_exists(storage_path('app/public/' . $navbar->logo))) ? asset('storage/' . $navbar->logo) : asset('asset/default.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@300;400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:      {{ $navbar->color ?? '#006699' }};
            --primary-dark: color-mix(in srgb, var(--primary) 75%, #000);
            --primary-soft: color-mix(in srgb, var(--primary) 10%, #fff);
            --bg:     #f0f4f8;
            --card:   #fff;
            --text:   #1a1a2e;
            --muted:  #6c757d;
            --border: #e2e8f0;
            --radius: .75rem;
            --shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { background: var(--bg); color: var(--text); font-family: "Noto Sans Devanagari", "Poppins", sans-serif; font-size: .9375rem; margin: 0; min-height: 100vh; display: flex; flex-direction: column; }

        .list-topbar {
            background: linear-gradient(90deg, var(--primary-dark), var(--primary)); color: #fff;
            padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;
            position: sticky; top: 0; z-index: 200; box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .list-topbar .gp-name { font-size: 1rem; font-weight: 700; }
        .list-topbar .sub     { font-size: .82rem; opacity: .85; }
        .btn-home {
            background: rgba(255,255,255,0.2); color: #fff; border: 1px solid rgba(255,255,255,0.35);
            border-radius: 6px; padding: 4px 14px; font-size: .82rem; font-weight: 600; text-decoration: none; white-space: nowrap;
        }
        .btn-home:hover { background: rgba(255,255,255,0.35); color: #fff; }

        .list-container { max-width: 1200px; margin: 16px auto 0; padding: 0 16px 48px; width: 100%; flex: 1; }
        .list-heading {
            font-size: 1.3rem; font-weight: 700; color: var(--primary); border-left: 4px solid var(--primary);
            padding-left: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .list-heading .count-badge { font-size: .75rem; font-weight: 500; color: var(--muted); background: #e9ecef; padding: 2px 10px; border-radius: 20px; }

        /* people (officers / members) */
        .person-card {
            display: flex; gap: 14px; align-items: center; height: 100%; padding: 14px;
            background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow);
        }
        .person-card img { width: 72px; height: 72px; flex: 0 0 72px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-soft); background: #eef2f6; }
        .person-info { min-width: 0; }
        .person-name { font-weight: 600; line-height: 1.3; }
        .person-role { color: var(--primary); font-size: .82rem; font-weight: 500; margin-bottom: 4px; }
        .person-contact { display: block; color: var(--muted); font-size: .8rem; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .person-contact:hover { color: var(--primary); }
        .person-contact i { width: 16px; color: var(--primary); }

        /* rows (schemes / mahiti / abhiyan) */
        .row-card {
            display: flex; align-items: center; gap: 14px; padding: 12px 16px;
            background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow);
        }
        .row-icon { width: 40px; height: 40px; flex: 0 0 40px; border-radius: 10px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .row-date { flex: 0 0 62px; text-align: center; border-radius: 10px; background: var(--primary-soft); color: var(--primary); padding: 6px 4px; line-height: 1.1; }
        .row-date .d { display: block; font-size: 1.25rem; font-weight: 700; }
        .row-date .m { display: block; font-size: .72rem; }
        .row-text { flex: 1; min-width: 0; font-weight: 500; line-height: 1.45; }
        .row-btn {
            flex: 0 0 auto; display: inline-block; padding: 6px 14px; border-radius: 8px; background: var(--primary); color: #fff;
            font-size: .8rem; font-weight: 600; text-decoration: none; white-space: nowrap;
        }
        .row-btn:hover { background: var(--primary-dark); color: #fff; }
        a.row-btn:has(.row-thumb) { padding: 0; background: none; }
        .row-thumb { width: 96px; height: 72px; object-fit: cover; border-radius: 8px; display: block; }

        .empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
        .empty-state i { font-size: 3rem; opacity: .3; display: block; margin-bottom: 12px; }

        .list-footer { background: linear-gradient(135deg, var(--primary-dark), var(--primary)); color: rgba(255,255,255,0.8); text-align: center; padding: 14px; font-size: .8rem; }

        @media (max-width: 576px) {
            .list-heading { font-size: 1.05rem; }
            .row-card { flex-wrap: wrap; }
            .row-text { flex-basis: calc(100% - 60px); }
            .row-btn { margin-left: 54px; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:wght@700&family=Fira+Sans:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/lucide-static@0.460.0/font/lucide.css">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-fonts.css') }}?v={{ @filemtime(public_path('asset/css/gp-fonts.css')) }}">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-theme.css') }}?v={{ @filemtime(public_path('asset/css/gp-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-colors-green.css') }}?v={{ @filemtime(public_path('asset/css/gp-colors-green.css')) }}">
</head>
<body class="gp-theme gp-inner">

<header class="gp-header">
    <div class="gp-header-in">
        <a class="gp-brand" href="{{ url($gpname) }}">
            <img class="gp-emblem" src="{{ asset('asset/dummy_images/gov.svg') }}" alt="भारताचे राजचिन्ह, सत्यमेव जयते">
            <span class="gp-brand-text">
                <span class="gp-brand-gov">महाराष्ट्र शासन · <span lang="en">GOVERNMENT OF MAHARASHTRA</span></span>
                <span class="gp-brand-name">{{ $navbar->name ?? 'ग्रामपंचायत' }}</span>
                <span class="gp-brand-sub">{{ $navbar->address ?? '' }}</span>
            </span>
        </a>
        <a class="btn-home gp-btn gp-btn-navy" href="{{ url($gpname) }}"><i class="gp-i icon-arrow-left" aria-hidden="true"></i> <span>मुख्य पान</span></a>
    </div>
</header>
<div class="gp-banner">
    <div class="page-container">
        <p><a href="{{ url($gpname) }}"><i class="gp-i icon-house" aria-hidden="true"></i> मुखपृष्ठ</a> › {{ $title_en }}</p>
        <h1>{{ $title }} <span class="count-badge">{{ $items->total() }} नोंदी</span></h1>
    </div>
</div>

@include('website.partials.section-tabs', ['current' => $section])

<main class="list-container">
    @if($items->total() === 0)
        <div class="empty-state">
            <i class="fa fa-folder-open"></i>
            <p>सध्या कोणतीही माहिती उपलब्ध नाही.</p>
        </div>
    @else
        <div class="row g-3" id="itemsGrid">
            @include('website.partials.list-items')
        </div>
        @include('website.partials.infinite-scroll')
    @endif
</main>

<footer class="list-footer">
    © {{ $navbar->name ?? 'ग्रामपंचायत' }} &nbsp;•&nbsp; {{ date('Y') }} &nbsp;•&nbsp; महाराष्ट्र शासन
</footer>

</body>
</html>
