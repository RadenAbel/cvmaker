<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cv->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 9.5pt;
            color: #2c2c2c;
            background: #f0f2f5;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            padding: 30px 35px;
        }
        .header {
            text-align: center;
            padding-bottom: 16px;
            border-bottom: 2.5px solid {{ $cv->color_accent }};
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 24pt;
            color: {{ $cv->color_accent }};
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header .job-title {
            font-size: 11pt;
            color: #555;
            font-style: italic;
            margin: 4px 0 8px;
        }
        .contact-row {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 8.5pt;
            color: #666;
        }
        .contact-row span { display: flex; align-items: center; gap: 4px; }
        .section { margin-bottom: 16px; }
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            color: {{ $cv->color_accent }};
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid {{ $cv->color_accent }};
            padding-bottom: 4px;
            margin-bottom: 10px;
        }
        .entry { margin-bottom: 10px; }
        .entry-top { display: flex; justify-content: space-between; }
        .entry-title { font-size: 10pt; font-weight: bold; color: #1a1a1a; }
        .entry-company { font-size: 9.5pt; color: #555; font-style: italic; }
        .entry-date {
            font-size: 8.5pt;
            color: #777;
            white-space: nowrap;
            font-style: italic;
        }
        .entry-desc {
            font-size: 8.5pt;
            color: #555;
            line-height: 1.6;
            margin-top: 4px;
            text-align: justify;
        }
        .two-col { display: flex; gap: 24px; }
        .col-left { flex: 1; }
        .col-right { width: 60mm; }
        .skill-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 3px 0;
            border-bottom: 1px dotted #e0e0e0;
            font-size: 9pt;
        }
        .skill-level {
            font-size: 7.5pt;
            color: {{ $cv->color_accent }};
            font-style: italic;
        }
        .lang-row {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            border-bottom: 1px dotted #e0e0e0;
            font-size: 9pt;
        }
        .summary { font-size: 9pt; color: #444; line-height: 1.7; text-align: justify; }

        @media print { body { background: white; } .page { margin: 0; } }
    </style>
</head>
<body>
<div class="page">

    {{-- Header --}}
    <div class="header">
        <h1>{{ strtoupper($cv->full_name) }}</h1>
        @if($cv->job_title)
            <div class="job-title">{{ $cv->job_title }}</div>
        @endif
        <div class="contact-row">
            @if($cv->email)<span>✉ {{ $cv->email }}</span>@endif
            @if($cv->phone)<span>✆ {{ $cv->phone }}</span>@endif
            @if($cv->city)<span>⌖ {{ collect([$cv->city,$cv->country])->filter()->implode(', ') }}</span>@endif
            @if($cv->linkedin)<span>in {{ str_replace('https://linkedin.com/in/','',$cv->linkedin) }}</span>@endif
            @if($cv->github)<span>⌥ {{ str_replace('https://github.com/','',$cv->github) }}</span>@endif
        </div>
    </div>

    {{-- Ringkasan --}}
    @if($cv->summary)
    <div class="section">
        <div class="section-title">Ringkasan Profil</div>
        <p class="summary">{{ $cv->summary }}</p>
    </div>
    @endif

    {{-- Pengalaman --}}
    @if($cv->experiences->isNotEmpty())
    <div class="section">
        <div class="section-title">Pengalaman Kerja</div>
        @foreach($cv->experiences as $exp)
        <div class="entry">
            <div class="entry-top">
                <div>
                    <div class="entry-title">{{ $exp->position }}</div>
                    <div class="entry-company">{{ $exp->company }}@if($exp->location), {{ $exp->location }}@endif</div>
                </div>
                <div class="entry-date">{{ $exp->period }}</div>
            </div>
            @if($exp->description)
                <div class="entry-desc">{!! nl2br(e(strip_tags($exp->description))) !!}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Pendidikan --}}
    @if($cv->educations->isNotEmpty())
    <div class="section">
        <div class="section-title">Pendidikan</div>
        @foreach($cv->educations as $edu)
        <div class="entry">
            <div class="entry-top">
                <div>
                    <div class="entry-title">{{ $edu->institution }}</div>
                    <div class="entry-company">{{ $edu->degree_full }}</div>
                </div>
                <div>
                    <div class="entry-date">{{ $edu->period }}</div>
                    @if($edu->gpa)<div class="entry-date">IPK: {{ $edu->gpa }}</div>@endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Dua Kolom: Skills & Bahasa --}}
    <div class="two-col">
        @if($cv->skills->isNotEmpty())
        <div class="col-left">
            <div class="section">
                <div class="section-title">Keahlian</div>
                @foreach($cv->skills as $skill)
                <div class="skill-row">
                    <span>{{ $skill->name }}</span>
                    <span class="skill-level">{{ $skill->level_label }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($cv->languages->isNotEmpty() || $cv->certificates->isNotEmpty())
        <div class="col-right">
            @if($cv->languages->isNotEmpty())
            <div class="section">
                <div class="section-title">Bahasa</div>
                @foreach($cv->languages as $lang)
                <div class="lang-row">
                    <span>{{ $lang->name }}</span>
                    <span class="skill-level">{{ $lang->proficiency_label }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if($cv->certificates->isNotEmpty())
            <div class="section">
                <div class="section-title">Sertifikat</div>
                @foreach($cv->certificates as $cert)
                <div class="entry" style="margin-bottom:6px;">
                    <div style="font-size:9pt;font-weight:bold;">{{ $cert->name }}</div>
                    @if($cert->issuer)<div style="font-size:8pt;color:#666;font-style:italic;">{{ $cert->issuer }}</div>@endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>

</div>

@if(request()->routeIs('cv.preview'))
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