<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    private array $features = [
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


    public function index()
    {
        return view('home', [
            'features' => $this->features,
        ]);
    }
}
