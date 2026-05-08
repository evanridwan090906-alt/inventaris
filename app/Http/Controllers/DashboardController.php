<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalItems = Item::count();
        
        // Sum quantity of stock in today
        $stockInToday = Stock::where('type', 'in')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        // Prepare data for the chart summary
        $stockSummary = [
            'in' => (int) Stock::where('type', 'in')->sum('quantity'),
            'out' => (int) Stock::where('type', 'out')->sum('quantity'),
        ];

        return view('dashboard', compact('totalCategories', 'totalItems', 'stockInToday', 'stockSummary'));
    }
}
