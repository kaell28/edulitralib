<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request): View
    {
        $query = User::where('role', 'user');

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->withCount(['borrowings', 'borrowings as active_borrowings_count' => function ($q) {
            $q->whereIn('status', ['pending', 'borrowed']);
        }])
        ->withSum(['borrowings as total_fines' => function ($q) {
            $q->where('status', 'overdue');
        }], 'fine_amount')
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        $user->load(['borrowings' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }, 'borrowings.book']);

        $activeBorrowings = $user->borrowings->whereIn('status', ['pending', 'borrowed']);
        $returnedBorrowings = $user->borrowings->where('status', 'returned');
        $overdueBorrowings = $user->borrowings->where('status', 'overdue');
        $totalFines = $user->borrowings->where('status', 'overdue')->sum('fine_amount');

        return view('admin.users.show', compact(
            'user',
            'activeBorrowings',
            'returnedBorrowings',
            'overdueBorrowings',
            'totalFines'
        ));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
            'nik' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot delete admin user.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Ban the specified user.
     */
    public function ban(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot ban admin user.');
        }

        $request->validate([
            'ban_reason' => 'nullable|string|max:500',
        ]);

        $user->update([
            'ban_status' => true,
            'ban_reason' => $request->ban_reason,
            'banned_at' => Carbon::now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User banned successfully.');
    }

    /**
     * Unban the specified user.
     */
    public function unban(User $user): RedirectResponse
    {
        $user->update([
            'ban_status' => false,
            'ban_reason' => null,
            'banned_at' => null,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User unbanned successfully.');
    }
}
