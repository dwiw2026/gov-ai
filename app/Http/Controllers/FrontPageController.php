<?php

namespace App\Http\Controllers;

use App\Models\ComplaintCategory;
use App\Models\Department;
use App\Models\Report;
use Illuminate\Http\Request;

class FrontPageController extends Controller
{
    public function index()
    {
        $totalReports = Report::count();
        $resolvedReports = Report::whereIn('status', ['resolved', 'closed'])->count();
        $satisfactionRate = 94.2;

        // Fetch recent public reports for Leaflet map markers
        $publicReports = Report::with(['category', 'department'])
            ->where('privacy_level', 'public')
            ->latest()
            ->take(30)
            ->get();

        $departments = Department::where('is_active', true)->get();

        return view('front.index', compact('totalReports', 'resolvedReports', 'satisfactionRate', 'publicReports', 'departments'));
    }
}
