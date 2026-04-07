<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $totalBooks = Book::sum('stock');
        $totalUsers = User::where('role', 'user')->count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $pendingBorrowings = Borrowing::where('status', 'pending')->count();
        $overdueBorrowings = Borrowing::where('status', 'overdue')->count();
        $totalCategories = Category::count();
        $totalFines = Borrowing::sum('fine_amount');

        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $recommendedBooks = Book::where('is_recommended', true)
            ->with('category')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalUsers',
            'totalBorrowings',
            'activeBorrowings',
            'pendingBorrowings',
            'overdueBorrowings',
            'totalCategories',
            'totalFines',
            'recentBorrowings',
            'recommendedBooks'
        ));
    }

    /**
     * Get monthly borrowing chart data for real-time dashboard chart.
     */
    public function borrowingChart(): JsonResponse
    {
        $monthlyData = DB::table('borrowings')
            ->selectRaw('DATE_FORMAT(borrow_date, "%b %Y") as month, COUNT(*) as count')
            ->whereRaw('borrow_date >= DATE_SUB(NOW(), INTERVAL 11 MONTH)')
            ->groupByRaw('DATE_FORMAT(borrow_date, "%b %Y"), YEAR(borrow_date), MONTH(borrow_date)')
            ->orderByRaw('YEAR(borrow_date), MONTH(borrow_date)')
            ->get();

        $monthMap = $monthlyData->pluck('count', 'month')->toArray();

        $current = Carbon::now()->subMonths(11);
        $labels = [];
        $data = [];

        for ($i = 0; $i < 12; $i++) {
            $monthYear = $current->format('M Y');
            $labels[] = $monthYear;
            $data[] = $monthMap[$monthYear] ?? 0;
            $current->addMonth();
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
