@extends('admin.layouts.app')

@section('title', 'Create Page')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.pages.index') }}" class="text-decoration-none small">
            <i class="fas fa-arrow-left me-1"></i> Back to pages
        </a>
        <h1 class="h3 mb-1 mt-2">Create Page</h1>
        <p class="text-muted mb-0 small">Add a new static page to your website.</p>
    </div>

    @include('admin.pages._form')
@endsection