@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row justify-content-center">
            
            <div class="col-lg-10">
                <!-- Info Header block -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <span class="badge bg-light text-primary border border-primary px-3 py-1 mb-2 fs-6">AI INTERVIEW SIMULATOR</span>
                            <h3 class="fs-4 mb-1 fw-bold">{{ $title }}</h3>
                            <p class="text-muted mb-0">Provide complete explanations. AI will score based on clarity, structure, and technical details.</p>
                        </div>
                        <div class="mt-3 mt-md-0">
                            <a href="{{ route('mock-interviews.index') }}" class="btn btn-outline-secondary">
                                <i class="fa fa-arrow-left me-1"></i> Abort Session
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Simulation Form -->
                <form action="{{ route('mock-interviews.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="title" value="{{ $title }}">
                    <input type="hidden" name="type" value="{{ $type }}">

                    @foreach($questions as $index => $question)
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-light text-primary border border-primary px-3 py-2 fs-6 me-3">
                                        Q{{ $index + 1 }}
                                    </span>
                                    <h4 class="fs-5 fw-bold text-dark mb-0 leading-relaxed">{{ $question }}</h4>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label fw-semibold mb-2">Your Answer Response*</label>
                                    <textarea 
                                        name="answer_{{ $index }}" 
                                        required 
                                        rows="5" 
                                        class="form-control form-control-lg text-sm" 
                                        placeholder="Write your explanation here..."
                                        oninput="updateCharCount(this, 'char-count-{{ $index }}')"></textarea>
                                    
                                    <div class="d-flex justify-content-between mt-2 small text-muted">
                                        <span>Recommended length: at least 150 characters.</span>
                                        <span>Characters: <strong id="char-count-{{ $index }}" class="text-dark font-monospace">0</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                            <i class="fa fa-cogs me-2"></i> Submit and Evaluate with AI Analytics
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>

<script>
    function updateCharCount(textarea, counterId) {
        const count = textarea.value.length;
        const countEl = document.getElementById(counterId);
        countEl.innerText = count;
        
        if (count >= 150) {
            countEl.className = 'text-success font-monospace';
        } else {
            countEl.className = 'text-dark font-monospace';
        }
    }
</script>
@endsection
