<?php

namespace App\Http\Controllers;

use App\Models\ReportCardTemplate;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'template_name' => 'required|string|max:255',
            'template_file' => 'required|mimes:doc,docx,odt,pdf|max:2048',
        ]);
        $file = $request->file('template_file');

        Storage::disk('public')->put('templates/'.$file->getClientOriginalName(), file_get_contents($file));
        $filePath = 'templates/'.$file->getClientOriginalName();
        // Save template info to database
        // Assuming ReportCardTemplate is a model
        ReportCardTemplate::create([
            'template_name' => $request->input('template_name'),
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Template uploaded successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
