<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cv->full_name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            font-size: 9pt;
            color: #1c1c1e;
            background: #f5f4f0;
        }

        /* ── Wrapper ── */
        .wrapper {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            display: flex;
            box-shadow: 0 8px 48px rgba(0,0,0,0.12);
        }

        /* ════════════════════════════
           SIDEBAR
        ════════════════════════════ */
        .sidebar {
            width: 72mm;
            min-height: 297mm;
            background: {{ $cv->color_accent }};
            padding: 0;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi geometris sidebar */
        .sidebar::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
        }
        .sidebar::after {
            content: '';
            position: absolute;
            bottom: 60px;
            left: -30px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }

        .sidebar-inner {
            position: relative;
            z-index: 1;
            padding: 32px 20px 28px;
        }

        /* Foto */
        .photo-area {
            text-align: center;
            margin-bottom: 20px;
        }
        .photo-area img {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255,255,255,0.6);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .photo-placeholder {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            border: 3px solid rgba(255,255,255,0.4);
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28pt;
            color: rgba(255,255,255,0.7);
        }

        /* Section sidebar */
        .sb-section { margin-bottom: 20px; }
        .sb-heading {
            font-family: 'DM Sans', sans-serif;
            font-size: 6.5pt;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.55);
            margin-bottom: 9px;
            padding-bottom: 5px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        /* Kontak */
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin-bottom: 6px;
            font-size: 7.5pt;
            color: rgba(255,255,255,0.88);
            line-height: 1.4;
            word-break: break-all;
        }
        .contact-icon {
            font-size: 8pt;
            opacity: 0.7;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Skill bar */
        .skill-item { margin-bottom: 8px; }
        .skill-name {
            font-size: 7.5pt;
            color: rgba(255,255,255,0.9);
            margin-bottom: 3px;
            font-weight: 500;
        }
        .skill-track {
            width: 100%;
            height: 3px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            overflow: hidden;
        }
        .skill-fill {
            height: 3px;
            background: rgba(255,255,255,0.85);
            border-radius: 2px;
        }

        /* Bahasa */
        .lang-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }
        .lang-name {
            font-size: 7.5pt;
            color: rgba(255,255,255,0.9);
        }
        .lang-badge {
            font-size: 6.5pt;
            background: rgba(255,255,255,0.18);
            color: rgba(255,255,255,0.9);
            padding: 2px 7px;
            border-radius: 10px;
            font-weight: 500;
        }

        /* ════════════════════════════
           MAIN CONTENT
        ════════════════════════════ */
        .main {
            flex: 1;
            padding: 32px 26px 28px 24px;
            background: #fff;
        }

        /* Nama & jabatan */
        .name-block { margin-bottom: 22px; }
        .cv-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 22pt;
            font-weight: 700;
            color: #1c1c1e;
            line-height: 1.1;
            letter-spacing: -0.3px;
        }
        .cv-jobtitle {
            font-size: 10pt;
            font-weight: 400;
            color: {{ $cv->color_accent }};
            margin-top: 4px;
            letter-spacing: 0.2px;
        }
        /* Garis aksen di bawah nama */
        .name-accent {
            width: 36px;
            height: 3px;
            background: {{ $cv->color_accent }};
            border-radius: 2px;
            margin-top: 8px;
        }

        /* Section header */
        .sec-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            margin-top: 18px;
        }
        .sec-header:first-of-type { margin-top: 0; }
        .sec-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: {{ $cv->color_accent }};
            flex-shrink: 0;
        }
        .sec-title {
            font-family: 'DM Sans', sans-serif;
            font-size: 8pt;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            color: #1c1c1e;
        }
        .sec-line {
            flex: 1;
            height: 1px;
            background: #ebebeb;
        }

        /* Summary */
        .summary-text {
            font-size: 8.5pt;
            color: #4a4a4a;
            line-height: 1.75;
            text-align: justify;
        }

        /* Entry */
        .entry {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f2f2f2;
        }
        .entry:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .entry-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }
        .entry-title {
            font-size: 9pt;
            font-weight: 600;
            color: #1c1c1e;
            line-height: 1.3;
        }
        .entry-sub {
            font-size: 8pt;
            color: {{ $cv->color_accent }};
            font-weight: 500;
            margin-top: 2px;
        }
        .entry-period {
            font-size: 7pt;
            background: {{ $cv->color_accent }}15;
            color: {{ $cv->color_accent }};
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .entry-desc {
            font-size: 8pt;
            color: #555;
            line-height: 1.65;
            margin-top: 5px;
            text-align: justify;
        }
        .gpa-badge {
            display: inline-block;
            font-size: 7pt;
            background: #f0fdf4;
            color: #16a34a;
            padding: 1px 7px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 3px;
        }

        /* Sertifikat */
        .cert-name { font-size: 8.5pt; font-weight: 600; color: #1c1c1e; }
        .cert-issuer { font-size: 7.5pt; color: #777; margin-top: 1px; }
        .cert-date { font-size: 7pt; color: #aaa; margin-top: 1px; }

        @media print {
            body { background: white; }
            .wrapper { box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- ══════════ SIDEBAR ══════════ --}}
    <div class="sidebar">
    <div class="sidebar-inner">

        {{-- Foto --}}
        <div class="photo-area">
            @if($cv->photo)
                @php
                    $photoPath = storage_path('app/public/' . $cv->photo);
                    $photoBase64 = null;
                    if (file_exists($photoPath)) {
                        $photoData = base64_encode(file_get_contents($photoPath));
                        $photoMime = mime_content_type($photoPath);
                        $photoBase64 = 'data:' . $photoMime . ';base64,' . $photoData;
                    }
                @endphp
                @if($photoBase64)
                    <img src="{{ $photoBase64 }}" alt="Foto">
                @else
                    <div class="photo-placeholder">&#128100;</div>
                @endif
            @else
                <div class="photo-placeholder">&#128100;</div>
            @endif
        </div>

        {{-- Kontak --}}
        <div class="sb-section">
            <div class="sb-heading">Kontak</div>
            @if($cv->email)
                <div class="contact-item">
                    <span class="contact-icon">✉</span>
                    <span>{{ $cv->email }}</span>
                </div>
            @endif
            @if($cv->phone)
                <div class="contact-item">
                    <span class="contact-icon">✆</span>
                    <span>{{ $cv->phone }}</span>
                </div>
            @endif
            @if($cv->city || $cv->country)
                <div class="contact-item">
                    <span class="contact-icon">◎</span>
                    <span>{{ collect([$cv->city, $cv->country])->filter()->implode(', ') }}</span>
                </div>
            @endif
            @if($cv->website)
                <div class="contact-item">
                    <span class="contact-icon">⊕</span>
                    <span>{{ $cv->website }}</span>
                </div>
            @endif
            @if($cv->linkedin)
                <div class="contact-item">
                    <span class="contact-icon">in</span>
                    <span>{{ str_replace('https://linkedin.com/in/', '', $cv->linkedin) }}</span>
                </div>
            @endif
            @if($cv->github)
                <div class="contact-item">
                    <span class="contact-icon">&#9729;</span>
                    <span>{{ str_replace('https://github.com/', '', $cv->github) }}</span>
                </div>
            @endif
        </div>

        {{-- Keahlian --}}
        @if($cv->skills->isNotEmpty())
        <div class="sb-section">
            <div class="sb-heading">Keahlian</div>
            @foreach($cv->skills as $skill)
            <div class="skill-item">
                <div class="skill-name">{{ $skill->name }}</div>
                <div class="skill-track">
                    <div class="skill-fill" style="width:{{ $skill->level_percentage }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Bahasa --}}
        @if($cv->languages->isNotEmpty())
        <div class="sb-section">
            <div class="sb-heading">Bahasa</div>
            @foreach($cv->languages as $lang)
            <div class="lang-item">
                <span class="lang-name">{{ $lang->name }}</span>
                <span class="lang-badge">{{ $lang->proficiency_label }}</span>
            </div>
            @endforeach
        </div>
        @endif

    </div>
    </div>

    {{-- ══════════ MAIN ══════════ --}}
    <div class="main">

        {{-- Nama --}}
        <div class="name-block">
            <div class="cv-name">{{ $cv->full_name }}</div>
            @if($cv->job_title)
                <div class="cv-jobtitle">{{ $cv->job_title }}</div>
            @endif
            <div class="name-accent"></div>
        </div>

        {{-- Ringkasan --}}
        @if($cv->summary)
        <div class="sec-header">
            <div class="sec-dot"></div>
            <div class="sec-title">Profil</div>
            <div class="sec-line"></div>
        </div>
        <p class="summary-text">{{ $cv->summary }}</p>
        @endif

        {{-- Pengalaman --}}
        @if($cv->experiences->isNotEmpty())
        <div class="sec-header">
            <div class="sec-dot"></div>
            <div class="sec-title">Pengalaman Kerja</div>
            <div class="sec-line"></div>
        </div>
        @foreach($cv->experiences as $exp)
        <div class="entry">
            <div class="entry-header">
                <div>
                    <div class="entry-title">{{ $exp->position }}</div>
                    <div class="entry-sub">{{ $exp->company }}@if($exp->location) &mdash; {{ $exp->location }}@endif</div>
                </div>
                <span class="entry-period">{{ $exp->period }}</span>
            </div>
            @if($exp->description)
                <div class="entry-desc">{!! nl2br(e(strip_tags($exp->description))) !!}</div>
            @endif
        </div>
        @endforeach
        @endif

        {{-- Pendidikan --}}
        @if($cv->educations->isNotEmpty())
        <div class="sec-header">
            <div class="sec-dot"></div>
            <div class="sec-title">Pendidikan</div>
            <div class="sec-line"></div>
        </div>
        @foreach($cv->educations as $edu)
        <div class="entry">
            <div class="entry-header">
                <div>
                    <div class="entry-title">{{ $edu->institution }}</div>
                    <div class="entry-sub">{{ $edu->degree_full }}</div>
                    @if($edu->gpa)<span class="gpa-badge">IPK: {{ $edu->gpa }}</span>@endif
                </div>
                <span class="entry-period">{{ $edu->period }}</span>
            </div>
            @if($edu->description)
                <div class="entry-desc">{{ $edu->description }}</div>
            @endif
        </div>
        @endforeach
        @endif

        {{-- Sertifikat --}}
        @if($cv->certificates->isNotEmpty())
        <div class="sec-header">
            <div class="sec-dot"></div>
            <div class="sec-title">Sertifikat</div>
            <div class="sec-line"></div>
        </div>
        @foreach($cv->certificates as $cert)
        <div class="entry">
            <div class="entry-header">
                <div>
                    <div class="cert-name">{{ $cert->name }}</div>
                    @if($cert->issuer)<div class="cert-issuer">{{ $cert->issuer }}</div>@endif
                    @if($cert->issue_date)
                    <div class="cert-date">
                        {{ $cert->issue_date->format('M Y') }}
                        @if(!$cert->no_expiry && $cert->expiry_date)
                            &mdash; {{ $cert->expiry_date->format('M Y') }}
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
        @endif

    </div>
</div>

{{-- Tombol Download hanya di browser --}}
@if(!request()->routeIs('cv.download'))
<div style="position:fixed;bottom:24px;right:24px;z-index:999;">
    <a href="{{ route('cv.download', $cv) }}"
       style="background:{{ $cv->color_accent }};color:white;padding:13px 22px;
              border-radius:50px;text-decoration:none;font-family:'DM Sans',sans-serif;
              font-size:13px;font-weight:600;box-shadow:0 6px 20px rgba(0,0,0,0.25);
              display:inline-flex;align-items:center;gap:8px;letter-spacing:0.2px;">
        &#11015; Download PDF
    </a>
</div>
@endif

</body>
</html>