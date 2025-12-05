@extends('layouts.app')

@section('title', 'New Discussion')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold text-primary mb-1">Start a New Discussion</h2>
        <p class="text-muted">Bagikan ide, pertanyaan, atau topik pembahasan untuk kelas ini.</p>
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0" style="border-radius: 14px;">
        <div class="card-body p-4">

            <form action="{{ route('discussions.store', $course->id) }}" method="POST">
                @csrf

                <!-- Title -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Discussion Title</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control border-0 shadow-sm px-3 py-2"
                        style="border-radius: 10px;"
                        placeholder="Contoh: Kritik Film, Pertanyaan Bab 2, atau ide lain..."
                        required>
                </div>

                <!-- Content -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea 
                        name="content" 
                        class="form-control border-0 shadow-sm px-3 py-2"
                        style="border-radius: 10px;"
                        rows="7"
                        placeholder="Tulis isi pembahasan di sini..."
                        required></textarea>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-3 mt-3">

                    <a href="{{ route('discussions.index', $course->id) }}" 
                       class="btn btn-light px-4"
                       style="border-radius: 10px; transition: 0.2s;">
                        Cancel
                    </a>

                    <button 
                        type="submit" 
                        class="btn btn-primary px-4"
                        style="border-radius: 10px; transition: 0.2s;">
                        <i class="bi bi-chat-dots"></i> Publish
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
@endsection
