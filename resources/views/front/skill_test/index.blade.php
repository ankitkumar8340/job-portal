@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4 bg-white shadow-sm border">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Skills Verification</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <!-- Account Sidebar Column -->
            <div class="col-lg-3">
                @include('front.account.sidebar')
            </div>

            <!-- Skills Main Dashboard Column -->
            <div class="col-lg-9">
                @include('front.message')

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Dashboard Intro Header -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="fs-4 mb-1 fw-bold">Proctored Skills Verification</h3>
                                <p class="text-muted mb-0">Validate your professional technical skills in a live-supervised exam setting to earn certified credentials.</p>
                            </div>
                            <div class="mt-3 mt-md-0 d-flex gap-2">
                                <a href="{{ route('mock-interviews.index') }}" class="btn btn-outline-secondary">
                                    <i class="fa fa-laptop me-1"></i> AI Interviews
                                </a>
                                <a href="{{ route('public.profile', Auth::id()) }}" target="_blank" class="btn btn-primary">
                                    <i class="fa fa-external-link me-1"></i> Public Verified Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Skills List -->
                    <div class="col-md-8">
                        <h4 class="fs-5 mb-3 fw-bold"><i class="fa fa-code text-primary me-2"></i>Available Assessments</h4>
                        
                        <div class="row">
                            @foreach($skills as $skill)
                                @php
                                    $userSkill = $userSkills->where('skill_id', $skill->id)->first();
                                    $test = $skill->tests->first();
                                @endphp
                                <div class="col-md-12 mb-4">
                                    <div class="card border-0 shadow-sm border-start border-4 border-primary">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="badge bg-light text-primary border border-primary px-3 py-2 fs-6">
                                                    {{ $skill->category ?? 'General' }}
                                                </span>
                                                @if($userSkill && !$userSkill->isExpired())
                                                    <span class="badge bg-success px-3 py-2 fs-6">
                                                        <i class="fa fa-check-circle me-1"></i> Verified
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                                                        <i class="fa fa-exclamation-circle me-1"></i> Unverified
                                                    </span>
                                                @endif
                                            </div>

                                            <h4 class="fs-5 fw-bold text-dark mb-2">{{ $skill->name }}</h4>
                                            <p class="text-muted fs-6 mb-4">{{ $skill->description }}</p>

                                            @if($userSkill)
                                                <div class="bg-light p-3 border rounded mb-4">
                                                    <div class="row text-center">
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted d-block small uppercase">Test Score</span>
                                                            <strong class="fs-6 text-dark">{{ $userSkill->verified_score ?? 0 }}%</strong>
                                                        </div>
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted d-block small uppercase">Trust Score</span>
                                                            <strong class="fs-6 text-success">{{ $userSkill->trust_score }}%</strong>
                                                        </div>
                                                        <div class="col-4">
                                                            <span class="text-muted d-block small uppercase">Risk Level</span>
                                                            <strong class="fs-6 {{ $userSkill->cheating_risk === 'High' ? 'text-danger animate-pulse' : 'text-dark' }}">{{ $userSkill->cheating_risk }}</strong>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2 text-center text-muted small border-t pt-2">
                                                        <i class="fa fa-calendar me-1"></i> Verification Expires: {{ $userSkill->verified_until ? $userSkill->verified_until->format('M d, Y') : 'N/A' }}
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="d-grid">
                                                @if($test)
                                                    <a href="{{ route('skill-test.start', $test->id) }}" class="btn btn-primary btn-lg">
                                                        <i class="fa fa-play-circle me-2"></i>
                                                        {{ $userSkill ? 'Retake Proctor Test' : 'Start Verified Proctor Test' }}
                                                    </a>
                                                @else
                                                    <button disabled class="btn btn-secondary btn-lg">
                                                        <i class="fa fa-clock-o me-2"></i> Test Coming Soon
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Side Rules -->
                    <div class="col-md-4">
                        <h4 class="fs-5 mb-3 fw-bold"><i class="fa fa-shield text-primary me-2"></i>Security Policy</h4>
                        
                        <div class="card border-0 shadow-sm bg-white">
                            <div class="card-body p-4 space-y-4">
                                <div class="mb-4">
                                    <h5 class="fs-6 fw-bold mb-1"><i class="fa fa-camera text-primary me-2"></i>Live Camera Proctor</h5>
                                    <p class="text-muted small mb-0">Webcam activity streams in the background. Keep your face centered in the frame.</p>
                                </div>
                                <div class="mb-4 border-top pt-3">
                                    <h5 class="fs-6 fw-bold mb-1"><i class="fa fa-window-close text-warning me-2"></i>Focus Monitoring</h5>
                                    <p class="text-muted small mb-0">Exiting the tab or window registers a proctor infraction. 3 warnings flags the attempt.</p>
                                </div>
                                <div class="mb-4 border-top pt-3">
                                    <h5 class="fs-6 fw-bold mb-1"><i class="fa fa-ban text-danger me-2"></i>System Controls</h5>
                                    <p class="text-muted small mb-0">Hotkeys (Alt+Tab, Ctrl+C/V), context menus, and copy-pasting are strictly blockaded.</p>
                                </div>
                                <div class="border-top pt-3 text-muted small">
                                    <i class="fa fa-info-circle text-primary me-1"></i> Retest monthly to preserve perfect Trust ratings and certified badges.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
