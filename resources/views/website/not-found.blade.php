<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ग्रामपंचायत आढळली नाही</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Noto Sans Devanagari', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #f3e5f5 50%, #e3f2fd 100%);
            padding: 20px;
        }

        .wrapper {
            width: 100%;
            max-width: 560px;
        }

        /* Top bar accent */
        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.12);
            overflow: hidden;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card-top-bar {
            height: 6px;
            background: linear-gradient(90deg, #e74c3c, #e67e22);
        }

        .card-body {
            padding: 48px 40px 40px;
            text-align: center;
        }

        /* Icon */
        .icon-wrap {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            box-shadow: 0 4px 16px rgba(231,76,60,0.2);
        }

        .icon-wrap svg {
            width: 44px;
            height: 44px;
        }

        /* Heading */
        h1 {
            font-size: 1.55rem;
            font-weight: 700;
            color: #c0392b;
            margin-bottom: 10px;
        }

        /* GP badge */
        .gp-badge {
            display: inline-block;
            background: #fdf0f0;
            color: #c0392b;
            border: 1.5px solid #f5c6cb;
            border-radius: 30px;
            padding: 4px 18px;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
        }

        .description {
            font-size: 1rem;
            color: #555;
            line-height: 1.8;
            margin-bottom: 0;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px dashed #e0e0e0;
            margin: 28px 0;
        }

        /* Contact box */
        .contact-box {
            background: #f8fffe;
            border: 1.5px solid #d4edda;
            border-radius: 12px;
            padding: 18px 24px;
            margin-bottom: 20px;
        }

        .contact-box p {
            font-size: 0.92rem;
            color: #555;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .contact-box a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #2d6a4f;
            color: #fff;
            text-decoration: none;
            padding: 8px 22px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .contact-box a:hover {
            background: #1b4332;
        }

        /* Hint */
        .hint {
            font-size: 0.82rem;
            color: #aaa;
            line-height: 1.6;
        }

        /* Footer strip */
        .card-footer-strip {
            background: #fafafa;
            border-top: 1px solid #f0f0f0;
            padding: 12px 40px;
            text-align: center;
        }

        .card-footer-strip p {
            font-size: 0.78rem;
            color: #bbb;
            margin: 0;
        }

        @media (max-width: 480px) {
            .card-body { padding: 36px 24px 28px; }
            h1 { font-size: 1.3rem; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:wght@700&family=Fira+Sans:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-fonts.css') }}?v={{ @filemtime(public_path('asset/css/gp-fonts.css')) }}">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-notice.css') }}?v={{ @filemtime(public_path('asset/css/gp-notice.css')) }}">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-colors-green.css') }}?v={{ @filemtime(public_path('asset/css/gp-colors-green.css')) }}">
</head>
<body class="gp-notice-page">
    <div class="wrapper">
        <div class="card">
            <div class="gp-notice-head"><img src="{{ asset('asset/dummy_images/gov.svg') }}" alt="भारताचे राजचिन्ह, सत्यमेव जयते"> <span>महाराष्ट्र शासन<small lang="en">GOVERNMENT OF MAHARASHTRA</small></span></div>
            <div class="card-body">

                <div class="icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>

                <h1>माहिती आढळली नाही</h1>
                <div class="gp-badge">{{ $gpname }}</div>

                <p class="description">
                    <strong>"{{ $gpname }}"</strong> या नावाची ग्रामपंचायत आमच्या प्रणालीमध्ये
                    नोंदणीकृत नाही किंवा सध्या उपलब्ध नाही.
                </p>

                <hr class="divider">

                <div class="contact-box">
                    <p>अधिक माहितीसाठी कृपया आमच्याशी संपर्क साधा</p>
                    <a href="mailto:admin@gmail.com">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        admin@gmail.com
                    </a>
                </div>

                <p class="hint">
                    URL तपासा किंवा योग्य ग्रामपंचायत नाव वापरा.
                </p>

            </div>
            <div class="card-footer-strip">
                <p>Gram Panchayat Digital Portal</p>
            </div>
        </div>
    </div>
</body>
</html>
