<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor; // Pastikan ini ada
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VisitorsExport;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Ambil 10 data pengunjung terakhir yang memiliki foto
        $recentVisitors = Visitor::whereNotNull('photo_path')
                                ->orderBy('created_at', 'desc')
                                ->limit(10)
                                ->get();

        // Arahkan ke view 'dashboard.index' dan kirim datanya
        return view('dashboard.index', compact('recentVisitors'));
    }

    public function export()
{
    return Excel::download(new VisitorsExport, 'rekap-pengunjung-photobooth-'.date('F-Y').'.xlsx');
}
}
