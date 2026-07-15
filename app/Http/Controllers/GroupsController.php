<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupsController extends Controller
{
    private array $groups = [
        [
            'id' => 1,
            'name' => 'SE-101',
            'description' => 'Software Engineering first-year students.',
            'teacher' => 'John Smith',
            'students_count' => 25,
            'status' => 'Active',
            'created_at' => '2026-01-15',
        ],
        [
            'id' => 2,
            'name' => 'SE-102',
            'description' => 'Software Engineering second-year students.',
            'teacher' => 'Emily Johnson',
            'students_count' => 30,
            'status' => 'Active',
            'created_at' => '2026-02-10',
        ],
        [
            'id' => 3,
            'name' => 'SE-103',
            'description' => 'Software Engineering third-year students.',
            'teacher' => 'Michael Brown',
            'students_count' => 22,
            'status' => 'Inactive',
            'created_at' => '2026-03-05',
        ],
    ];

    public function index()
    {
        return view('groups.index', [
            'groups' => $this->groups,
        ]);
    }


    public function show(int $id)
    {
        $group = collect($this->groups)->firstWhere('id', $id);

        return view('groups.show', [
            'group' => $group,
        ]);
    }
}
