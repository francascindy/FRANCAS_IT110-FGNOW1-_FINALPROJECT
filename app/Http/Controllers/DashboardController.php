<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the dashboard. Only the owner receives the portfolio totals.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => $request->user()->is_owner ? [
                'projects' => Project::count(),
                'messages' => ContactMessage::count(),
                'unread' => ContactMessage::whereNull('read_at')->count(),
            ] : null,
        ]);
    }
}
