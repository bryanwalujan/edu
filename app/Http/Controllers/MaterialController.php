<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Course;
use App\Models\MaterialProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $materials = Material::where('course_id', $courseId)
            ->orderBy('order_number')
            ->get();
        
        return view('materials.index', compact('course', 'materials'));
    }

    public function create($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('materials.create', compact('course'));
    }

    public function store(Request $request, $courseId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:document,video,presentation,link',
            'file' => 'nullable|file|max:10240'
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materials', 'public');
        }

        Material::create([
            'course_id' => $courseId,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'type' => $validated['type'],
            'file_path' => $filePath,
            'order_number' => Material::where('course_id', $courseId)->max('order_number') + 1
        ]);

        return redirect()->route('materials.index', $courseId)->with('success', 'Material created successfully');
    }

    public function show($courseId, $id)
    {
        $material = Material::findOrFail($id);
        
        // Track progress
        MaterialProgress::updateOrCreate(
            [
                'material_id' => $id,
                'student_id' => Auth::id()
            ],
            [
                'is_completed' => true,
                'completed_at' => now()
            ]
        );

        return view('materials.show', compact('material'));
    }

    public function destroy($courseId, $id)
    {
        $material = Material::findOrFail($id);
        
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }
        
        $material->delete();

        return redirect()->route('materials.index', $courseId)->with('success', 'Material deleted successfully');
    }
}