<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\IncomeHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    // List all tasks with filtering
    public function index(Request $request)
    {
        $currentMonth = $request->get('month', now()->month); // Default to current month
        $currentYear = $request->get('year', now()->year);
        $employerFilter = $request->get('employer');
        $statusFilter = $request->get('status');
        $showAll = $request->get('show_all', false); // Default to current month view
        $dueOnly = $request->get('due_only', false); // Filter for tasks with approaching/past deadlines
        $search = $request->get('search'); // Search query
        
        // Get current month date range
        $monthStart = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $monthEnd = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();
        
        // Build query - show current month tasks + due tasks by default
        $query = Task::where('user_id', auth()->id());
        
        // If showing all tasks, don't filter
        if ($showAll) {
            // Show all tasks - no date filter
        } elseif ($dueOnly) {
            // If dueOnly filter is active, only show due tasks
            $query->whereNotNull('deadline')
                  ->where('deadline', '<=', Carbon::now()->addDays(7))
                  ->where('status', '!=', 'paid');
        } else {
            // Default: Show current month tasks OR due tasks (from any month)
            $query->where(function($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('date', [$monthStart, $monthEnd])
                  ->orWhere(function($subQ) {
                      // Include due tasks even if not in current month
                      $subQ->whereNotNull('deadline')
                           ->where('deadline', '<=', Carbon::now()->addDays(7))
                           ->where('status', '!=', 'paid');
                  });
            });
        }
            
        // Apply employer filter
        if ($employerFilter) {
            $query->where('employer', $employerFilter);
        }
        
        // Apply status filter
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        
        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('task_description', 'like', '%' . $search . '%')
                  ->orWhere('employer', 'like', '%' . $search . '%')
                  ->orWhere('notes', 'like', '%' . $search . '%');
            });
        }
        
        $query->orderBy('date', 'desc');
        
        // Performance: Use pagination for large datasets (optional, can be enabled later)
        // For now, keep get() for compatibility with existing view
        $tasks = $query->get();
        
        // Calculate summaries by employer (from current month tasks for accurate totals)
        $currentMonthTasks = Task::where('user_id', auth()->id())
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();
        
        $employerSummaries = [
            'MACFLEX' => [
                'total_income' => 0,
                'pending_amount' => 0,
                'total_pages' => 0,
                'task_count' => 0
            ],
            'JUJA' => [
                'total_income' => 0,
                'pending_amount' => 0,
                'total_pages' => 0,
                'task_count' => 0
            ],
            'MERU' => [
                'total_income' => 0,
                'pending_amount' => 0,
                'total_pages' => 0,
                'task_count' => 0
            ]
        ];
        
        // Calculate summaries from current month tasks
        foreach ($currentMonthTasks as $task) {
            if (isset($employerSummaries[$task->employer])) {
                $employerSummaries[$task->employer]['task_count']++;
                $employerSummaries[$task->employer]['total_pages'] += $task->pages;
                
                if ($task->status === 'paid') {
                    $employerSummaries[$task->employer]['total_income'] += $task->amount;
                } elseif ($task->status === 'unpaid') {
                    // Unpaid = submitted but not paid yet
                    $employerSummaries[$task->employer]['pending_amount'] += $task->amount;
                }
                // Pending tasks (not submitted yet) don't count toward pending_amount
            }
        }
        
        // Calculate overall totals
        $totalIncome = array_sum(array_column($employerSummaries, 'total_income'));
        $totalPending = array_sum(array_column($employerSummaries, 'pending_amount'));
        $totalPages = array_sum(array_column($employerSummaries, 'total_pages'));
        $totalTasks = array_sum(array_column($employerSummaries, 'task_count'));
        
        return view('tasks.index', compact(
            'tasks',
            'employerSummaries',
            'totalIncome',
            'totalPending',
            'totalPages',
            'totalTasks',
            'currentMonth',
            'currentYear',
            'employerFilter',
            'statusFilter',
            'showAll',
            'dueOnly',
            'search'
        ));
    }
    
    // Show create task form
    public function create()
    {
        $employers = auth()->user()->employers()->active()->orderBy('name')->get();
        return view('tasks.create', compact('employers'));
    }
    
    // Store new task
    public function store(Request $request)
    {
        // Get user's active employers for validation
        $userEmployers = auth()->user()->employers()->active()->pluck('id')->toArray();
        $fallbackEmployers = ['juja', 'macflex', 'meru'];
        $validEmployers = array_merge($userEmployers, $fallbackEmployers);
        
        // Custom validation for employer_id (can be existing ID, fallback name, or new employer)
        $validator = Validator::make($request->all(), [
            'employer_id' => [
                'required',
                function ($attribute, $value, $fail) use ($validEmployers) {
                    // Allow existing employers, fallback employers, or new employers (prefixed with 'new:')
                    if (!in_array($value, $validEmployers) && !str_starts_with($value, 'new:')) {
                        $fail('Please select a valid employer or enter a new employer name.');
                    }
                    // If it's a new employer, validate the name
                    if (str_starts_with($value, 'new:')) {
                        $newEmployerName = substr($value, 4); // Remove 'new:' prefix
                        if (empty(trim($newEmployerName))) {
                            $fail('Employer name cannot be empty.');
                        }
                        if (strlen($newEmployerName) > 100) {
                            $fail('Employer name must be less than 100 characters.');
                        }
                    }
                }
            ],
            'task_description' => [
                'required',
                'string',
                'max:500',
                function ($attribute, $value, $fail) {
                    if (strlen(trim($value)) < 3) {
                        $fail('Task description must be at least 3 characters long.');
                    }
                }
            ],
            'pages' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
                function ($attribute, $value, $fail) {
                    if ($value <= 0) {
                        $fail('Pages must be greater than 0.');
                    }
                }
            ],
            'rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100000',
                function ($attribute, $value, $fail) {
                    if ($value < 0) {
                        $fail('Rate cannot be negative.');
                    }
                }
            ],
            'status' => 'required|in:pending,unpaid,paid',
            'date' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $date = Carbon::parse($value);
                    if ($date->isFuture()) {
                        $fail('Task date cannot be in the future.');
                    }
                }
            ],
            'deadline' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $deadline = Carbon::parse($value);
                        $taskDate = Carbon::parse($request->date);
                        if ($deadline->lt($taskDate)) {
                            $fail('Deadline cannot be before the task date.');
                        }
                    }
                }
            ],
            'notes' => 'nullable|string|max:1000'
        ], [
            'employer_id.required' => 'Please select or enter an employer.',
            'task_description.required' => 'Task description is required.',
            'task_description.max' => 'Task description cannot exceed 500 characters.',
            'pages.required' => 'Number of pages is required.',
            'pages.integer' => 'Pages must be a whole number.',
            'pages.min' => 'Pages must be at least 1.',
            'pages.max' => 'Pages cannot exceed 10,000.',
            'rate.required' => 'Rate per page is required.',
            'rate.numeric' => 'Rate must be a valid number.',
            'rate.min' => 'Rate cannot be negative.',
            'rate.max' => 'Rate cannot exceed 100,000 KSH.',
            'status.required' => 'Task status is required.',
            'status.in' => 'Invalid task status selected.',
            'date.required' => 'Task date is required.',
            'date.date' => 'Please enter a valid date.',
            'notes.max' => 'Notes cannot exceed 1000 characters.'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the errors below and try again.');
        }
        
        // Handle employer name and ID
        $employerName = '';
        $employerId = null;
        
        if (str_starts_with($request->employer_id, 'new:')) {
            // Handle new employer names
            $employerName = trim(substr($request->employer_id, 4)); // Remove 'new:' prefix
            // Don't set employerId - leave as null for new employers
            
        } elseif (in_array($request->employer_id, $fallbackEmployers)) {
            // Handle fallback employers (juja, macflex, meru)
            $employerName = strtoupper($request->employer_id);
            
            // Try to find or create the employer in database
            $employer = auth()->user()->employers()->where('name', $employerName)->first();
            if ($employer) {
                $employerId = $employer->id;
            }
        } else {
            // Handle database employers
            $employer = auth()->user()->employers()->find($request->employer_id);
            if ($employer) {
                $employerName = $employer->name;
                $employerId = $employer->id;
            }
        }
        
        // Ensure we have an employer name
        if (empty($employerName)) {
            return redirect()->back()
                ->withErrors(['employer_id' => 'Employer name could not be determined.'])
                ->withInput();
        }
        
        // Calculate amount
        $amount = $request->pages * $request->rate;
        
        $task = Task::create([
            'user_id' => auth()->id(),
            'employer' => $employerName,
            'employer_id' => $employerId,
            'task_description' => $request->task_description,
            'pages' => $request->pages,
            'rate' => $request->rate,
            'amount' => $amount,
            'status' => $request->status,
            'date' => $request->date,
            'deadline' => $request->deadline ? date('Y-m-d H:i:s', strtotime($request->deadline)) : null,
            'notes' => $request->notes
        ]);
        
        // Record income history if task is created as paid
        if ($request->status === 'paid') {
            try {
                IncomeHistory::create([
                    'user_id' => auth()->id(),
                    'employer' => $employerName,
                    'task_description' => $request->task_description,
                    'pages' => $request->pages,
                    'rate' => $request->rate,
                    'amount' => $amount,
                    'task_date' => $request->date,
                    'paid_at' => now(),
                    'notes' => $request->notes
                ]);
            } catch (\Exception $e) {
                // Log error but don't fail the task creation
                \Log::error('Failed to record income history: ' . $e->getMessage());
            }
        }
        
        return redirect()->route('tasks.index')
            ->with('success', 'Task added successfully for ' . $employerName . '!');
    }
    
    // Show edit task form
    public function edit(Task $task)
    {
        // Ensure user can only edit their own tasks
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }
        
        return view('tasks.edit', compact('task'));
    }
    
    // Update task
    public function update(Request $request, Task $task)
    {
        // Ensure user can only update their own tasks
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }
        
        $validator = Validator::make($request->all(), [
            'employer' => 'required|in:MACFLEX,JUJA,MERU',
            'task_description' => 'required|string|max:500',
            'pages' => 'required|integer|min:1|max:1000',
            'rate' => 'required|numeric|min:0|max:1000',
            'status' => 'required|in:pending,unpaid,paid',
            'date' => 'required|date',
            'deadline' => 'nullable|date',
            'notes' => 'nullable|string|max:1000'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Calculate amount
        $amount = $request->pages * $request->rate;
        
        $oldStatus = $task->status;
        $newStatus = $request->status;
        
        $task->update([
            'employer' => $request->employer,
            'task_description' => $request->task_description,
            'pages' => $request->pages,
            'rate' => $request->rate,
            'amount' => $amount,
            'status' => $newStatus,
            'date' => $request->date,
            'deadline' => $request->deadline ? date('Y-m-d H:i:s', strtotime($request->deadline)) : null,
            'notes' => $request->notes
        ]);
        
        // Record income history if task is marked as paid
        if ($newStatus === 'paid' && $oldStatus !== 'paid') {
            try {
                IncomeHistory::create([
                    'user_id' => auth()->id(),
                    'employer' => $request->employer,
                    'task_description' => $request->task_description,
                    'pages' => $request->pages,
                    'rate' => $request->rate,
                    'amount' => $amount,
                    'task_date' => $request->date,
                    'paid_at' => now(),
                    'notes' => $request->notes
                ]);
            } catch (\Exception $e) {
                // Log error but don't fail the task update
                \Log::error('Failed to record income history on update: ' . $e->getMessage());
            }
        }
        
        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }
    
    // Delete task
    public function destroy(Task $task)
    {
        // Ensure user can only delete their own tasks
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }
        
        // If task was paid, record it in income history before deletion
        if ($task->status === 'paid') {
            try {
                // Check if already recorded (avoid duplicates)
                $existing = IncomeHistory::where('user_id', auth()->id())
                    ->where('employer', $task->employer)
                    ->where('task_description', $task->task_description)
                    ->where('amount', $task->amount)
                    ->where('task_date', $task->date)
                    ->first();
                
                if (!$existing) {
                    IncomeHistory::create([
                        'user_id' => auth()->id(),
                        'employer' => $task->employer,
                        'task_description' => $task->task_description,
                        'pages' => $task->pages,
                        'rate' => $task->rate,
                        'amount' => $task->amount,
                        'task_date' => $task->date,
                        'paid_at' => $task->updated_at ?? now(),
                        'notes' => $task->notes
                    ]);
                }
            } catch (\Exception $e) {
                // Log error but don't fail the deletion
                \Log::error('Failed to record income history on delete: ' . $e->getMessage());
            }
        }
        
        $employer = $task->employer;
        $task->delete();
        
        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully from ' . $employer . '!');
    }
    
    // API endpoint for AJAX data
    public function getTasksData(Request $request)
    {
        $currentMonth = $request->get('month', now()->month);
        $currentYear = now()->year;
        
        $monthStart = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $monthEnd = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();
        
        $tasks = Task::where('user_id', auth()->id())
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();
            
        $employerData = [
            'MACFLEX' => ['paid' => 0, 'unpaid' => 0, 'pending' => 0],
            'JUJA' => ['paid' => 0, 'unpaid' => 0, 'pending' => 0],
            'MERU' => ['paid' => 0, 'unpaid' => 0, 'pending' => 0]
        ];
        
        foreach ($tasks as $task) {
            if (isset($employerData[$task->employer])) {
                $employerData[$task->employer][$task->status] += $task->amount;
            }
        }
        
        return response()->json($employerData);
    }
    
    // Export tasks to CSV
    public function exportCsv(Request $request)
    {
        $tasks = Task::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();
        
        $filename = 'tasks_export_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($tasks) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['Date', 'Employer', 'Task Description', 'Pages', 'Rate (KSH)', 'Amount (KSH)', 'Status', 'Deadline', 'Notes']);
            
            // Add task data
            foreach ($tasks as $task) {
                fputcsv($file, [
                    $task->date->format('Y-m-d'),
                    $task->employer,
                    $task->task_description,
                    $task->pages,
                    number_format($task->rate, 2),
                    number_format($task->amount, 2),
                    strtoupper($task->status),
                    $task->deadline ? $task->deadline->format('Y-m-d H:i') : 'N/A',
                    $task->notes ?? 'N/A'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // Export financial report to CSV
    public function exportFinancialReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfYear());
        $endDate = $request->get('end_date', Carbon::now()->endOfYear());
        
        $tasks = Task::where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        
        $expenses = \App\Models\Expense::where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        
        $filename = 'financial_report_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($tasks, $expenses, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            // Report header
            fputcsv($file, ['FINANCIAL REPORT']);
            fputcsv($file, ['Period:', $startDate->format('Y-m-d'), 'to', $endDate->format('Y-m-d')]);
            fputcsv($file, ['Generated:', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []); // Empty row
            
            // Income section
            fputcsv($file, ['INCOME BREAKDOWN']);
            fputcsv($file, ['Date', 'Employer', 'Description', 'Amount (KSH)', 'Status']);
            
            $totalIncome = 0;
            foreach ($tasks->where('status', 'paid') as $task) {
                fputcsv($file, [
                    $task->date->format('Y-m-d'),
                    $task->employer,
                    $task->task_description,
                    number_format($task->amount, 2),
                    'PAID'
                ]);
                $totalIncome += $task->amount;
            }
            
            fputcsv($file, ['Total Income:', '', '', number_format($totalIncome, 2)]);
            fputcsv($file, []); // Empty row
            
            // Pending payments
            $totalPending = 0;
            fputcsv($file, ['PENDING PAYMENTS']);
            fputcsv($file, ['Date', 'Employer', 'Description', 'Amount (KSH)', 'Status']);
            
            foreach ($tasks->whereIn('status', ['pending', 'unpaid']) as $task) {
                fputcsv($file, [
                    $task->date->format('Y-m-d'),
                    $task->employer,
                    $task->task_description,
                    number_format($task->amount, 2),
                    strtoupper($task->status)
                ]);
                $totalPending += $task->amount;
            }
            
            fputcsv($file, ['Total Pending:', '', '', number_format($totalPending, 2)]);
            fputcsv($file, []); // Empty row
            
            // Expenses section
            fputcsv($file, ['EXPENSES']);
            fputcsv($file, ['Date', 'Item', 'Category', 'Amount (KSH)', 'Necessary']);
            
            $totalExpenses = 0;
            foreach ($expenses as $expense) {
                fputcsv($file, [
                    $expense->date->format('Y-m-d'),
                    $expense->item,
                    $expense->category,
                    number_format($expense->amount, 2),
                    $expense->necessary ? 'Yes' : 'No'
                ]);
                $totalExpenses += $expense->amount;
            }
            
            fputcsv($file, ['Total Expenses:', '', '', number_format($totalExpenses, 2)]);
            fputcsv($file, []); // Empty row
            
            // Summary
            fputcsv($file, ['SUMMARY']);
            fputcsv($file, ['Total Income:', number_format($totalIncome, 2) . ' KSH']);
            fputcsv($file, ['Total Expenses:', number_format($totalExpenses, 2) . ' KSH']);
            fputcsv($file, ['Balance:', number_format($totalIncome - $totalExpenses, 2) . ' KSH']);
            fputcsv($file, ['Pending Payments:', number_format($totalPending, 2) . ' KSH']);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // Bulk operations
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'action' => 'required|in:mark_paid,mark_unpaid,mark_pending,delete'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $taskIds = $request->task_ids;
        $action = $request->action;
        $tasks = Task::where('user_id', auth()->id())
            ->whereIn('id', $taskIds)
            ->get();
        
        $count = 0;
        
        foreach ($tasks as $task) {
            switch ($action) {
                case 'mark_paid':
                    if ($task->status !== 'paid') {
                        $task->update(['status' => 'paid']);
                        // Record in income history
                        IncomeHistory::create([
                            'user_id' => auth()->id(),
                            'employer' => $task->employer,
                            'task_description' => $task->task_description,
                            'pages' => $task->pages,
                            'rate' => $task->rate,
                            'amount' => $task->amount,
                            'task_date' => $task->date,
                            'paid_at' => now(),
                            'notes' => $task->notes
                        ]);
                        $count++;
                    }
                    break;
                case 'mark_unpaid':
                    $task->update(['status' => 'unpaid']);
                    $count++;
                    break;
                case 'mark_pending':
                    $task->update(['status' => 'pending']);
                    $count++;
                    break;
                case 'delete':
                    // Record in income history if paid
                    if ($task->status === 'paid') {
                        IncomeHistory::create([
                            'user_id' => auth()->id(),
                            'employer' => $task->employer,
                            'task_description' => $task->task_description,
                            'pages' => $task->pages,
                            'rate' => $task->rate,
                            'amount' => $task->amount,
                            'task_date' => $task->date,
                            'paid_at' => $task->updated_at ?? now(),
                            'notes' => $task->notes
                        ]);
                    }
                    $task->delete();
                    $count++;
                    break;
            }
        }
        
        $actionNames = [
            'mark_paid' => 'marked as paid',
            'mark_unpaid' => 'marked as unpaid',
            'mark_pending' => 'marked as pending',
            'delete' => 'deleted'
        ];
        
        return redirect()->route('tasks.index')
            ->with('success', "{$count} task(s) {$actionNames[$action]} successfully!");
    }
}
