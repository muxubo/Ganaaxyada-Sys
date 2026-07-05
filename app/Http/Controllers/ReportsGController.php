<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place; 
use App\Models\Category;
use App\Models\Punishment;
use App\Models\Section; 
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsGController extends Controller
{
    // Kani waa function-ka furaya bogga oo kaliya, wax shuruud ah ma wado hadda
    public function index()
    {
        return view('reports.index');
    }

    // 1. Warbixinta Places
    public function generatePlacesReport(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $places = Place::whereBetween('created_at', [$start_date, $end_date])->get();
        $pdf = Pdf::loadView('reports.places.pdf_template', compact('places', 'start_date', 'end_date'));
        return $pdf->download('places_report_' . time() . '.pdf');
    }

    // 2. Warbixinta Category
    public function generateCategoryReport(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $categories = Category::whereBetween('created_at', [$start_date, $end_date])->get();
        $pdf = Pdf::loadView('reports.category.pdf_template', compact('categories', 'start_date', 'end_date'));
        return $pdf->download('category_report_' . time() . '.pdf');
    }

    // 3. Warbixinta Punishments
    public function generatePunishmentsReport(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $punishments = Punishment::whereBetween('created_at', [$start_date, $end_date])->get();
        $pdf = Pdf::loadView('reports.punishments.pdf_template', compact('punishments', 'start_date', 'end_date'));
        return $pdf->download('punishments_report_' . time() . '.pdf');
    }

    // 4. Warbixinta Sections
    public function generateSectionsReport(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $sections = Section::whereBetween('created_at', [$start_date, $end_date])->get();
        $pdf = Pdf::loadView('reports.sections.pdf_template', compact('sections', 'start_date', 'end_date'));
        return $pdf->download('sections_report_' . time() . '.pdf');
    }
}