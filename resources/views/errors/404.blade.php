@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="row justify-content-center mt-5">
            <div class="col-lg-7 col-md-9">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body py-5">
                        <h1 class="display-4 fw-bold mb-2">404</h1>
                        <h5 class="mb-3">Page Not Found</h5>
                        <p class="text-muted mb-4">
                            The URL you entered is not valid or the page has been moved.
                        </p>

                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            @auth
                                <a href="{{ route('index') }}" class="btn btn-primary btn-sm">Go To Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Go To Login</a>
                            @endauth
                            <button type="button" class="btn btn-light border btn-sm" onclick="history.back()">Go Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
