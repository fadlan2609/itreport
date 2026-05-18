<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportsExport;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::orderBy('created_at', 'desc')->get();
        $stats = [
            'completed' => Report::where('status', 'Completed')->count(),
            'progress' => Report::where('status', 'In Progress')->count(),
            'pending' => Report::where('status', 'Pending')->count(),
            'total' => Report::count(),
        ];
        
        return view('index', compact('reports', 'stats'));
    }

    public function getReports()
    {
        $reports = Report::orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $reports]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required',
            'date' => 'required|date',
            'work_description' => 'required',
            'problem' => 'required',
            'department' => 'required',
            'status' => 'required',
            'note' => 'nullable'
        ]);

        $validated['report_no'] = Report::generateReportNo($request->department);
        
        $report = Report::create($validated);
        
        return response()->json(['success' => true, 'message' => 'Data saved', 'data' => $report]);
    }

    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        $validated = $request->validate([
            'work_description' => 'required',
            'problem' => 'required',
            'status' => 'required',
            'note' => 'nullable'
        ]);
        
        $report->update($validated);
        
        return response()->json(['success' => true, 'message' => 'Data updated']);
    }

    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();
        
        return response()->json(['success' => true, 'message' => 'Data deleted']);
    }

    public function exportExcel()
    {
        return Excel::download(new ReportsExport, 'Laporan_IT_BPRS_' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $reports = Report::orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('exports.pdf', compact('reports'));
        return $pdf->download('Laporan_IT_BPRS_' . date('Y-m-d') . '.pdf');
    }

    public function exportWord()
    {
        $reports = Report::orderBy('created_at', 'desc')->get();
        $html = view('exports.word', compact('reports'))->render();
        
        return response($html)
            ->header('Content-Type', 'application/msword')
            ->header('Content-Disposition', 'attachment; filename="Laporan_IT_BPRS_' . date('Y-m-d') . '.doc"');
    }
}