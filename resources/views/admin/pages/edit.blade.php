@extends('admin.layouts.app')

@section('title', 'Edit Page')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.pages.index') }}" class="text-decoration-none small">
            <i class="fas fa-arrow-left me-1"></i> Back to pages
        </a>
        <h1 class="h3 mb-1 mt-2">Edit Page: <span class="text-muted">{{ $en?->title ?? '—' }}</span></h1>
    </div>

    @include('admin.pages._form')
@endsection