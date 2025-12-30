@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow">
            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0"><i class="fas fa-info-circle me-2"></i>About MyBlog</h2>
            </div>
            <div class="card-body">
                <div class="row align-items-center mb-5">
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto"
                             style="width: 200px; height: 200px;">
                            <i class="fas fa-blog text-white" style="font-size: 5rem;"></i>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h3 class="mb-3">Welcome to MyBlog</h3>
                        <p class="lead">
                            A simple and elegant blogging platform built with Laravel, designed for writers
                            and content creators to share their thoughts with the world.
                        </p>
                        <p>
                            This platform was created as a learning project to demonstrate the power of
                            Laravel framework and modern web development practices.
                        </p>
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-12">
                        <h3 class="border-bottom pb-2 mb-4">Our Features</h3>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-edit text-white fa-2x"></i>
                                </div>
                                <h5>Easy Writing</h5>
                                <p class="text-muted">User-friendly editor for creating beautiful posts</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-users text-white fa-2x"></i>
                                </div>
                                <h5>Community</h5>
                                <p class="text-muted">Connect with readers and other writers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-shield-alt text-white fa-2x"></i>
                                </div>
                                <h5>Secure Platform</h5>
                                <p class="text-muted">Your data is safe with our security measures</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h3 class="border-bottom pb-2 mb-4">Technology Stack</h3>
                        <div class="row text-center">
                            <div class="col-md-3 col-6 mb-4">
                                <div class="p-3 border rounded">
                                    <i class="fab fa-laravel fa-3x text-danger mb-3"></i>
                                    <h6>Laravel 10</h6>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="p-3 border rounded">
                                    <i class="fab fa-bootstrap fa-3x text-purple mb-3"></i>
                                    <h6>Bootstrap 5</h6>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="p-3 border rounded">
                                    <i class="fab fa-js fa-3x text-warning mb-3"></i>
                                    <h6>JavaScript</h6>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="p-3 border rounded">
                                    <i class="fas fa-database fa-3x text-info mb-3"></i>
                                    <h6>MySQL</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('posts.create') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-plus-circle me-2"></i>Start Writing
                    </a>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-newspaper me-2"></i>Browse Posts
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
