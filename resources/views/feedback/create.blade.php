@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Share Your Experience</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('feedback.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                    
                    <div class="mb-3">
                        <label>How would you rate our service?</label>
                        <div class="rating">
                            @for($i = 1; $i <= 5; $i++)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="rating" value="{{ $i }}" required>
                                <label class="form-check-label">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</label>
                            </div>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Service Experience</label>
                        <textarea name="service_experience" class="form-control" rows="3" 
                                  placeholder="Tell us about your experience with our services..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Additional Comments</label>
                        <textarea name="comments" class="form-control" rows="3" 
                                  placeholder="Any other comments or suggestions..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Feedback</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection