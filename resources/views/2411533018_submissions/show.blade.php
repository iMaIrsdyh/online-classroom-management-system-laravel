@extends('layouts.main')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Detail Submission</h1>

        <div class="rounded border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-500">Siswa</h2>
                    <p class="mt-2">{{ $submission->student->name }}</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-500">Assignment</h2>
                    <p class="mt-2">{{ $submission->assignment->title }}</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-500">Course</h2>
                    <p class="mt-2">{{ $submission->assignment->course->name }}</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-500">Nilai</h2>
                    <p class="mt-2">{{ $submission->score ?? '-' }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h2 class="text-sm font-semibold text-slate-500">File</h2>
                <p class="mt-2">{{ $submission->file_path }}</p>
            </div>
        </div>
    </div>
@endsection