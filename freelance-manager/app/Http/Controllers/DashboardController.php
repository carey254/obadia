<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\IncomeHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $currentMonth = $request->get('month', now()->month);
        $currentYear = now()->year;
        
        // Get current month's data
        $monthStart = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $monthEnd = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();
        
        // Get tasks for current month
        $tasks = Task::where('user_id', auth()->id())
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        // Get budgets for current month
        $budgets = Budget::where('user_id', auth()->id())
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->get();

        // Get expenses for current month
        $expenses = \App\Models\Expense::where('user_id', auth()->id())
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();
        
        // Calculate ALL-TIME totals (from all months, not just current month)
        // Total Income: Use income_history (preserves data even if tasks deleted) + current paid tasks
        // Avoid double counting: only count paid tasks that aren't in income_history
        $incomeFromHistory = IncomeHistory::where('user_id', auth()->id())->sum('amount');
        $incomeFromTasks = Task::where('user_id', auth()->id())
            ->where('status', 'paid')
            ->sum('amount');
        
        // Total income is the maximum (history might have deleted tasks, tasks have current)
        // In practice, we use both but should avoid double counting
        // For now, use income_history as primary source (more reliable)
        $totalIncome = $incomeFromHistory > 0 ? $incomeFromHistory : $incomeFromTasks;
        
        // If both exist, use the larger value (history includes deleted tasks)
        if ($incomeFromHistory > 0 && $incomeFromTasks > 0) {
            $totalIncome = max($incomeFromHistory, $incomeFromTasks);
        }
        
        // Pending Payments: ALL unpaid/pending tasks from ALL months
        $pendingPayments = Task::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'unpaid'])
            ->sum('amount');
        
        // Total Expenses: ALL expenses from ALL months
        $totalExpenses = \App\Models\Expense::where('user_id', auth()->id())
            ->sum('amount');
        
        // Current month totals (for monthly breakdown) - Selected month
        $currentMonthIncome = $tasks->where('status', 'paid')->sum('amount');
        $currentMonthPending = $tasks->whereIn('status', ['pending', 'unpaid'])->sum('amount');
        $currentMonthExpenses = $expenses->sum('amount');
        $currentMonthBalance = $currentMonthIncome - $currentMonthExpenses;
        
        // Get month name
        $monthName = Carbon::create($currentYear, $currentMonth, 1)->format('F Y');
        
        // Quick Stats (This Week & This Month)
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        
        $quickStats = [
            'this_week' => [
                'income' => Task::where('user_id', auth()->id())
                    ->where('status', 'paid')
                    ->whereBetween('date', [$weekStart, $weekEnd])
                    ->sum('amount'),
                'expenses' => Expense::where('user_id', auth()->id())
                    ->whereBetween('date', [$weekStart, $weekEnd])
                    ->sum('amount'),
                'tasks' => Task::where('user_id', auth()->id())
                    ->whereBetween('date', [$weekStart, $weekEnd])
                    ->count(),
            ],
            'this_month' => [
                'income' => Task::where('user_id', auth()->id())
                    ->where('status', 'paid')
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->sum('amount'),
                'expenses' => Expense::where('user_id', auth()->id())
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->sum('amount'),
                'tasks' => Task::where('user_id', auth()->id())
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->count(),
                'pending' => Task::where('user_id', auth()->id())
                    ->whereIn('status', ['pending', 'unpaid'])
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->sum('amount'),
            ]
        ];
        
        // Budget data (current month)
        $totalBudgeted = $budgets->sum('budgeted_amount');
        $totalActualSpent = $budgets->sum('actual_amount');
        $budgetVariance = $totalBudgeted - $totalActualSpent;
        
        // Balance: Total Income - Total Expenses (all-time)
        $balance = $totalIncome - $totalExpenses;
        $actualBalance = $totalIncome - $totalActualSpent - $totalExpenses;
        
        // Calculate monthly growth (compare with previous month)
        $prevMonth = date('Y-m', strtotime($currentMonth . '-01 -1 month'));
        $prevMonthParts = explode('-', $prevMonth);
        $prevTasks = Task::where('user_id', auth()->id())
            ->whereYear('date', $prevMonthParts[0])
            ->whereMonth('date', $prevMonthParts[1])
            ->get();
        
        $prevMonthIncome = $prevTasks->where('status', 'paid')->sum('amount');
        $incomeGrowth = $prevMonthIncome > 0 ? (($totalIncome - $prevMonthIncome) / $prevMonthIncome) * 100 : 0;

        // Get employer breakdown with detailed analytics
        $employerAnalytics = [];
        $employers = ['MACFLEX', 'JUJA', 'MERU'];
        foreach ($employers as $employer) {
            $employerTasks = $tasks->where('employer', $employer);
            $employerPrevTasks = $prevTasks->where('employer', $employer);
            
            $currentIncome = $employerTasks->where('status', 'paid')->sum('amount');
            $prevIncome = $employerPrevTasks->where('status', 'paid')->sum('amount');
            $growth = $prevIncome > 0 ? (($currentIncome - $prevIncome) / $prevIncome) * 100 : 0;
            
            $employerAnalytics[$employer] = [
                'income' => $currentIncome,
                'pending' => $employerTasks->where('status', 'pending')->sum('amount'),
                'tasks_count' => $employerTasks->count(),
                'pages_count' => $employerTasks->sum('pages'),
                'avg_rate' => $employerTasks->avg('rate') ?? 0,
                'growth' => $growth,
                'last_task_date' => $employerTasks->max('date')
            ];
        }

        // Create employer income data for charts
        $employerIncome = collect($employers)->map(function($employer) use ($employerAnalytics) {
            return (object) [
                'employer' => $employer,
                'total' => $employerAnalytics[$employer]['income'] ?? 0
            ];
        });

        // Get recent activities (tasks, budgets, expenses)
        $recentTasks = $tasks->take(5);
        $recentBudgets = $budgets->sortByDesc('updated_at')->take(3);
        $recentExpenses = $expenses->sortByDesc('date')->take(5);
        
        // Expense categories breakdown
        $expenseCategories = $expenses->groupBy('category')->map(function($categoryExpenses) {
            return [
                'total' => $categoryExpenses->sum('amount'),
                'count' => $categoryExpenses->count(),
                'necessary' => $categoryExpenses->where('necessary', 'Yes')->sum('amount'),
                'optional' => $categoryExpenses->where('necessary', 'No')->sum('amount')
            ];
        });
        
        // Performance metrics
        $metrics = [
            'total_tasks_this_month' => $tasks->count(),
            'total_pages_this_month' => $tasks->sum('pages'),
            'average_task_value' => $tasks->count() > 0 ? $tasks->avg('amount') : 0,
            'completion_rate' => $tasks->count() > 0 ? ($tasks->where('status', 'paid')->count() / $tasks->count()) * 100 : 0,
            'budget_adherence' => $totalBudgeted > 0 ? (($totalBudgeted - $totalActualSpent) / $totalBudgeted) * 100 : 0,
            'income_target_progress' => 50000, // You can make this configurable
            'days_in_month' => date('t', strtotime($currentMonth . '-01')),
            'current_day' => date('j'),
        ];
        
        // Calculate daily average and projections (based on current month, not all-time)
        $daysElapsed = $currentYear == date('Y') && $currentMonth == date('n') ? date('j') : $metrics['days_in_month'];
        $metrics['daily_average'] = $daysElapsed > 0 ? $currentMonthIncome / $daysElapsed : 0;
        $metrics['projected_monthly'] = $metrics['daily_average'] * $metrics['days_in_month'];
        
        // Chart data for frontend
        $chartData = [
            'employer_income' => array_values(array_map(fn($emp) => $emp['income'], $employerAnalytics)),
            'employer_labels' => $employers,
            'budget_categories' => $budgets->groupBy('category')->map(fn($group) => $group->sum('budgeted_amount'))->toArray(),
            'monthly_trend' => $this->getMonthlyTrend(auth()->id(), 6), // Last 6 months
        ];

        return view('dashboard', compact(
            'totalIncome',
            'totalActualSpent',
            'totalExpenses',
            'actualBalance',
            'balance',
            'pendingPayments',
            'totalBudgeted',
            'budgetVariance',
            'budgets',
            'expenses',
            'recentExpenses',
            'expenseCategories',
            'employerIncome',
            'employerAnalytics',
            'recentTasks',
            'recentBudgets',
            'currentMonth',
            'currentYear',
            'metrics',
            'chartData',
            'incomeGrowth',
            'currentMonthIncome',
            'currentMonthPending',
            'currentMonthExpenses',
            'currentMonthBalance',
            'monthName',
            'quickStats'
        ));
    }
    
    public function getDashboardData(Request $request)
    {
        $user = auth()->user();
        $currentMonth = $request->get('month', now()->format('Y-m'));
        $monthParts = explode('-', $currentMonth);
        $year = $monthParts[0];
        $month = $monthParts[1];

        $tasks = Task::where('user_id', $user->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $budgets = Budget::where('user_id', $user->id)
            ->where('year', $year)
            ->where('month', $month)
            ->get();

        $currentYear = now()->year;
        
        $monthStart = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $monthEnd = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();
        
        $data = [
            // All-time totals
            'totalIncome' => Task::where('user_id', auth()->id())
                ->where('status', 'paid')
                ->sum('amount'), // All-time income
            'pendingPayments' => Task::where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'unpaid'])
                ->sum('amount'), // All-time pending
            'totalExpenses' => Expense::where('user_id', auth()->id())
                ->sum('amount'), // All-time expenses
            'employerIncome' => Task::where('user_id', auth()->id())
                ->where('status', 'paid')
                ->selectRaw('employer, SUM(amount) as total')
                ->groupBy('employer')
                ->get(), // All-time by employer
            'budgetData' => Budget::where('user_id', auth()->id())
                ->where('month', $month)
                ->where('year', $year)
                ->get()
        ];
        
        // Balance: All-time income - All-time expenses
        $data['balance'] = $data['totalIncome'] - $data['totalExpenses'];
        
        return response()->json($data);
    }

    /**
     * Get monthly trend data for analytics
     */
    private function getMonthlyTrend($userId, $months = 6)
    {
        $trendData = [];
        $currentDate = now();
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = $currentDate->copy()->subMonths($i);
            $year = $date->year;
            $month = $date->month;
            
            $monthlyIncome = Task::where('user_id', $userId)
                ->where('status', 'paid')
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->sum('amount');
                
            $monthlyExpenses = Budget::where('user_id', $userId)
                ->where('year', $year)
                ->where('month', $month)
                ->sum('actual_amount');
            
            $trendData[] = [
                'month' => $date->format('M Y'),
                'income' => $monthlyIncome,
                'expenses' => $monthlyExpenses,
                'balance' => $monthlyIncome - $monthlyExpenses
            ];
        }
        
        return $trendData;
    }
}
