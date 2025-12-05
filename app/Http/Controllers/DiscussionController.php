<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\DiscussionReply;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $discussions = Discussion::where('course_id', $courseId)
            ->with(['user', 'replies'])
            ->latest()
            ->get();
        
        return view('discussions.index', compact('course', 'discussions'));
    }

    public function create($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('discussions.create', compact('course'));
    }

    public function store(Request $request, $courseId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        Discussion::create([
            'course_id' => $courseId,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content']
        ]);

        return redirect()->route('discussions.index', $courseId)
            ->with('success', 'Discussion created successfully');
    }

    public function show($courseId, $id)
    {
        $discussion = Discussion::with(['user', 'replies.user'])->findOrFail($id);
        return view('discussions.show', compact('discussion', 'courseId'));
    }

    public function reply(Request $request, $courseId, $id)
    {
        $validated = $request->validate([
            'content' => 'required|string'
        ]);

        DiscussionReply::create([
            'discussion_id' => $id,
            'user_id' => Auth::id(),
            'content' => $validated['content']
        ]);

        return redirect()->route('discussions.show', [$courseId, $id])
            ->with('success', 'Reply posted successfully');
    }
}