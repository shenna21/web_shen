<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class AdminController extends Controller
{
    public function dashboard(WeatherService $weatherService)
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        // User stats
        $stats = [
            'total_users' => User::count(),
            'admin_count' => User::where('role', 'admin')->count(),
            'user_count' => User::where('role', 'user')->count(),
            'recent_users' => User::latest()->take(5)->get(),
        ];
        
        // Product stats
        $totalProducts = Product::count();
        $recentProducts = Product::latest()->take(3)->get();
        $lowStockCount = Product::where('quantity', '<', 10)
            ->where('quantity', '>', 0)
            ->count();
        $outOfStockCount = Product::where('quantity', 0)->count();
        $totalInventoryValue = Product::sum(DB::raw('price * quantity'));
        
        // Order stats - check if orders table exists first
        $totalOrders = 0;
        $pendingOrders = 0;
        $totalRevenue = 0;
        $recentOrders = collect([]);
        $topProducts = collect([]);
        
        if (DB::connection()->getSchemaBuilder()->hasTable('orders')) {
            $totalOrders = DB::table('orders')->count();
            $pendingOrders = DB::table('orders')->where('status', 'pending')->count();
            $totalRevenue = DB::table('orders')->sum('total_price');
            $recentOrders = DB::table('orders')
                ->latest()
                ->take(5)
                ->get();
                
            // Get top products from orders
            $topProducts = DB::table('orders')
                ->join('products', 'orders.product_id', '=', 'products.id')
                ->select('products.name', 'products.price', DB::raw('SUM(orders.quantity) as sold_count'))
                ->groupBy('products.id', 'products.name', 'products.price')
                ->orderByDesc('sold_count')
                ->take(5)
                ->get();
        }
        
        // Get weather data
        try {
            $weather = $weatherService->getWeather('Digos,PH');
        } catch (\Exception $e) {
            // Fallback weather data
            $weather = [
                'weather' => [['description' => 'Partly cloudy', 'icon' => '02d']],
                'name' => 'Digos',
                'main' => ['temp' => 28]
            ];
        }
        
        return view('admin.dashboard', compact(
            'totalProducts',
            'recentProducts',
            'lowStockCount',
            'outOfStockCount',
            'totalInventoryValue',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'recentOrders',
            'topProducts',
            'weather',
            'stats'
        ));
    }
    
    // Add this method to check route existence
    private function routeExists($routeName)
    {
        return Route::has($routeName);
    }
    
    // Other methods...
}