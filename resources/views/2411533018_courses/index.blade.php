@extends('layouts.main')

@section('content')
    <div class="space-y-6">
        <div class="space-y-3">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Courses</h1>
                    <p class="text-slate-500">Kelola course untuk admin atau course yang diampu untuk guru.</p>
                </div>
                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.courses.create' : 'guru.courses.create') }}"
                    class="inline-flex items-center justify-center rounded bg-slate-800 px-4 py-2 text-white shadow-sm hover:bg-slate-700">
                    Tambah Course
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-sm uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Guru</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($courses as $course)
                        <tr>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->code }}</td>
                            <td class="px-4 py-3">{{ $course->teacher->name }}</td>
                            <td class="px-4 py-3 space-x-2">
                                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.courses.show' : 'guru.courses.show', $course) }}"
                                    class="rounded bg-slate-500 px-3 py-2 text-white">Lihat</a>
                                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.courses.edit' : 'guru.courses.edit', $course) }}"
                                    class="rounded bg-amber-500 px-3 py-2 text-white">Edit</a>
                                <form
                                    action="{{ route(auth()->user()->isAdmin() ? 'admin.courses.destroy' : 'guru.courses.destroy', $course) }}"
                                    method="POST" class="inline" onsubmit="return confirm('Hapus course ini?');">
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