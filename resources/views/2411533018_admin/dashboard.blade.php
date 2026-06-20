@extends('layouts.main')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Dashboard Admin</h1>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-500">Total Guru</h2>
                <p class="mt-4 text-3xl font-bold">{{ $totalGuru }}</p>
            </div>
            <div class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-500">Total Siswa</h2>
                <p class="mt-4 text-3xl font-bold">{{ $totalSiswa }}</p>
            </div>
            <div class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-500">Total Course</h2>
                <p class="mt-4 text-3xl font-bold">{{ $totalCourse }}</p>
            </div>
            <div class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-500">Total Assignment</h2>
                <p class="mt-4 text-3xl font-bold">{{ $totalAssignment }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('admin.users.index') }}"
                class="block rounded border border-slate-200 bg-slate-900 px-6 py-6 text-white shadow-sm hover:bg-slate-800">
                <h2 class="text-lg font-semibold">Kelola Users</h2>
                <p class="mt-2 text-sm">Lihat semua siswa dan guru, tambah akun guru.</p>
            </a>
            <a href="{{ route('admin.courses.index') }}"
                class="block rounded border border-slate-200 bg-slate-900 px-6 py-6 text-white shadow-sm hover:bg-slate-800">
                <h2 class="text-lg font-semibold">Kelola Courses</h2>
                <p class="mt-2 text-sm">Buat, edit, atau hapus mata pelajaran.</p>
            </a>
            <a href="{{ route('admin.assignments.index') }}"
                class="block rounded border border-slate-200 bg-slate-900 px-6 py-6 text-white shadow-sm hover:bg-slate-800">
                <h2 class="text-lg font-semibold">Kelola Assignments</h2>
                <p class="mt-2 text-sm">Buat, edit, atau hapus tugas.</p>
            </a>
            <a href="{{ route('admin.submissions.index') }}"
                class="block rounded border border-slate-200 bg-slate-900 px-6 py-6 text-white shadow-sm hover:bg-slate-800">
                <h2 class="text-lg font-semibold">Lihat Submissions</h2>
                <p class="mt-2 text-sm">Lihat submission siswa dan beri nilai.</p>
            </a>
        </div>
    </div>
@endsection