@extends('layouts.install')
@section('content')
    <div class="inst-brand">
        <a class="inline-block" href="{{route('index')}}">
            <x-ui.logo height="38" class="text-gray-700 dark:text-white"/>
        </a>
    </div>

    <ol class="inst-stepper">
        <li class="inst-step is-active">
            <span class="inst-step-dot"><i class="bi bi-list-check"></i></span>
            <span class="inst-step-label">Requirements</span>
        </li>
        <li class="inst-step">
            <span class="inst-step-dot"><i class="bi bi-database"></i></span>
            <span class="inst-step-label">Database</span>
        </li>
        <li class="inst-step">
            <span class="inst-step-dot"><i class="bi bi-check2-circle"></i></span>
            <span class="inst-step-label">Complete</span>
        </li>
    </ol>

    <div class="inst-card">
        <div class="inst-head">
            <h3><i class="bi bi-cpu"></i> Installation</h3>
            <p>Please make sure the PHP extensions listed below are installed.</p>
        </div>
        <div class="inst-grid">
            @foreach ($requirement->extensions() as $label => $satisfied)
                <div class="inst-tile {{ $satisfied ? 'is-ok' : 'is-fail' }}">
                    <i class="bi {{ $satisfied ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>

        <div class="inst-head">
            <h3><i class="bi bi-folder2-open"></i> Permission</h3>
            <p>Please make sure you have set the correct permissions for the directories listed below.</p>
        </div>
        <div class="inst-grid">
            @foreach ($requirement->directories() as $label => $satisfied)
                <div class="inst-tile {{ $satisfied ? 'is-ok' : 'is-fail' }}">
                    <i class="bi {{ $satisfied ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>

        <div class="inst-actions">
            <a href="{{ $requirement->satisfied() ? route('install.config') : '#' }}"
               class="inst-btn {{ $requirement->satisfied() ? '' : 'is-disabled' }}"
               {{ $requirement->satisfied() ? '' : 'disabled' }}>
                Continue to Database <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
@endsection
