@extends('backend.layouts.auth')

@section('content')
    <form id="formAuthentication" class="mb-6"
        action="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/horizontal-menu-template/index.html"
        method="GET">
        <div class="mb-6 form-control-validation">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="email" name="username"
                placeholder="Enter your username" autofocus />
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-password-toggle form-control-validation">
            <label class="form-label" for="password">Password</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
            </div>
        </div>
        <div class="my-7">
            <div class="d-flex justify-content-between">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember_me" />
                    <label class="form-check-label" for="remember-me">{{ tr('remember_me') }}</label>
                </div>
                {{-- <a href="auth-forgot-password-cover.html">
                        <p class="mb-0">Forgot Password?</p>
                    </a> --}}
            </div>
        </div>
        <button class="btn btn-primary d-grid w-100">{{ tr('Sign in') }}</button>
    </form>
@endsection
