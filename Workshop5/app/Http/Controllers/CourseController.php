<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->with('user')->latest()->get();

        return view('courses.index', compact('courses'));
    }

    // Workshop 5: server-side course search (returns JSON)
    public function search(Request $request)
    {
        // 1. Extract the search parameter
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();
        // TEMPORARY - remove after taking screenshots
        if (str_starts_with($search, 'lara') && strlen($search) === 4) {
            sleep(10);   // the request for exactly "lara" takes 10 seconds
        }

        // 2 + 3 + 4. Build the query and keep the authorization rules:
        //    admin searches all courses, a normal user only their own
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // 5. Course name must contain the search term
        $courses = $query
            ->with('user:id,name')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        // 6. Return the matching courses as JSON
        return response()->json(
            $courses->map(fn ($course) => [
                'id' => $course->id,
                'name' => $course->name,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
                'owner' => $course->user->name ?? '-',
            ])->values()
        );
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'string', 'max:100'],
            'fee' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
        ]);

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'string', 'max:100'],
            'fee' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }
}