@extends('layouts.main')

@section('content')
    <div class="space-y-6">
        <div class="space-y-3">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Submissions</h1>
                    <p class="text-slate-500">Lihat submission yang telah Anda kumpulkan dan nilai yang diberikan guru.</p>
                </div>
                <a href="{{ route('siswa.submissions.create') }}"
                    class="inline-flex items-center justify-center rounded bg-slate-800 px-4 py-2 text-white shadow-sm hover:bg-slate-700">
                    Submit Tugas
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-sm uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Assignment</th>
                        <th class="px-4 py-3">Course</th>
                        <th class="px-4 py-3">Nilai</th>
                        <th class="px-4 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($submissions as $submission)
                        <tr>
                            <td class="px-4 py-3">{{ $submission->assignment->title }}</td>
                            <td class="px-4 py-3">{{ $submission->assignment->course->name }}</td>
                            <td class="px-4 py-3">{{ $submission->score ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $submission->submitted_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection