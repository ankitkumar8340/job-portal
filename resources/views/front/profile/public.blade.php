@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        
        <!-- Public Profile Header Card -->
        <div class="card border-0 shadow mb-4">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    
                    <!-- Avatar Column -->
                    <div class="col-md-2 text-center text-md-start mb-4 mb-md-0">
                        <div class="position-relative d-inline-block">
                            <div class="rounded-circle border border-primary border-3 overflow-hidden shadow" style="width: 130px; height: 130px; background-color: #e9ecef;">
                                @if($user->image)
                                    <img src="{{ asset('storage/' . $user->image) }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-center">
                                        <i class="fa fa-user fa-4x text-muted mt-3"></i>
                                    </div>
                                @endif
                            </div>
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white border-2 rounded-circle p-2" style="width: 16px; height: 16px;"></span>
                        </div>
                    </div>

                    <!-- User Information Column -->
                    <div class="col-md-7 text-center text-md-start mb-4 mb-md-0">
                        <div class="d-flex align-items-center flex-wrap justify-content-center justify-content-md-start gap-2 mb-2">
                            <h2 class="fs-3 fw-bold text-dark mb-0">{{ $user->name }}</h2>
                            @if($averageTrustScore >= 80)
                                <span class="badge bg-success px-2.5 py-1.5"><i class="fa fa-shield me-1"></i> High Trust Verified</span>
                            @else
                                <span class="badge bg-primary px-2.5 py-1.5"><i class="fa fa-check-circle me-1"></i> Verified Developer</span>
                            @endif
                        </div>
                        <h4 class="fs-6 text-primary fw-semibold mb-3">{{ $user->designation ?? 'Technical Developer / Specialist' }}</h4>
                        
                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 small text-muted">
                            <span><i class="fa fa-envelope text-muted me-1"></i> {{ $user->email }}</span>
                            @if($user->mobile)
                                <span><i class="fa fa-phone text-muted me-1"></i> {{ $user->mobile }}</span>
                            @endif
                            <span><i class="fa fa-calendar text-muted me-1"></i> Joined: {{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>

                    <!-- Hiring Trust rating meter Column -->
                    <div class="col-md-3 text-center">
                        <div class="bg-light p-4 border rounded">
                            <span class="text-muted d-block small uppercase mb-1">Trust Rating</span>
                            <strong class="fs-2 {{ $averageTrustScore >= 85 ? 'text-success' : ($averageTrustScore >= 60 ? 'text-warning' : 'text-dark') }}">{{ $averageTrustScore }}%</strong>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $averageTrustScore }}%" aria-valuenow="{{ $averageTrustScore }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="row">
            
            <!-- Left Side Column: Verified Skills & Badges -->
            <div class="col-lg-8">
                <!-- Verified Skills Card -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="fs-5 fw-bold mb-4"><i class="fa fa-code text-primary me-2"></i>Verified Technical Certifications</h4>
                        
                        @if($user->userSkills->isEmpty())
                            <p class="text-muted small mb-0">No technical skills certified under live proctoring yet.</p>
                        @else
                            <div class="row">
                                @foreach($user->userSkills as $userSkill)
                                    <div class="col-md-12 mb-3">
                                        <div class="p-3 border rounded bg-light hover-bg-white transition-all">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <strong class="fs-6 text-dark">{{ $userSkill->skill->name }}</strong>
                                                    <span class="text-muted d-block small text-xs">Category: {{ $userSkill->skill->category ?? 'General' }}</span>
                                                    <a href="{{ route('public.profile.credential', [$user->id, $userSkill->skill_id]) }}" target="_blank" class="text-primary small d-block mt-1 font-monospace" style="font-size: 10px; text-decoration: none;">
                                                        <i class="fa fa-key me-1"></i>View signed W3C portable credential
                                                    </a>
                                                </div>
                                                <span class="badge bg-light text-primary border border-primary px-3 py-2 fs-6">
                                                    Grade Score: {{ $userSkill->verified_score ?? 'N/A' }}%
                                                </span>
                                            </div>

                                            <div class="row small text-muted mb-2">
                                                <div class="col-4">
                                                    <span>Trust Rating:</span> <strong class="text-success">{{ $userSkill->trust_score }}%</strong>
                                                </div>
                                                <div class="col-4 text-center">
                                                    <span>Infraction Risk:</span> <strong class="text-dark">{{ $userSkill->cheating_risk }}</strong>
                                                </div>
                                                <div class="col-4 text-end">
                                                    <span>Expires:</span> <strong class="text-dark">{{ $userSkill->verified_until ? $userSkill->verified_until->format('M d, Y') : 'N/A' }}</strong>
                                                </div>
                                            </div>

                                            <div class="progress mt-2" style="height: 6px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $userSkill->verified_score ?? 50 }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Unlocked achievements Badges Card -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="fs-5 fw-bold mb-4"><i class="fa fa-trophy text-primary me-2"></i>Unlocked Achievements & Badges</h4>

                        @if($user->badges->isEmpty())
                            <p class="text-muted small mb-0">Assessments not yet certified to achieve reward badges.</p>
                        @else
                            <div class="row">
                                @foreach($user->badges as $badge)
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex align-items-center p-3 border rounded bg-white shadow-sm h-100">
                                            <div class="p-3 bg-light border rounded-circle text-primary me-3">
                                                <i class="fa fa-{{ $badge->icon === 'award' ? 'trophy' : ($badge->icon === 'shield-check' ? 'shield' : 'laptop') }} fa-2x"></i>
                                            </div>
                                            <div>
                                                <h5 class="fs-6 fw-bold text-dark mb-1">{{ $badge->name }}</h5>
                                                <p class="text-muted small mb-1 leading-relaxed" style="font-size: 11px;">{{ $badge->description }}</p>
                                                <strong class="text-primary small font-monospace">+{{ $badge->xp_points }} XP Unlocked</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Side Column: Activity Timeline -->
            <div class="col-lg-4">
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="fs-5 fw-bold mb-4"><i class="fa fa-clock-o text-primary me-2"></i>Verification Log</h4>
                        
                        @if($user->activityLogs->isEmpty())
                            <p class="text-muted small mb-0">No active verifications logged for this profile.</p>
                        @else
                            <div class="timeline space-y-4 ps-2" style="border-left: 2px solid #e9ecef; margin-left: 10px;">
                                @foreach($user->activityLogs as $log)
                                    <div class="position-relative ps-4 pb-3">
                                        <!-- Timeline dot pointer -->
                                        <span class="position-absolute bg-primary rounded-circle border border-white border-2" style="width: 10px; height: 10px; left: -6px; top: 4px;"></span>
                                        
                                        <div class="text-xs text-muted font-monospace mb-1">{{ $log->created_at->diffForHumans() }}</div>
                                        <p class="text-sm text-dark mb-0 leading-relaxed" style="font-size: 12px;">{{ $log->action_text }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Timeline and Hover CSS overrides -->
<style>
    .hover-bg-white:hover {
        background-color: #ffffff !important;
    }
</style>
@endsection
