<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;

class ReportCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $reportCards = ReportCard::all();

        return view('report_card.index', compact('reportCards'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function generateReportCardFromTemplate(int $student_id)
    {
        $templatePath = Storage::path('public/templates/report_template.docx');
        $student = Student::find($student_id)->first();

        // Load the template instance
        $template = new TemplateProcessor($templatePath);

        // Replace placeholders with actual data
        $template->setValue('student_name', $student->user->name);
        $template->setValue('class_name', $student->class);
        $template->setValue('section', $student->section);
        $template->setValue('term', $student->reportCard->term);
        $template->setValue('grade', $student->reportCard->grade);
        $template->setValue('remarks', $student->reportCard->remarks);
        $template->setValue('date', Carbon::now()->toFormattedDateString());

        // Save the generated report card
        $outputPath = Storage::path('public/report_cards/report_card_'.$student->id.'.docx');
        $template->saveAs($outputPath);

        return back()->with('success', 'Report card generated successfully.');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
