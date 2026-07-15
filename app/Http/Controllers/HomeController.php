<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // aslida db dan malumotni oladi
        $features = [
            [
                'title' => 'Student Management',
                'description' => 'Create, update, and manage student records.',
                'icon' => 'users',
            ],
            [
                'title' => 'Group Management',
                'description' => 'Organize students into different groups.',
                'icon' => 'academic-cap',
            ],
            [
                'title' => 'Attendance Tracking',
                'description' => 'Monitor and manage student attendance.',
                'icon' => 'clipboard-document-check',
            ],
        ];

        return view('home', [
            'features' => $features,
        ]);
    }
}
