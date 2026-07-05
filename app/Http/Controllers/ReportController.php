<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Waxaan u qoray magacyadii aad iisoo sheegtay sxb
use App\Models\places; 
use App\Models\category;
use App\Models\punishments;
use App\Models\Sections; 

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // 1. Bogga guud ee warbixinnada laga arko
    public function reportView(){
        $offices = Sections::latest()->get();
        return view('reports.view', compact('offices'));
    }

    // 2. Warbixinta Places (Goobaha) oo PDF ah
    public function reportByForumPdf(Request $request){
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
        // Halkan waxaan ka dhigay places (xaraf yar iyo jamac)
        $report = places::whereBetween('created_at', [$start_date, $end_date])->get();

        if ($report->isEmpty()) {
            $notification = array(
                'toastr' => 'No data found for '.$start_date.' '.$end_date.'.',
                'alert-type' => 'warning'
            );
            return redirect()->back()->with($notification);
        }

        $pdf = Pdf::loadView('reports.by_forum', compact('report', 'start_date', 'end_date'))->setPaper('a4', 'landscape');
        return $pdf->stream('places_report.pdf');
    }

    // 3. Warbixinta Sections oo PDF ah
    public function reportBySectionPdf(Request $request){
        return $this->reportByForumPdf($request);
    }

    // 4. Wuxuu qabataa Route-ka: your.forum.report.pdf
    public function yourForumReportPdf(Request $request){
        return $this->reportByForumPdf($request);
    }

    // 5. Wuxuu qabataa Route-ka: your.section.report.pdf
    public function yourSectionReportPdf(Request $request){
        return $this->reportByForumPdf($request);
    }

    // 6. Warbixinta Places Bogga foomka
    public function placesReport(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        // Halkan waxaan ka dhigay places
        $report = places::whereBetween('created_at', [$start_date, $end_date])->get();

        return view('reports.places', compact('start_date', 'end_date', 'report'));
    }

    // 7. Warbixinta Category
    public function categoryReport(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        
        // Halkan waxaan ka dhigay category
        $report = category::whereBetween('created_at', [$start_date, $end_date])->get();

        return view('reports.category', compact('start_date', 'end_date', 'report'));
    }

    // 8. Warbixinta Punishments
    public function punishmentsReport(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        // Halkan waxaan ka dhigay punishments
        $report = punishments::whereBetween('created_at', [$start_date, $end_date])->get();

        return view('reports.punishments', compact('start_date', 'end_date', 'report'));
    }
}
