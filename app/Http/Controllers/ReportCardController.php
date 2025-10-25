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
        return 'yes';
    }

    /**
     * Show the form for creating a new resource.
     */
    public function generateReportCardFromTemplate($student_id)
    {
        $templatePath = Storage::disk('public')->path('templates/report-card-template.docx');

        // dd($student_id);
        // exit;
        $student = Student::with(['reportCards', 'subjects'])->find($student_id);

        // dd($student);
        // exit;

        // validate if the template exists
        if (! file_exists($templatePath)) {
            return back()->with('alert', 'Template file not found !');
        }

        // Load the template instance
        $template = new TemplateProcessor($templatePath);

        // Handle multiple subjects
        if ($student->subjects && $student->subjects->count() > 0) {
            $template->cloneRow('subject', $student->subjects->count());

            foreach ($student->subjects as $index => $subject) {
                $row = $index + 1;

                $template->setValue("subject#{$row}", $subject->name ?? '');
                $template->setValue("term#{$row}", $student->reportCards->value('term'));
                $template->setValue("grade#{$row}", $student->reportCards->value('grade'));
                $template->setValue("remarks#{$row}", $student->reportCards->value('remarks'));
            }

            // Replace placeholders with actual data
            $template->setValue('student_name', $student->user->name);
            $template->setValue('class_name', $student->class);
            $template->setValue('section', $student->section);
            $template->cloneBlock('section_block', 1, true, true);
        } else {
            // If no subjects, set default values or leave blank
            $template->setValue('subject', 'N/A');
            $template->setValue('term', $student->reportCards->value('term') ?? 'N/A');
            $template->setValue('grade', $student->reportCards->value('grade') ?? 'N/A');
            $template->setValue('remarks', $student->reportCards->value('remarks') ?? 'N/A');

            // Replace placeholders with actual data
            $template->setValue('student_name', $student->user->name);
            $template->setValue('class_name', $student->class);
            $template->deleteBlock('section_block'); // Optionally remove section block if no subjects
        }
        //
        $template->setValue('date', Carbon::now()->toFormattedDateString());

        // Ensure the report_cards directory exists
        $this->ensureDirectoryExists('report_cards');

        // Save the generated report card
        $outputPath = Storage::disk('public')->path('report_cards/report_card_'.$student->id.'.docx');
        $template->saveAs($outputPath);

        return back()->with('success', 'Report card generated successfully.');

    }

    public function ensureDirectoryExists($path)
    {
        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->makeDirectory($path, 0755, true);
        }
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
