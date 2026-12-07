<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cv->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 9.5pt;
            color: #333;
            background: #f0f2f5;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            padding: 35px 40px;
        }
        .header { margin-bottom: 24px; }
        .header h1 {
            font-size: 26pt;
            font-weight: 300;
            color: #1a1a1a;
            letter-spacing: -0.5px;
        }
        .header h1 span { font-weight: 700; color: {{ $cv->color_accent }}; }
        .header .job-title {
            font-size: 11pt;
            color: #888;
            font-weight: 300;
            margin: 4px 0 12px;
        }
        .header-line {
            height: 2px;
            background: {{ $cv->color_accent }};
            width: 40px;
            margin-bottom: 12px;
        }
        .contact-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 8.5pt;
            color: #888;
        }
        .contact-row a { color: {{ $cv->color_accent }}; text-decoration: none; }
        .body { display: flex; gap: 30px; margin-top: 20px; }
        .main-col { flex: 1; }
        .side-col { width: 58mm; }
        .section { margin-bottom: 20px; }
        .section-title {
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: {{ $cv->color_accent }};
            margin-bottom: 10px;
        }
        .entry { margin-bottom: 12px; }
        .entry-title { font-size: 10pt; font-weight: 600; color: #1a1a1a; }
        .entry-sub {
            font-size: 9pt;
            color: #666;
            margin: 1px 0;
        }
        .entry-date { font-size: 8pt; color: #aaa; margin-bottom: 4px; }
        .entry-desc {
            font-size: 8.5pt;
            color: #666;
            line-height: 1.6;
            text-align: justify;
        }
        .divider { height: 1px; background: #f0f0f0; margin: 8px 0; }
        .skill-item { margin-bottom: 8px; }
        .skill-top { display: flex; justify-content: space-between; margin-bottom: 3px; }
        .skill-name { font-size: 8.5pt; color: #444; }
        .skill-pct { font-size: 8pt; color: #aaa; }
        .skill-bar { height: 3px; background: #f0f0f0; border-radius: 2px; }
        .skill-fill { height: 100%; background: {{ $cv->color_accent }}; border-radius: 2px; }
        .tag {
            display: inline-block;
            font-size: 7.5pt;
            background: {{ $cv->color_accent }}15;
            color: {{ $cv->color_accent }};
            padding: 3px 9px;
            border-radius: 20px;
            margin: 2px 2px 2px 0;
        }
        .lang-item {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 8.5pt;
        }
        .lang-item span:last-child { color: #aaa; font-size: 8pt; }
        .summary { font-size: 9pt; color: #555; line-height: 1.7; }

        @media print { body { background: white; } .page { margin: 0; } }
    </style>
</head>
<body>
<div class="page">

    {{-- Header --}}
    <div class="header">
        <h1>
            {{ collect(explode(' ', $cv->full_name))->first() }}
            <span>{{ collect(explode(' ', $cv->full_name))->slice(1)->implode(' ') }}</span>
        </h1>
        @if($cv->job_title)
            <div class="job-title">{{ $cv->job_title }}</div>
        @endif
        <div class="header-line"></div>
        <div class="contact-row">
            @if($cv->email)<span>{{ $cv->email }}</span>@endif
            @if($cv->phone)<span>{{ $cv->phone }}</span>@endif
            @if($cv->city)<span>{{ collect([$cv->city,$cv->country])->filter()->implode(', ') }}</span>@endif
            @if($cv->linkedin)<a href="{{ $cv->linkedin }}">LinkedIn</a>@endif
            @if($cv->github)<a href="{{ $cv->github }}">GitHub</a>@endif
        </div>
    </div>

    <div class="body">

        {{-- Kolom Kiri --}}
        <div class="main-col">

            @if($cv->summary)
            <div class="section">
                <div class="section-title">Tentang Saya</div>
                <p class="summary">{{ $cv->summary }}</p>
            </div>
            @endif

            @if($cv->experiences->isNotEmpty())
            <div class="section">
                <div class="section-title">Pengalaman</div>
                @foreach($cv->experiences as $exp)
                <div class="entry">
                    <div class="entry-title">{{ $exp->position }}</div>
                    <div class="entry-sub">{{ $exp->company }}@if($exp->location) · {{ $exp->location }}@endif</div>
                    <div class="entry-date">{{ $exp->period }}</div>
                    @if($exp->description)
                        <div class="entry-desc">{!! nl2br(e(strip_tags($exp->description))) !!}</div>
                    @endif
                </div>
                @if(!$loop->last)<div class="divider"></div>@endif
                @endforeach
            </div>
            @endif

            @if($cv->educations->isNotEmpty())
            <div class="section">
                <div class="section-title">Pendidikan</div>
                @foreach($cv->educations as $edu)
                <div class="entry">
                    <div class="entry-title">{{ $edu->institution }}</div>
                    <div class="entry-sub">{{ $edu->degree_full }}</div>
                    <div class="entry-date">{{ $edu->period }}@if($edu->gpa) · IPK {{ $edu->gpa }}@endif</div>
                </div>
                @endforeach
            </div>
            @endif

        </div>

        {{-- Kolom Kanan --}}
        <div class="side-col">

            @if($cv->skills->isNotEmpty())
            <div class="section">
                <div class="section-title">Keahlian</div>
                @foreach($cv->skills as $skill)
                <div class="skill-item">
                    <div class="skill-top">
                        <span class="skill-name">{{ $skill->name }}</span>
                        <span class="skill-pct">{{ $skill->level_percentage }}%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-fill" style="width:{{ $skill->level_percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            @if($cv->languages->isNotEmpty())
            <div class="section">
                <div class="section-title">Bahasa</div>
                @foreach($cv->languages as $lang)
                <div class="lang-item">
                    <span>{{ $lang->name }}</span>
                    <span>{{ $lang->proficiency_label }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if($cv->certificates->isNotEmpty())
            <div class="section">
                <div class="section-title">Sertifikat</div>
                @foreach($cv->certificates as $cert)
                <div class="entry" style="margin-bottom:8px;">
                    <div class="entry-title" style="font-size:9pt;">{{ $cert->name }}</div>
                    @if($cert->issuer)<div class="entry-sub" style="font-size:8pt;">{{ $cert->issuer }}</div>@endif
                    @if($cert->issue_date)<div class="entry-date">{{ $cert->issue_date->format('M Y') }}</div>@endif
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>

@if(!request()->is('cv/*/download'))
<div style="position:fixed;bottom:24px;right:24px;">
    <a href="{{ route('cv.download', $cv) }}"
       style="background:{{ $cv->color_accent }};color:white;padding:12px 20px;
              border-radius:50px;text-decoration:none;font-family:sans-serif;
              font-size:13px;font-weight:600;box-shadow:0 4px 15px rgba(0,0,0,0.2);">
        ⬇ Download PDF
    </a>
</div>
@endif
</body>
</html>