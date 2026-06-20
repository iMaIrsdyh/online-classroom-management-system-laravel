<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NIM2411533018CourseController extends Controller
{
    protected function currentUser(): User
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        return $user;
    }

    public function index()
    {
        $user = $this->currentUser();

        if ($user->isAdmin()) {
            $courses = Course::query()->with('teacher')->get();
        } else {
            $courses = Course::query()->with('teacher')->whereTeacherId($user->id)->get();
        }

        return view('2411533018_courses.index', compact('courses'));
    }

    public function create()
    {
        $user = $this->currentUser();
        $teachers = [];

        if ($user->isAdmin()) {
            $teachers = User::query()->whereRole('guru')->get();
        }

        return view('2411533018_courses.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $user = $this->currentUser();

        $rules = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code',
            'description' => 'required|string',
        ];

        if ($user->isAdmin()) {
            $rules['teacher_id'] = 'required|exists:users,id';
        }

        $data = $request->validate($rules);

        Course::create([
            'teacher_id' => $user->isAdmin() ? $data['teacher_id'] : Auth::id(),
            'name' => $data['name'],
            'code' => $data['code'],
            'description' => $data['description'],
        ]);

        return redirect()->route($user->isAdmin() ? 'admin.courses.index' : 'guru.courses.index')
            ->with('success', 'Course berhasil dibuat.');
    }

    public function show(Course $course)
    {
        $this->authorizeCourse($course);

        return view('2411533018_courses.show', ['course' => $course->load('teacher')]);
    }

    public function edit(Course $course)
    {
        $this->authorizeCourse($course);

        $user = $this->currentUser();
        $teachers = [];

        if ($user->isAdmin()) {
            $teachers = User::query()->whereRole('guru')->get();
        }

        return view('2411533018_courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $user = $this->currentUser();

        $rules = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code,' . $course->id,
            'description' => 'required|string',
        ];

        if ($user->isAdmin()) {
            $rules['teacher_id'] = 'required|exists:users,id';
        }

        $data = $request->validate($rules);

        $course->update([
            'teacher_id' => $user->isAdmin() ? $data['teacher_id'] : $course->teacher_id,
            'name' => $data['name'],
            'code' => $data['code'],
            'description' => $data['description'],
        ]);

        return redirect()->route($user->isAdmin() ? 'admin.courses.index' : 'guru.courses.index')
            ->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeCourse($course);

        $course->delete();

        $user = $this->currentUser();

        return redirect()->route($user->isAdmin() ? 'admin.courses.index' : 'guru.courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }

    protected function authorizeCourse(Course $course): void
    {
        $user = $this->currentUser();

        if ($user->isGuru() && $course->teacher_id !== $user->id) {
            abort(403);
        }
    }
}
