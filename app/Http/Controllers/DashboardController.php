<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $totalIncome = $user->transactions()->whereHas('category', function($q) {
            $q->where('type', 'income');
        })->sum('amount');
        
        $totalExpense = $user->transactions()->whereHas('category', function($q) {
            $q->where('type', 'expense');
        })->sum('amount');
        
        $balance = $totalIncome - $totalExpense;
        
        $recentTransactions = $user->transactions()->with('category')->orderBy('date', 'desc')->take(5)->get();

        return view('dashboard', compact('totalIncome', 'totalExpense', 'balance', 'recentTransactions'));
    }
}
