@extends('layouts.main')

@section('content')
    <div class="space-y-6">
        <div class="space-y-3">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Assignments</h1>
                    <p class="text-slate-500">Kelola tugas untuk course yang tersedia dan berikan deadline.</p>
                </div>
                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.assignments.create' : 'guru.assignments.create') }}"
                    class="inline-flex items-center justify-center rounded bg-slate-800 px-4 py-2 text-white shadow-sm hover:bg-slate-700">
                    Tambah Assignment
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-sm uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Course</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($assignments as $assignment)
                        <tr>
                            <td class="px-4 py-3">{{ $assignment->title }}</td>
                            <td class="px-4 py-3">{{ $assignment->course->name }}</td>
                            <td class="px-4 py-3">{{ $assignment->due_date }}</td>
                            <td class="px-4 py-3 space-x-2">
                                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.assignments.show' : 'guru.assignments.show', $assignment) }}"
                                    class="rounded bg-slate-500 px-3 py-2 text-white">Lihat</a>
                                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.assignments.edit' : 'guru.assignments.edit', $assignment) }}"
                                    class="rounded bg-amber-500 px-3 py-2 text-white">Edit</a>
                                <form
                                    action="{{ route(auth()->user()->isAdmin() ? 'admin.assignments.destroy' : 'guru.assignments.destroy', $assignment) }}"
                                    method="POST" class="inline" onsubmit="return confirm('Hapus assignment ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-rose-600 px-3 py-2 text-white">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection