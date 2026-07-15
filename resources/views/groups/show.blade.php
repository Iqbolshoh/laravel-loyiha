@extends('layouts.app')

@section('title', $group['name'].' | Education Management')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">

        <div class="bg-blue-600 px-8 py-8 text-white">
            <h1 class="text-3xl font-bold">
                {{ $group['name'] }}
            </h1>

            <p class="mt-2 text-blue-100">
                {{ $group['description'] }}
            </p>
        </div>

        <div class="grid gap-6 p-8 md:grid-cols-2">

            <div class="rounded-lg bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Teacher</p>
                <p class="mt-1 text-lg font-semibold">
                    {{ $group['teacher'] }}
                </p>
            </div>

            <div class="rounded-lg bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Students</p>
                <p class="mt-1 text-lg font-semibold">
                    {{ $group['students_count'] }}
                </p>
            </div>

            <div class="rounded-lg bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Status</p>
                <p class="mt-1 text-lg font-semibold">
                    {{ $group['status'] }}
                </p>
            </div>

            <div class="rounded-lg bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Created At</p>
                <p class="mt-1 text-lg font-semibold">
                    {{ $group['created_at'] }}
                </p>
            </div>

        </div>

        <div class="border-t px-8 py-6">
            <a href="{{ url('/groups') }}"
                class="inline-flex rounded-lg bg-slate-900 px-5 py-3 text-white transition hover:bg-slate-800">
                Back to Groups
            </a>
        </div>

    </div>

</div>

@endsection