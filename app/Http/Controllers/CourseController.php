<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = [
            [
                'code' => 'WEBDEV3',
                'title' => 'Web Framework Laravel Development',
                'units' => 5,
            ],
            [
                'code' => 'DBMS2',
                'title' => 'Advanced Database Systems',
                'units' => 3,
            ],
            [
                'code' => 'SE1',
                'title' => 'Software Engineering 1',
                'units' => 3,
            ],
        ];

        return view('courses.index', [
            'courses' => $courses,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return 'store() — coming later';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $course)
    {
        $courses = [
            'WEBDEV3' => [
                'title' => 'Web Framework Laravel Development',
                'units' => 5,
            ],

            'DBMS2' => [
                'title' => 'Advanced Database Systems',
                'units' => 3,
            ],

            'SE1' => [
                'title' => 'Software Engineering 1',
                'units' => 3,
            ],
        ];

        abort_unless(isset($courses[$course]), 404);

        return view('courses.show', [
            'code' => $course,
            'title' => $courses[$course]['title'],
            'units' => $courses[$course]['units'],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $course)
    {
        return 'edit() — coming later';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $course)
    {
        return 'update() — coming later';
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $course)
    {
        return 'destroy() — coming later';
    }
}