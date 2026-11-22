<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesMonth;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ResolvesMonth;

    public function index(Request $request): View
    {
        $user = $request->user();
        $showSplash = ! $request->session()->get('moneymate_dashboard_splash_seen', false);

        if ($showSplash) {
            $request->session()->put('moneymate_dashboard_splash_seen', true);
        }

        $month = $this->resolveMonth($request->query('month'));
        $totals = $user->totalsForMonth($month);

        $recent = $user->transactions()
            ->with('category')
            ->whereBetween('occurred_on', [
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ])
            ->latest('occurred_on')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'month' => $month,
            'totals' => $totals,
            'recent' => $recent,
            'trend' => $user->trend($month),
            'setting' => $user->setting(),
            'showSplash' => $showSplash,
            'splashMessage' => $request->session()->get('splash_message', 'Getting your workspace ready'),
        ]);
    }
}
