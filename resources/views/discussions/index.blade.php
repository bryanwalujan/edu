@extends('layouts.app')
@section('title', 'Discussions')
@section('content')

<div class="container py-4">

    <!-- Header -->
    <div class="p-4 rounded-4 shadow-sm mb-4 bg-primary text-white">
        <h2 class="fw-bold mb-1"><i class="bi bi-chat-left-text"></i> Discussions</h2>
        <p class="mb-0 opacity-75">Course: {{ $course->name }}</p>

        <a href="{{ route('discussions.create', $course->id) }}"
           class="btn btn-light text-primary fw-semibold px-4 mt-3 rounded-pill shadow">
            <i class="bi bi-plus-circle"></i> Start New Discussion
        </a>
    </div>

    <!-- Discussion List -->
    @forelse($discussions as $discussion)
    <div class="card border-0 shadow-sm rounded-4 mb-3 discussion-wrapper bg-white">

        <a href="{{ route('discussions.show', [$course->id, $discussion->id]) }}"
           class="text-decoration-none text-dark">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between">
                    <h4 class="fw-bold mb-1 title-hover">
                        {{ $discussion->title }}
                    </h4>

                    <small class="text-muted">
                        <i class="bi bi-clock"></i> {{ $discussion->created_at->diffForHumans() }}
                    </small>
                </div>

                <p class="text-muted mt-2" style="font-size: 0.95rem;">
                    {{ Str::limit($discussion->content, 150) }}
                </p>

                <div class="d-flex justify-content-between align-items-center mt-4">

                    <!-- Avatar + Name -->
                    <div class="d-flex align-items-center">
                        <div class="user-avatar shadow-sm me-3">
                            {{ strtoupper(substr($discussion->user->name, 0, 1)) }}
                        </div>
                        <span class="fw-semibold">{{ $discussion->user->name }}</span>
                    </div>

                    <!-- Replies -->
                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-chat-left-text"></i>
                        {{ $discussion->replies->count() }} Replies
                    </span>
                </div>

            </div>
        </a>
    </div>

    @empty

    <!-- Empty State -->
    <div class="text-center py-5">
        <img src="https://cdn-icons-png.flaticon.com/512/6598/6598519.png"
             width="130" class="mb-3 opacity-75">

        <h3 class="fw-bold">No Discussions Yet</h3>
        <p class="text-muted">Be the first to start a discussion for this course.</p>

        <a href="{{ route('discussions.create', $course->id) }}"
           class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
            <i class="bi bi-plus-circle"></i> Create Discussion
        </a>
    </div>

    @endforelse
</div>

<!-- BLUE THEME Styles -->
<style>
    /* Avatar Circle */
    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #0d6efd; /* blue */
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
    }

    /* Card Hover */
    .discussion-wrapper {
        transition: 0.25s ease-in-out;
        border-left: 6px solid transparent;
    }

    .discussion-wrapper:hover {
        transform: translateY(-4px);
        border-left: 6px solid #0d6efd; /* blue */
        background: #f1f6ff;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.08);
    }

    .title-hover {
        transition: 0.2s ease;
    }

    .discussion-wrapper:hover .title-hover {
        color: #0d6efd; /* blue */
    }
</style>

@endsection
