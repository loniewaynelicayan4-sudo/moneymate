<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddSavingsContributionRequest;
use App\Http\Requests\StoreSavingsGoalRequest;
use App\Http\Requests\UpdateSavingsGoalRequest;
use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SavingsGoalController extends Controller
{
    public function index(Request $request): View
    {
        return view('savings-goals.index', [
            'goals' => $request->user()->savingsGoals()->with('contributions')->get(),
            'setting' => $request->user()->setting(),
        ]);
    }

    public function create(): View
    {
        return view('savings-goals.create');
    }

    public function store(StoreSavingsGoalRequest $request): RedirectResponse
    {
        $request->user()->savingsGoals()->create($request->validated());

        return redirect()->route('savings-goals.index')->with('status', 'Savings goal created.');
    }

    public function show(SavingsGoal $savingsGoal): View
    {
        Gate::authorize('view', $savingsGoal);

        return view('savings-goals.show', [
            'goal' => $savingsGoal->load('contributions'),
            'setting' => $savingsGoal->user->setting(),
        ]);
    }

    public function edit(SavingsGoal $savingsGoal): View
    {
        Gate::authorize('update', $savingsGoal);

        return view('savings-goals.edit', ['goal' => $savingsGoal]);
    }

    public function update(UpdateSavingsGoalRequest $request, SavingsGoal $savingsGoal): RedirectResponse
    {
        Gate::authorize('update', $savingsGoal);

        $savingsGoal->update($request->validated());

        return redirect()->route('savings-goals.index')->with('status', 'Savings goal updated.');
    }

    public function destroy(SavingsGoal $savingsGoal): RedirectResponse
    {
        Gate::authorize('delete', $savingsGoal);

        $savingsGoal->delete();

        return redirect()->route('savings-goals.index')->with('status', 'Savings goal removed.');
    }

    public function contribute(AddSavingsContributionRequest $request, SavingsGoal $savingsGoal): RedirectResponse
    {
        Gate::authorize('update', $savingsGoal);

        $data = $request->validated();
        $savingsGoal->addContribution((float) $data['amount'], $data['note'] ?? null, $data['contributed_on']);

        return redirect()->route('savings-goals.show', $savingsGoal)->with('status', 'Contribution added.');
    }
}
