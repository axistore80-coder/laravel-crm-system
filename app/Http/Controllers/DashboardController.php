<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Task;
use App\Models\Contact;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        $userId = auth()->id();

        // Get statistics
        $totalCustomers = Customer::where('user_id', $userId)->count();
        $activeCustomers = Customer::where('user_id', $userId)
            ->where('status', 'active')
            ->count();
        
        $totalDeals = Deal::where('user_id', $userId)->count();
        $wonDeals = Deal::where('user_id', $userId)
            ->where('stage', 'won')
            ->count();
        $totalDealValue = Deal::where('user_id', $userId)->sum('amount');
        
        $totalTasks = Task::where('user_id', $userId)->count();
        $completedTasks = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();
        $pendingTasks = Task::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();
        
        $totalContacts = Contact::where('user_id', $userId)->count();

        // Get recent data
        $recentCustomers = Customer::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();
        
        $recentDeals = Deal::where('user_id', $userId)
            ->with('customer')
            ->latest()
            ->take(5)
            ->get();
        
        $recentTasks = Task::where('user_id', $userId)
            ->with(['customer', 'deal'])
            ->latest()
            ->take(5)
            ->get();

        // Get deals by stage
        $dealsByStage = Deal::where('user_id', $userId)
            ->selectRaw('stage, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('stage')
            ->get();

        // Get tasks by priority
        $tasksByPriority = Task::where('user_id', $userId)
            ->selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->get();

        return view('dashboard', compact(
            'totalCustomers',
            'activeCustomers',
            'totalDeals',
            'wonDeals',
            'totalDealValue',
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'totalContacts',
            'recentCustomers',
            'recentDeals',
            'recentTasks',
            'dealsByStage',
            'tasksByPriority'
        ));
    }
}
