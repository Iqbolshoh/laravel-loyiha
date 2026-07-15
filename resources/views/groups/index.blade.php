@extends('layouts.app')

@section('title', 'Groups | Education Management')

@section('content')

<div class="space-y-8">

    <div>
        <h1 class="text-3xl font-bold text-slate-900">Groups</h1>
        <p class="mt-2 text-slate-600">
            Browse all available student groups.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

        @forelse ($groups as $group)

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-slate-900">
                    {{ $group['name'] }}
                </h2>

                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                    {{ $group['status'] }}
                </span>
            </div>

            <p class="mt-4 text-sm text-slate-600">
                {{ $group['description'] }}
            </p>

            <div class="mt-6 space-y-2 text-sm text-slate-700">
                <div class="flex justify-between">
                    <span>Teacher</span>
                    <strong>{{ $group['teacher'] }}</strong>
                </div>

                <div class="flex justify-between">
                    <span>Students</span>
                    <strong>{{ $group['students_count'] }}</strong>
                </div>
            </div>

            <a href="{{ url('/groups/'.$group['id']) }}"
                class="mt-6 inline-block rounded-lg bg-blue-600 px-4 py-2 text-white transition hover:bg-blue-700">
                View Details
            </a>

        </div>

        @empty

        <div class="col-span-full rounded-lg border border-dashed p-10 text-center text-slate-500">
            No groups found.
        </div>

        @endforelse

    </div>

</div>

@endsection