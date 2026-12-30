<!doctype html>
<html lang="mr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="{{ (!empty($navbar->logo) && file_exists(storage_path('app/public/' . $navbar->logo))) ? asset('storage/' . $navbar->logo) : asset('asset/default.jpg') }}">

    <title>{{ $navbar->name ?? 'Website Name' }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS & JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #006699;
            --primary-dark: #004d73;
            --accent: #f0ad4e;
            --bg: #f0f4f8;
            --card: #fff;
            --text: #1a1a2e;
            --muted: #6c757d;
            --border: #e2e8f0;
            --radius: .75rem;
            --shadow: 0 4px 20px rgba(0,0,0,0.08);
            --container-max: 1140px;
            /* ── Font scale ── */
            --fs-xs:   0.75rem;
            --fs-sm:   0.85rem;
            --fs-base: 0.9375rem;
            --fs-md:   1rem;
            --fs-lg:   1.125rem;
            --fs-xl:   1.3rem;
            --fs-2xl:  1.55rem;
            --lh-body: 1.85;
            --lh-head: 1.35;
        }

        html { font-size: 16px; scroll-behavior: smooth; scroll-padding-top: 60px; }

        body {
            background: var(--bg);
            color: var(--text);
            margin: 0;
            font-family: "Noto Sans Devanagari", "Poppins", sans-serif;
            font-size: var(--fs-base);
            line-height: var(--lh-body);
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transition: background 0.3s, color 0.3s;
        }

        .card-section, .form-control, .form-select, .accordion-item, .place-card {
            transition: background 0.3s, color 0.3s, border-color 0.3s;
        }

        /* Headings — use Poppins for Latin, Noto for Devanagari */
        h1, h2, h3, h4, h5, h6 {
            font-family: "Noto Sans Devanagari", "Poppins", sans-serif;
            line-height: var(--lh-head);
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.5em;
        }

        h1 { font-size: var(--fs-2xl); }
        h2 { font-size: 1.4rem;        }
        h3 { font-size: var(--fs-xl);  }
        h4 { font-size: var(--fs-lg);  }
        h5 { font-size: var(--fs-md);  font-weight: 600; }
        h6 { font-size: var(--fs-base); font-weight: 600; }

        p  { font-size: var(--fs-base); line-height: var(--lh-body); margin-bottom: 0.75em; }
        li { font-size: var(--fs-base); line-height: var(--lh-body); }
        small, .text-sm { font-size: var(--fs-sm); }
        .text-xs        { font-size: var(--fs-xs); }

        strong, b { font-weight: 600; }

        a { text-decoration: none; color: inherit; }

        /* ── Utility Bar ── */
        .utility-bar {
            background: linear-gradient(90deg, var(--primary-dark), var(--primary));
            padding: 5px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .utility-bar span,
        .utility-bar button,
        .utility-bar .theme-toggle {
            color: rgba(255,255,255,0.9) !important;
            font-size: 0.8rem;
        }

        .utility-bar .btn-outline-secondary {
            border-color: rgba(255,255,255,0.4);
            color: #fff !important;
            padding: 1px 8px;
            font-size: 0.78rem;
        }

        .utility-bar .btn-outline-secondary:hover {
            background: rgba(255,255,255,0.15);
        }

        /* ── Header ── */
        header {
            background: var(--card);
            border-bottom: 3px solid var(--primary);
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 12px 20px;
            margin: 0 !important;
            transition: background 0.3s;
        }

        .newheader {
            max-width: var(--container-max);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .header-icon {
            width: 48px;
            height: 76px;
            object-fit: contain;
        }

        .header-icon-gp {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border: 3px solid var(--primary);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .site-title {
            font-size: var(--fs-xl);
            font-weight: 700;
            color: var(--primary);
            line-height: 1.3;
        }

        .site-subtitle {
            font-size: var(--fs-sm);
            color: var(--muted);
            font-weight: 400;
            margin-top: 2px;
        }

        /* ── Navbar ── */
        .navbar {
            background: linear-gradient(90deg, var(--primary-dark), var(--primary)) !important;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            font-size: var(--fs-sm);
            letter-spacing: 0.01em;
            padding: 14px 12px !important;
            position: relative;
            transition: color 0.2s;
        }

        .navbar .nav-link::after {
            content: ‘’;
            position: absolute;
            bottom: 0; left: 50%; right: 50%;
            height: 3px;
            background: var(--accent);
            transition: left 0.25s, right 0.25s;
            border-radius: 2px 2px 0 0;
        }

        .navbar .nav-link:hover { color: #fff !important; }
        .navbar .nav-link:hover::after { left: 8px; right: 8px; }
        .all-pages-menu { border: 0; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,.15); padding: 6px; min-width: 240px; }
        .all-pages-menu .dropdown-item { display: flex; align-items: center; gap: 10px; border-radius: 6px; padding: 8px 12px; font-size: .9rem; }
        .all-pages-menu .dropdown-item i { width: 18px; text-align: center; color: var(--primary); }
        .all-pages-menu .dropdown-item:hover, .all-pages-menu .dropdown-item:focus { background: color-mix(in srgb, var(--primary) 10%, #fff); color: var(--primary); }
        .view-all-btn { white-space: nowrap; }

        /* ── Page container ── */
        .page-container {
            max-width: var(--container-max);
            margin: 24px auto;
            padding: 0 16px;
        }

        /* ── Carousel ── */
        .carousel {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .carousel-inner img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }

        .carousel-caption-custom {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.55));
            padding: 24px 20px 16px;
            color: #fff;
        }

        @media (max-width: 768px) {
            .carousel-inner img { height: 220px; }
        }

        /* ── Marquee ── */
        .marquee-wrap {
            background: linear-gradient(90deg, var(--primary-dark), var(--primary));
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            color: #fff;
        }

        .marquee-wrap .fa-bullhorn { color: var(--accent); font-size: 0.85rem; }
        .marquee-wrap .btn-primary {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.3);
            padding: 1px 8px;
            font-size: 0.75rem;
        }

        .marquee {
            display: inline-block;
            white-space: nowrap;
            padding: 3px 0;
            animation: marquee 20s linear infinite;
        }

        .marquee-text {
            color: #fff;
            font-size: var(--fs-sm);
            font-weight: 500;
            text-decoration: none;
            border: none;
        }

        @keyframes marquee {
            0%   { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        /* ── Card Sections ── */
        .card-section {
            background: var(--card);
            border-radius: var(--radius);
            padding: 24px 20px;
            margin-bottom: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .card-section::before {
            content: ‘’;
            position: absolute;
            top: 0; left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            border-radius: var(--radius) 0 0 var(--radius);
        }

        /* ── Section Titles ── */
        .section-title {
            font-size: var(--fs-xl);
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.4;
        }

        .section-title::before {
            content: ‘’;
            display: inline-block;
            width: 5px;
            height: 24px;
            background: var(--accent);
            border-radius: 3px;
            flex-shrink: 0;
        }

        /* ── Tables ── */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: calc(var(--radius) - 4px);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
            font-size: var(--fs-base);
        }

        .data-table th, .data-table td {
            padding: 0.6rem 1rem;
            text-align: left;
            border: 1px solid var(--border);
            line-height: 1.6;
        }

        .data-table th {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            font-size: var(--fs-sm);
            letter-spacing: 0.02em;
        }

        .data-table tr:nth-child(even) { background: #f8fafc; }

        /* Bootstrap tables inside card-sections */
        .card-section .table th {
            font-size: var(--fs-sm);
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .card-section .table td {
            font-size: var(--fs-base);
            line-height: 1.65;
        }

        /* ── DataTables ── */
        .dataTables_wrapper { font-size: var(--fs-base); }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 6px 12px;
            width: 240px;
            font-size: var(--fs-sm);
            font-family: inherit;
        }

        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_info {
            font-size: var(--fs-sm);
            font-weight: 500;
            color: var(--muted);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: .5rem;
            padding: 5px 10px;
            margin: 0 2px;
            background: transparent;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
            font-size: var(--fs-sm);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--primary) !important;
            color: #fff !important;
            border-color: var(--primary) !important;
        }

        table.dataTable thead th {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            font-size: var(--fs-sm);
            letter-spacing: 0.02em;
        }

        table.dataTable tbody td {
            font-size: var(--fs-base);
            line-height: 1.7;
        }

        /* ── Accordion ── */
        .accordion-button {
            background-color: transparent;
            color: var(--text);
            padding: 0.6rem 1rem;
            font-weight: 500;
        }

        .accordion-button:focus { box-shadow: none; }

        .accordion-button:not(.collapsed) {
            background: var(--primary);
            color: #fff;
            box-shadow: none;
        }

        .accordion-button:not(.collapsed)::after { filter: invert(1); }

        /* ── Places ── */
        .places img {
            border-radius: var(--radius);
            transition: transform .3s ease, box-shadow .3s ease;
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .places img:hover {
            transform: scale(1.04);
            box-shadow: 0 10px 28px rgba(0,0,0,0.14);
        }

        .place-card {
            border: 1px solid var(--border);
            padding: 20px;
            border-radius: var(--radius);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 16px;
            background: var(--card);
        }

        .place-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.10);
        }

        .place-card p { text-align: justify; }

        /* ── Gallery ── */
        .photo-wrapper { overflow: hidden; border-radius: var(--radius); }
        .galarysetting {
            height: 160px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s;
            display: block;
        }
        .galarysetting:hover { transform: scale(1.04); }

        /* Photo card — image on top, name below at fixed height */
        .gallery-photo-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: transform .25s, box-shadow .25s;
        }
        .gallery-photo-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.13);
        }
        .gallery-photo-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            display: block;
            transition: transform .3s;
        }
        .gallery-photo-card:hover img { transform: scale(1.04); }
        .gallery-photo-name {
            padding: 6px 10px;
            font-size: var(--fs-xs);
            font-weight: 500;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
            cursor: default;
        }

        /* Video card — thumbnail on top, play overlay, name below */
        .gallery-video-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform .25s, box-shadow .25s;
            position: relative;
        }
        .gallery-video-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.13);
        }
        .gallery-video-card video {
            width: 100%;
            height: 190px;
            display: block;
            object-fit: cover;
            background: #000;
            pointer-events: none;
        }
        .play-overlay-index {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.28);
            transition: background .2s;
            pointer-events: none;
        }
        .gallery-video-card:hover .play-overlay-index { background: rgba(0,0,0,0.45); }
        .play-btn-index {
            width: 48px; height: 48px;
            background: rgba(255,255,255,0.92);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--primary);
            box-shadow: 0 4px 14px rgba(0,0,0,0.3);
            transition: transform .2s;
        }
        .gallery-video-card:hover .play-btn-index { transform: scale(1.1); }

        /* ── GP Gallery Modals (photo + video) ── */
        .gp-modal-dialog {
            width: 92vw;
            max-width: 860px;
        }
        .gp-modal-content {
            border-radius: 12px;
            overflow: hidden;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
        }
        .gp-modal-header {
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            background: var(--card);
            min-height: 48px;
        }
        .gp-modal-title {
            font-size: var(--fs-sm);
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: calc(100% - 40px);
        }
        /* Fixed-height body — image/video fills it */
        .gp-modal-body {
            height: 60vh;
            min-height: 260px;
            max-height: 520px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000;
            padding: 0;
        }
        .gp-modal-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .gp-video-player {
            width: 100%;
            height: 100%;
            display: block;
            background: #000;
            object-fit: contain;
        }
        .gp-modal-footer {
            padding: 8px 16px;
            border-top: 1px solid var(--border);
            background: var(--card);
            min-height: 40px;
            display: flex;
            align-items: center;
        }
        .gp-modal-footer small {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        /* Dark mode modal */
        body.dark .gp-modal-content  { background: var(--card); }
        body.dark .gp-modal-header,
        body.dark .gp-modal-footer   { background: var(--card); border-color: var(--border); }
        body.dark .gp-modal-title    { color: var(--text); }

        @media (max-width: 575px) {
            .gp-modal-dialog { width: 98vw; margin: 8px auto; }
            .gp-modal-body   { height: 52vw; min-height: 200px; max-height: 340px; }
        }

        /* ── Famous Place hero card (1–2 records) ── */
        .place-hero {
            display: flex !important;
            flex-direction: row !important;
            align-items: stretch;
            height: 260px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
        }
        .place-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.13);
        }
        .place-hero__img {
            flex: 0 0 320px !important;
            width: 320px !important;
            height: 260px;
            overflow: hidden;
            position: relative;
        }
        .place-hero__img img {
            width: 320px;
            height: 260px;
            object-fit: cover;
            display: block;
            transition: transform .4s ease;
        }
        .place-hero:hover .place-hero__img img { transform: scale(1.06); }

        .place-hero__body {
            flex: 1 1 0 !important;
            min-width: 0;
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 12px;
            overflow: hidden;
        }
        .place-hero__badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: var(--fs-xs);
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--primary);
            background: color-mix(in srgb, var(--primary) 10%, transparent);
            border: 1px solid color-mix(in srgb, var(--primary) 25%, transparent);
            padding: 4px 12px;
            border-radius: 20px;
            width: fit-content;
        }
        .place-hero__name {
            font-size: var(--fs-xl);
            font-weight: 700;
            color: var(--text);
            margin: 0;
            line-height: 1.3;
        }
        .place-hero__desc {
            font-size: var(--fs-sm);
            color: var(--muted);
            line-height: 1.8;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* dark mode */
        body.dark .place-hero { background: var(--card); border-color: var(--border); }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .place-hero { height: 220px; }
            .place-hero__img { flex: 0 0 220px !important; width: 220px !important; height: 220px; }
            .place-hero__img img { width: 220px; height: 220px; }
            .place-hero__body { padding: 16px 18px; }
            .place-hero__name { font-size: var(--fs-lg); }
        }
        @media (max-width: 575px) {
            .place-hero { flex-direction: column !important; height: auto; }
            .place-hero__img { flex: none !important; width: 100% !important; height: 200px; }
            .place-hero__img img { width: 100%; height: 200px; }
            .place-hero__body { padding: 16px; }
            .place-hero__desc { -webkit-line-clamp: 5; }
        }

        /* ── Back to top ── */
        #backToTop {
            display: none;
            position: fixed;
            bottom: 24px; right: 24px;
            z-index: 9999;
            background: var(--primary);
            color: #fff;
            border: none;
            width: 44px; height: 44px;
            border-radius: 50%;
            box-shadow: 0 6px 20px rgba(0,0,0,0.22);
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.25s, transform 0.25s;
        }

        #backToTop:hover {
            transform: translateY(-3px);
            filter: brightness(1.1);
        }

        /* ── Dark mode ── */
        body.dark {
            --bg: #0d1117;
            --card: #161b22;
            --text: #e2e8f0;
            --muted: #8b949e;
            --border: #30363d;
        }

        /* header */
        body.dark header {
            background: var(--card);
            border-bottom-color: var(--border);
            box-shadow: 0 2px 12px rgba(0,0,0,0.4);
        }
        body.dark .site-title  { color: var(--primary); }
        body.dark .site-subtitle { color: var(--muted); }

        /* form controls */
        body.dark .form-control,
        body.dark .form-select {
            background-color: #21262d;
            border-color: var(--border);
            color: var(--text);
        }
        body.dark .form-control:focus,
        body.dark .form-select:focus {
            background-color: #21262d;
            color: var(--text);
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(0,102,153,.3);
        }
        body.dark .form-control::placeholder,
        body.dark .form-select::placeholder { color: var(--muted); }

        /* Bootstrap tables */
        body.dark .table {
            color: var(--text);
            border-color: var(--border);
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(255,255,255,0.03);
            --bs-table-hover-bg: rgba(255,255,255,0.06);
        }
        body.dark .table td,
        body.dark .table th   { border-color: var(--border); }
        body.dark .tax-thead th { background-color: var(--primary-dark) !important; }

        /* DataTables */
        body.dark table.dataTable thead th      { background: var(--primary-dark); }
        body.dark .dataTables_wrapper           { color: var(--text); }
        body.dark .dataTables_wrapper .dataTables_filter input { background: #21262d; color: var(--text); border-color: var(--border); }
        body.dark .dataTables_wrapper .dataTables_paginate .paginate_button { border-color: var(--border) !important; color: var(--text) !important; background: transparent; }

        /* accordion */
        body.dark .accordion-item             { background: var(--card); border-color: var(--border); }
        body.dark .accordion-button           { background: var(--card); color: var(--text); }
        body.dark .accordion-button:not(.collapsed) { background: var(--primary); color: #fff; }
        body.dark .accordion-button::after    { filter: invert(1); }

        /* place cards */
        body.dark .place-card { background: var(--card); border-color: var(--border); }

        /* alerts */
        body.dark .alert-success { background: #0d2818; color: #a7f3d0; border-color: #134e35; }
        body.dark .alert-danger  { background: #2a0d0d; color: #fca5a5; border-color: #4e1313; }

        /* ── Footer ── */
        footer {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: #fff;
            padding: 2.5rem 1rem 1.5rem;
            border-top: 4px solid var(--accent);
            margin-top: 32px;
        }

        footer h5 {
            font-weight: 700;
            border-bottom: 2px solid rgba(255,255,255,0.2);
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        footer a { color: rgba(255,255,255,0.8); transition: color 0.2s; }
        footer a:hover { color: #fff; }
        footer p { font-size: 0.88rem; line-height: 1.8; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            html { font-size: 15px; }
            .site-title        { font-size: var(--fs-lg); }
            .section-title     { font-size: var(--fs-lg); }
            .header-icon       { width: 36px; height: 56px; }
            .header-icon-gp    { width: 70px; height: 70px; }
            .utility-bar-left  { display: none !important; }
            footer .col-md-4   { margin-bottom: 1rem; }
        }

        @media (max-width: 576px) {
            html { font-size: 14px; }
            .newheader         { flex-direction: column; align-items: center; text-align: center; }
            .page-container    { padding: 0 10px; margin: 12px auto; }
            .card-section      { padding: 14px 12px; }
            .section-title     { font-size: var(--fs-md); }
            .dataTables_wrapper .dataTables_filter input { width: 100%; margin-top: 6px; }
            .places img        { height: 140px; }
            .galarysetting     { height: 130px; }
            /* tax tables: allow horizontal scroll with visible indicator */
            .table-responsive  { -webkit-overflow-scrolling: touch; }
        }

        /* ── Tax tables — tight cells on small screens ── */
        @media (max-width: 768px) {
            .card-section .table th,
            .card-section .table td { font-size: 0.78rem; padding: 0.4rem 0.5rem; }
        }

        /* ── Tax table thead (admin primary color) ── */
        .tax-thead th {
            background-color: var(--primary) !important;
            color: #fff !important;
            font-size: var(--fs-sm);
            font-weight: 600;
            letter-spacing: 0.02em;
            border-color: var(--primary-dark) !important;
        }

        /* ── Tax action buttons ── */
        .tax-action-btn {
            display: block;
            padding: 12px 16px;
            text-align: center;
            font-weight: 600;
            font-size: var(--fs-sm);
            border: 2px solid var(--primary);
            border-radius: 8px;
            color: var(--primary);
            background: color-mix(in srgb, var(--primary) 8%, transparent);
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            line-height: 1.5;
        }
        .tax-action-btn:hover {
            background: var(--primary);
            color: #fff;
        }
        .tax-action-btn-disabled {
            display: block;
            padding: 12px 16px;
            text-align: center;
            font-weight: 600;
            font-size: var(--fs-sm);
            border: 2px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            background: var(--bg);
            text-decoration: none;
            cursor: default;
            line-height: 1.5;
        }

        /* dark mode for tax buttons */
        body.dark .tax-action-btn {
            background: color-mix(in srgb, var(--primary) 15%, transparent);
        }
        body.dark .tax-action-btn-disabled {
            background: var(--card);
        }

        .one_rem { font-size: var(--fs-md); }
        .color-picker { display: none; position: fixed; top: 50px; right: 20px; z-index: 9999; }
    </style>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:wght@700&family=Fira+Sans:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-fonts.css') }}?v={{ @filemtime(public_path('asset/css/gp-fonts.css')) }}">
    <!-- Theme: look only, loaded last -->
    <link rel="stylesheet" href="https://unpkg.com/lucide-static@0.460.0/font/lucide.css">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-theme.css') }}?v={{ @filemtime(public_path('asset/css/gp-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-colors-green.css') }}?v={{ @filemtime(public_path('asset/css/gp-colors-green.css')) }}">
</head>

<body class="gp-theme">
{{-- Utility bar --}}
<div class="utility-bar">
    <div class="gp-bar">
        <div class="gp-bar-links">
            <a href="#gp-main"><span data-mr="मुख्य मजकुराकडे जा" data-en="Skip to main content">मुख्य मजकुराकडे जा</span></a>
            <a href="#navmenu"><span data-mr="मेनूकडे जा" data-en="Skip to menu">मेनूकडे जा</span></a>
        </div>
        <div class="gp-fontset" role="group" aria-label="अक्षरांचा आकार">
            <button id="increaseFont" class="btn btn-sm btn-outline-secondary">A+</button>
            <button id="resetFont" class="btn btn-sm btn-outline-secondary">A</button>
            <button id="decreaseFont" class="btn btn-sm btn-outline-secondary">A-</button>
        </div>
        <button id="lang-toggle" class="btn btn-sm">English</button>
        <span class="theme-toggle" role="button" title="Dark / Light" onclick="toggleDark()">🌙</span>
    </div>
</div>

{{-- Header --}}
<header class="gp-header">
    <div class="gp-header-in">
        <a class="gp-brand" href="{{ isset($gpname) ? url($gpname) : '#' }}">
            <img class="gp-emblem" src="{{ asset('asset/dummy_images/gov.svg') }}" alt="भारताचे राजचिन्ह, सत्यमेव जयते">
            <span class="gp-brand-text">
                <span class="gp-brand-gov"><span>महाराष्ट्र शासन</span> · <span lang="en">GOVERNMENT OF MAHARASHTRA</span></span>
                <span class="gp-brand-name">{{ $navbar->name ?? 'ग्रामपंचायत' }}</span>
                @if (!empty($navbar->address))<span class="gp-brand-sub">{{ $navbar->address }}</span>@else<span class="gp-brand-sub" data-mr="ग्रामपंचायत, महाराष्ट्र शासन" data-en="Gram Panchayat, Govt. of Maharashtra">ग्रामपंचायत, महाराष्ट्र शासन</span>@endif
            </span>
        </a>
        <div class="gp-quick">
            <a href="#dakhala"><i class="gp-i icon-file-text" aria-hidden="true"></i> <span data-mr="दाखला अर्ज" data-en="Certificate">दाखला अर्ज</span></a>
            <a href="#contact"><i class="gp-i icon-message-circle" aria-hidden="true"></i> <span data-mr="तक्रार / संपर्क" data-en="Complaint / Contact">तक्रार / संपर्क</span></a>
            <a href="#ghar-patti-tax"><i class="gp-i icon-indian-rupee" aria-hidden="true"></i> <span data-mr="कर माहिती" data-en="Tax Info">कर माहिती</span></a>
        </div>
        @if(!empty($navbar->logo) && file_exists(storage_path('app/public/' . $navbar->logo))) <img src="{{ asset('storage/' . $navbar->logo) }}" alt="{{ $navbar->name ?? 'GP Logo' }}" class="gp-logo" />  @else  <img src="{{ asset('asset/dummy_images/person.jpg') }}" alt="ग्रामपंचायत" class="gp-logo" /> @endif
    </div>
</header>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark gp-nav">
        <div class="container-fluid justify-content-center" style="max-width:var(--container-max);">
           
            <span class="gp-menu-label" data-mr="मेनू" data-en="Menu">मेनू</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu"
                aria-controls="navmenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#welcome"><i class="gp-i icon-house" aria-hidden="true"></i> <span data-mr="स्वागत" data-en="Welcome">स्वागत</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#news"><i class="gp-i icon-megaphone" aria-hidden="true"></i> <span data-mr="मुख्यमंत्री समृद्ध पंचायतराज अभियान" data-en="CM Samrudh Panchayatraj">मुख्यमंत्री समृद्ध पंचायतराज अभियान</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#dakhala"><i class="gp-i icon-file-text" aria-hidden="true"></i> <span data-mr="दाखला" data-en="Certificate">दाखला</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#mahiti"><i class="gp-i icon-info" aria-hidden="true"></i> <span data-mr="माहिती" data-en="Information">माहिती</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#schemes"><i class="gp-i icon-landmark" aria-hidden="true"></i> <span data-mr="शासकीय योजना" data-en="Govt. Schemes">शासकीय योजना</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#places"><i class="gp-i icon-map-pin" aria-hidden="true"></i> <span data-mr="प्रसिद्ध स्थळे" data-en="Famous Places">प्रसिद्ध स्थळे</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact"><i class="gp-i icon-phone" aria-hidden="true"></i> <span data-mr="संपर्क" data-en="Contact">संपर्क</span></a></li>
                    @isset($gpname)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="gp-i icon-layout-grid" aria-hidden="true"></i> <span data-mr="सर्व माहिती" data-en="All Pages">सर्व माहिती</span></a>
                        <ul class="dropdown-menu dropdown-menu-end all-pages-menu site-dropdown">
                            <li><a class="dropdown-item" href="{{ url($gpname . '/list/officers') }}"><i class="fa fa-user-tie"></i><span data-mr="अधिकारी व कर्मचारी" data-en="Officers &amp; Staff">अधिकारी व कर्मचारी</span></a></li>
                            @if (Str::contains(url()->current(), 'aapligrampanchayat.com'))
                            <li><a class="dropdown-item" href="{{ url($gpname . '/list/members') }}"><i class="fa fa-users"></i><span data-mr="समिती सदस्य" data-en="Committee Members">समिती सदस्य</span></a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ url($gpname . '/list/abhiyan') }}"><i class="fa fa-bullhorn"></i><span data-mr="अभियान बातम्या" data-en="Mission News">अभियान बातम्या</span></a></li>
                            <li><a class="dropdown-item" href="{{ url($gpname . '/list/mahiti') }}"><i class="fa fa-file-pdf"></i><span data-mr="विभागांची माहिती (PDF)" data-en="Department Info (PDF)">विभागांची माहिती (PDF)</span></a></li>
                            <li><a class="dropdown-item" href="{{ url($gpname . '/list/schemes') }}"><i class="fa fa-landmark"></i><span data-mr="शासकीय योजना" data-en="Govt. Schemes">शासकीय योजना</span></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ url($gpname . '/gallery/photos') }}"><i class="fa fa-images"></i><span data-mr="छायाचित्र प्रदर्शनी" data-en="Photo Gallery">छायाचित्र प्रदर्शनी</span></a></li>
                            <li><a class="dropdown-item" href="{{ url($gpname . '/gallery/videos') }}"><i class="fa fa-film"></i><span data-mr="चलतचित्र प्रदर्शनी" data-en="Video Gallery">चलतचित्र प्रदर्शनी</span></a></li>
                        </ul>
                    </li>
                    @endisset
                </ul>
            </div>
        </div>
    </nav>

    <div id="gp-main" tabindex="-1"></div>
    @yield('content')
    @include('website.layout.footer')
