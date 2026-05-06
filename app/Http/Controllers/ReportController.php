<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
{
    $query = Report::query();

    if (auth()->user()->role !== 'admin') {
        $query->where('user_id', auth()->id());
    }

    if ($request->date) {
        $query->whereDate('created_at', $request->date);
    }

    if ($request->search) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $reports = $query->latest()->get();

    $totalReports = Report::count();
    $approved = Report::where('status', 'approved')->count();
    $pending = Report::where('status', 'pending')->count();

    return view('reports.index', compact('reports','totalReports','approved','pending'));
}

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $path = null;

        if ($request->hasFile('video')) {
            $path = $request->file('video')->store('videos', 'public');
        }

        Report::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'video_path' => $path,
        ]);

        return redirect()->route('reports.index');
    }

    public function updateStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->status = $request->status;
        $report->save();

        return back();
    }
}
