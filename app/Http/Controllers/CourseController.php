<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        // Admin sees all courses; regular users see only their own
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // Owner is determined by the authenticated user — user_id is NOT
        // accepted from the request. Created via the relationship.
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules($course)));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(?Course $course = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => [
                'required', 'string', 'max:20',
                Rule::unique('courses')->ignore($course?->id),
            ],
            'description' => 'nullable|string|max:1000',
            'credits' => 'required|integer|min:1|max:30',
        ];
    }

    public function search(Request $request)
    {
        $search = $request->input('search', '');
        $user   = $request->user();

        $query = $user->role === 'admin'        
            ? Course::query()
            : $user->courses();

        if (!empty($search)) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        return response()->json($query->latest()->get());
    }
}