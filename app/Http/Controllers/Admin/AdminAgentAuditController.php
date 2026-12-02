<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentQueryLog;
use Illuminate\View\View;

class AdminAgentAuditController extends Controller
{
    public function index(): View
    {
        $outOfStockQueries = AgentQueryLog::where('out_of_stock_hit', true)
            ->latest()
            ->take(25)
            ->get();

        $recentLogs = AgentQueryLog::latest()->take(30)->get();

        return view('admin.agent-audit', compact('outOfStockQueries', 'recentLogs'));
    }
}
