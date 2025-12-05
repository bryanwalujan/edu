@extends('layouts.app')
@section('title', $discussion->title)

@section('content')
<div class="container py-4">

    <!-- Header Section -->
    <div class="mb-4 p-4 rounded-4 shadow-sm bg-primary text-white">
        <h2 class="fw-bold mb-2">{{ $discussion->title }}</h2>
        <p class="mb-0 opacity-75">
            <i class="bi bi-person-circle"></i> {{ $discussion->user->name }} · 
            {{ $discussion->created_at->diffForHumans() }}
        </p>
    </div>

    <!-- Discussion Content Card -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <p style="font-size: 1.05rem; line-height: 1.6;">
                {{ $discussion->content }}
            </p>
        </div>
    </div>

    <!-- Replies Header -->
    <div class="d-flex align-items-center mb-3">
        <h3 class="fw-bold mb-0">Replies</h3>
        <span class="ms-2 badge bg-primary px-3 py-2 rounded-pill shadow-sm">
            {{ $discussion->replies->count() }}
        </span>
    </div>

    <!-- Replies Section -->
    @forelse($discussion->replies as $reply)
    <div class="d-flex mb-3">
        <!-- Avatar -->
        <div 
            class="rounded-circle d-flex align-items-center justify-content-center text-white me-3 shadow-sm"
            style="width: 45px; height: 45px; background:#2f67ff; font-weight:700;">
            {{ strtoupper(substr($reply->user->name,0,1)) }}
        </div>

        <!-- Reply Bubble -->
        <div class="card shadow-sm border-0 flex-grow-1"
             style="border-radius: 14px; background:#f8faff;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold">{{ $reply->user->name }}</span>
                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                </div>
                <p class="mb-0" style="line-height: 1.6;">{{ $reply->content }}</p>
            </div>
        </div>
    </div>
    @empty

    <!-- Empty Replies -->
    <div class="text-center py-4">
        <img src="https://cdn-icons-png.flaticon.com/512/6598/6598519.png" width="120" class="mb-2 opacity-75">
        <h5 class="fw-bold">No Replies Yet</h5>
        <p class="text-muted">Mulai diskusi dengan memberikan balasan pertama.</p>
    </div>
    @endforelse

    <!-- Add Reply Section -->
    <div class="card border-0 shadow-sm mt-4" style="border-radius: 14px;">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3">Add Reply</h4>

            <form action="{{ route('discussions.reply', [$courseId, $discussion->id]) }}" method="POST">
                @csrf
                <textarea name="content" rows="4" required
                          class="form-control shadow-sm border-0 px-3 py-2"
                          style="border-radius: 12px;"
                          placeholder="Tulis balasan kamu dengan sopan dan jelas..."></textarea>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" 
                            class="btn btn-primary px-4 py-2"
                            style="border-radius: 10px;">
                        <i class="bi bi-send"></i> Post Reply
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="{{ route('discussions.index', $courseId) }}"
           class="btn btn-outline-primary px-4 py-2"
           style="border-radius: 10px;">
            <i class="bi bi-arrow-left"></i> Back to Discussions
        </a>
    </div>

</div>

@endsection
