@extends('layouts.app')

@section('title', 'Dashboard - CV Builder')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-grid-fill me-2 text-primary"></i>Dashboard
            </h2>
            <p class="text-muted mb-0">Kelola semua CV kamu di sini</p>
        </div>
        <a href="{{ url('/admin/cvs/create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Buat CV Baru
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #2563EB !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:50px;height:50px;background:#EFF6FF;">
                        <i class="bi bi-file-earmark-text fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-primary">{{ $cvs->count() }}</div>
                        <div class="text-muted small">Total CV</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #10B981 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:50px;height:50px;background:#ECFDF5;">
                        <i class="bi bi-globe2 fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-success">{{ $cvs->where('is_public', true)->count() }}</div>
                        <div class="text-muted small">CV Publik</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #F59E0B !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:50px;height:50px;background:#FFFBEB;">
                        <i class="bi bi-pencil-square fs-4 text-warning"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-warning">{{ $cvs->where('updated_at', '>=', now()->subDays(7))->count() }}</div>
                        <div class="text-muted small">Diperbarui minggu ini</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CV List --}}
    @if($cvs->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-plus display-1 text-muted mb-3 d-block"></i>
                <h5 class="text-muted">Belum ada CV</h5>
                <p class="text-muted small">Buat CV pertama kamu sekarang!</p>
                <a href="{{ url('/admin/cvs/create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-lg me-2"></i>Buat CV Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($cvs as $cv)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 cv-card">
                    {{-- Card Header dengan warna aksen --}}
                    <div class="card-header border-0 py-3"
                         style="background: linear-gradient(135deg, {{ $cv->color_accent }}, {{ $cv->color_accent }}CC);">
                        <div class="d-flex align-items-center gap-3">
                            @if($cv->photo)
                                <img src="{{ asset('storage/' . $cv->photo) }}"
                                    class="rounded-circle border border-2 border-white"
                                    style="width:52px;height:52px;object-fit:cover;"
                                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($cv->full_name) }}&background=ffffff&color=2563EB&size=100'">
                            @else
                                <div class="rounded-circle border border-2 border-white d-flex align-items-center justify-content-center bg-white"
                                    style="width:52px;height:52px;">
                                    <i class="bi bi-person-fill fs-4" style="color:{{ $cv->color_accent }}"></i>
                                </div>
                            @endif
                            <div>
                                <h6 class="text-white fw-bold mb-0">{{ $cv->full_name }}</h6>
                                <small class="text-white-75">{{ $cv->job_title ?? 'Belum diisi' }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- Info --}}
                        <div class="d-flex flex-column gap-1 mb-3">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-envelope"></i>
                                <span>{{ $cv->email }}</span>
                            </div>
                            @if($cv->phone)
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-telephone"></i>
                                <span>{{ $cv->phone }}</span>
                            </div>
                            @endif
                            @if($cv->city)
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ $cv->city }}{{ $cv->country ? ', ' . $cv->country : '' }}</span>
                            </div>
                            @endif
                        </div>

                        {{-- Badges --}}
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge rounded-pill"
                                  style="background:{{ $cv->color_accent }}20;color:{{ $cv->color_accent }}">
                                <i class="bi bi-palette me-1"></i>{{ ucfirst($cv->template) }}
                            </span>
                            @if($cv->is_public)
                                <span class="badge bg-success-subtle text-success rounded-pill">
                                    <i class="bi bi-globe2 me-1"></i>Publik
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill">
                                    <i class="bi bi-lock me-1"></i>Privat
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Actions --}}
                    <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                        <div class="d-flex gap-2">
                            <a href="{{ route('cv.preview', $cv) }}"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="bi bi-eye me-1"></i>Preview
                            </a>
                            <a href="{{ route('cv.download', $cv) }}"
                               class="btn btn-primary btn-sm flex-fill">
                                <i class="bi bi-download me-1"></i>PDF
                            </a>
                            <a href="{{ url('/admin/cvs/' . $cv->id . '/edit') }}"
                               class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>

<style>
.cv-card { transition: transform 0.2s, box-shadow 0.2s; }
.cv-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1) !important; }
</style>
@endsection