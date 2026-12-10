<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Controllers\Concerns\ResolvesMonth;
use App\Http\Requests\StoreBudgetRequest;
use App\Http\Requests\UpdateBudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BudgetController extends Controller
{
    use ResolvesMonth;

    public function index(Request $request): View
    {
        $user = $request->user();
        $month = $this->resolveMonth($request->query('month'));

        $spending = $user->categoryTotalsForMonth($month)->keyBy('category_id');

        $rows = $user->budgets()
            ->with('category')
            ->whereDate('month', $month->toDateString())
            ->get()
            ->map(function (Budget $budget) use ($spending): array {
                $spent = (float) ($spending->get($budget->category_id)?->total ?? 0);
                $limit = (float) $budget->amount;
                $percent = $limit > 0 ? ($spent / $limit) * 100 : 0;

                return [
                    'budget' => $budget,
                    'spent' => $spent,
                    'remaining' => $limit - $spent,
                    'percent' => $percent,
                    'status' => $spent > $limit ? 'over' : ($percent >= 80 ? 'near' : 'on-track'),
                ];
            })
            ->sortByDesc('percent')
            ->values();

        return view('budgets.index', [
            'month' => $month,
            'rows' => $rows,
            'setting' => $user->setting(),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $month = $this->resolveMonth($request->query('month'));
        $budgetedCategoryIds = $user->budgets()
            ->whereDate('month', $month->toDateString())
            ->pluck('category_id');

        return view('budgets.create', [
            'month' => $month,
            'budget' => new Budget(['month' => $month]),
            'categories' => $this->expenseCategories($user, $budgetedCategoryIds->all()),
            'setting' => $user->setting(),
        ]);
    }

    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        $request->user()->budgets()->create($request->validated());

        return redirect()
            ->route('budgets.index', ['month' => substr($request->validated('month'), 0, 7)])
            ->with('status', 'Budget created.');
    }

    public function edit(Request $request, Budget $budget): View
    {
        Gate::authorize('update', $budget);

        $user = $request->user();
        $budgetedCategoryIds = $user->budgets()
            ->whereDate('month', $budget->month->toDateString())
            ->where('id', '!=', $budget->id)
            ->pluck('category_id');

        $categories = $this->expenseCategories($user, $budgetedCategoryIds->all());

        if ($budget->category !== null && ! $categories->contains('id', $budget->category_id)) {
            $categories->push($budget->category);
        }

        return view('budgets.edit', [
            'budget' => $budget,
            'month' => $budget->month,
            'categories' => $categories,
            'setting' => $user->setting(),
        ]);
    }

    public function update(UpdateBudgetRequest $request, Budget $budget): RedirectResponse
    {
        Gate::authorize('update', $budget);

        $budget->update($request->validated());

        return redirect()
            ->route('budgets.index', ['month' => substr($budget->month->format('Y-m-d'), 0, 7)])
            ->with('status', 'Budget updated.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        Gate::authorize('delete', $budget);

        $month = $budget->month->format('Y-m');
        $budget->delete();

        return redirect()
            ->route('budgets.index', ['month' => $month])
            ->with('status', 'Budget removed.');
    }

    /**
     * @param  array<int, int>  $excludeIds
     * @return EloquentCollection<int, Category>
     */
    private function expenseCategories(User $user, array $excludeIds = []): EloquentCollection
    {
        return Category::query()
            ->availableTo($user)
            ->where('type', TransactionType::Expense->value)
            ->whereNull('deleted_at')
            ->when($excludeIds !== [], fn ($query) => $query->whereNotIn('id', $excludeIds))
            ->orderBy('name')
            ->get();
    }
}
