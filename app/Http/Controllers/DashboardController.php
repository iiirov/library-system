<?php

namespace App\Http\Controllers;

use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, StatsService $stats): View
    {
        $user = $request->user();

        if ($user->can('reports.view')) {
            return view('dashboard', ['isStaff' => true] + $stats->forStaff());
        }

        return view('dashboard', ['isStaff' => false] + $stats->forMember($user));
    }
}
