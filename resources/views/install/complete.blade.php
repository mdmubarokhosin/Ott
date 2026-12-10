@extends('layouts.install')
@section('page_width', 'is-narrow')
@section('content')

    <div class="inst-card">
        <div class="inst-hero">
            <div class="inst-hero-icon">
                <i class="bi bi-check-lg"></i>
            </div>
            <h3>{{__('Install completed')}}</h3>
            <p>{{__('Install completed successfully')}}</p>
        </div>

        <div class="inst-credentials">
            <div class="inst-credential">
                <i class="bi bi-envelope"></i>
                <div>
                    <span class="inst-credential-label">Email</span>
                    <span class="inst-credential-value">admin@admin.com</span>
                </div>
            </div>
            <div class="inst-credential">
                <i class="bi bi-shield-lock"></i>
                <div>
                    <span class="inst-credential-label">Password</span>
                    <span class="inst-credential-value">admin</span>
                </div>
            </div>
        </div>

        <a href="{{ route('index') }}" class="inst-btn">
            Go to Website <i class="bi bi-box-arrow-in-right"></i>
        </a>
    </div>
@endsection
