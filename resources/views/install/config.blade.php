@extends('layouts.install')
@section('page_width', 'is-narrow')
@section('content')
    <div class="inst-brand">
        <a class="inline-block" href="{{route('index')}}">
            <x-ui.logo height="38" class="text-gray-700 dark:text-white"/>
        </a>
    </div>

    <ol class="inst-stepper">
        <li class="inst-step is-done">
            <span class="inst-step-dot"><i class="bi bi-check-lg"></i></span>
            <span class="inst-step-label">Requirements</span>
        </li>
        <li class="inst-step is-active">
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
            <h3><i class="bi bi-database"></i> Database Configuration</h3>
        </div>

        @if (session()->has('error'))
            <div class="inst-alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ request()->session()->get('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('install.store') }}" class="form-horizontal">
            @csrf
            <div class="inst-field">
                <label class="inst-label" for="license_key"><i class="bi bi-key"></i> {{ __('License Key') }}</label>
                <div class="inst-input-group">
                    <i class="bi bi-award"></i>
                    <input id="license_key" class="inst-input" type="text" name="license_key"
                           value="{{ old('license_key')}}"
                           placeholder="{{__('License Key')}}"/>
                </div>
                <x-form.error :messages="$errors->get('license_key')" class="inst-error"/>
                <div class="inst-hint">Valid for codelug.com registered user. You can only write codester for codester user</div>
            </div>

            <div class="inst-field">
                <label class="inst-label" for="host"><i class="bi bi-hdd-network"></i> {{ __('Database Host') }}</label>
                <div class="inst-input-group">
                    <i class="bi bi-hdd-network"></i>
                    <input id="host" class="inst-input" type="text" name="host"
                           value="{{ old('host')}}"
                           required placeholder="{{__('Host')}}"/>
                </div>
                <x-form.error :messages="$errors->get('host')" class="inst-error"/>
            </div>

            <div class="inst-field">
                <label class="inst-label" for="port"><i class="bi bi-plug"></i> {{ __('Database Port') }}</label>
                <div class="inst-input-group">
                    <i class="bi bi-plug"></i>
                    <input id="port" class="inst-input" type="text" name="port"
                           value="{{ old('port') }}"
                           placeholder="{{__('Port')}}"/>
                </div>
                <x-form.error :messages="$errors->get('port')" class="inst-error"/>
            </div>

            <div class="inst-field">
                <label class="inst-label" for="name"><i class="bi bi-database-fill"></i> {{ __('Database Name') }}</label>
                <div class="inst-input-group">
                    <i class="bi bi-database-fill"></i>
                    <input id="name" class="inst-input" type="text" name="name"
                           value="{{ old('name')}}"
                           required placeholder="{{__('Name')}}"/>
                </div>
                <x-form.error :messages="$errors->get('name')" class="inst-error"/>
            </div>

            <div class="inst-field">
                <label class="inst-label" for="username"><i class="bi bi-person"></i> {{ __('Database Username') }}</label>
                <div class="inst-input-group">
                    <i class="bi bi-person"></i>
                    <input id="username" class="inst-input" type="text" name="username"
                           value="{{ old('username')}}"
                           required placeholder="{{__('Username')}}"/>
                </div>
                <x-form.error :messages="$errors->get('username')" class="inst-error"/>
            </div>

            <div class="inst-field">
                <label class="inst-label" for="password"><i class="bi bi-shield-lock"></i> {{ __('Database Password') }}</label>
                <div class="inst-input-group">
                    <i class="bi bi-shield-lock"></i>
                    <input id="password" class="inst-input" type="text" name="password"
                           value="{{ old('password') }}"
                           placeholder="{{__('Password')}}"/>
                </div>
                <x-form.error :messages="$errors->get('password')" class="inst-error"/>
            </div>

            <button type="submit" class="inst-btn">
                Install <i class="bi bi-arrow-right"></i>
            </button>
        </form>
    </div>
@endsection
