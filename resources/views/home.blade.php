@extends('layouts.app')

@section('title', 'Home | Education Management')

@section('content')

<div class="space-y-12">

    <!-- Hero -->
    <section class="rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-16 text-white">
        <h1 class="text-4xl font-bold">
            Education Management System
        </h1>

        <p class="mt-4 max-w-2xl text-blue-100">
            A simple Laravel application for managing students and groups efficiently.
        </p>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('students.index') }}"
                class="rounded-lg bg-white px-5 py-3 font-medium text-blue-700 transition hover:bg-slate-100">
                Students
            </a>

            <a href="{{ route('groups.index') }}"
                class="rounded-lg border border-white px-5 py-3 font-medium transition hover:bg-white hover:text-blue-700">
                Groups
            </a>
        </div>
    </section>

    <!-- Features -->
    <section>
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-900">
                Features
            </h2>

            <p class="mt-2 text-slate-600">
                Manage your education system with these core features.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @if($features)
                @foreach ($features as $feature)
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 text-xl">
                        {{ strtoupper(substr($feature['title'], 0, 1)) }}
                    </div>

                    <h3 class="text-xl font-semibold text-slate-900">
                        {{ $feature['title'] }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        {{ $feature['description'] }}
                    </p>

                </div>
                @endforeach
            @else
                <div class="text-center">
                    <h1>Xususiyatlar mavjud emas aka</h1>
                </div>
            @endif

        </div>
    </section>

</div>

@endsection