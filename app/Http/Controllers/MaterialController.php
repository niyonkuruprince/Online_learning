<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    /**
     * Display a listing of all active materials for students.
     */
    public function index(): View
    {
        $materials = Material::with('course')
            ->active()
            ->latest()
            ->get();

        $courses = Course::has('materials')->get();

        return view('student.materials', compact('materials', 'courses'));
    }

    /**
     * Admin: Display a listing of all materials.
     */
    public function adminIndex(): View
    {
        $materials = Material::with('course')
            ->latest()
            ->paginate(15);

        return view('admin.materials.index', compact('materials'));
    }

    /**
     * Admin: Show the form for creating a new material.
     */
    public function create(): View
    {
        $courses = Course::orderBy('title')->get();
        return view('admin.materials.create', compact('courses'));
    }

    /**
     * Admin: Store a newly created material.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file_path' => ['nullable', 'string', 'max:2048'],
            'type' => ['required', 'string', 'in:pdf,video,link,document'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'author' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Material::create($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material "' . $validated['title'] . '" created successfully.');
    }

    /**
     * Admin: Show the form for editing a material.
     */
    public function edit(Material $material): View
    {
        $courses = Course::orderBy('title')->get();
        return view('admin.materials.edit', compact('material', 'courses'));
    }

    /**
     * Admin: Update the specified material.
     */
    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file_path' => ['nullable', 'string', 'max:2048'],
            'type' => ['required', 'string', 'in:pdf,video,link,document'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'author' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $material->update($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material "' . $material->title . '" updated successfully.');
    }

    /**
     * Admin: Remove the specified material.
     */
    public function destroy(Material $material): RedirectResponse
    {
        $title = $material->title;
        $material->delete();

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material "' . $title . '" deleted successfully.');
    }

    /**
     * Filter materials by course for students.
     */
    public function filterByCourse(Course $course): View
    {
        $materials = Material::with('course')
            ->where('course_id', $course->id)
            ->active()
            ->latest()
            ->get();

        $courses = Course::has('materials')->get();
        $selectedCourse = $course;

        return view('student.materials', compact('materials', 'courses', 'selectedCourse'));
    }
}
