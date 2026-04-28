<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of products for users to browse and order
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by availability (products with quantity > 0)
        if ($request->has('available_only')) {
            $query->where('quantity', '>', 0);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        // Paginate results
        $products = $query->paginate(12)->withQueryString();

        return view('user.products.index', compact('products'));
    }

    /**
     * Display the specified product details
     */
    public function show(Product $product)
    {
        return view('user.products.show', compact('product'));
    }

    /**
     * Show the form for ordering a product
     */
    public function order(Product $product)
    {
        // Check if product is available
        if ($product->quantity <= 0) {
            return redirect()->back()->with('error', 'This product is currently out of stock.');
        }

        return view('user.products.order', compact('product'));
    }

    /**
     * Store a new order
     */
    public function storeOrder(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->quantity,
        ]);

        // Check if product is still available
        if ($product->quantity < $request->quantity) {
            return redirect()->back()->with('error', 'Insufficient stock. Only ' . $product->quantity . ' items available.');
        }

        // Calculate total price
        $totalPrice = $product->price * $request->quantity;

        // Create the order
        $order = Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'order_date' => now(),
        ]);

        // Update product quantity
        $product->decrement('quantity', $request->quantity);

        return redirect()->route('user.orders.show', $order)
            ->with('success', 'Order placed successfully!');
    }

    /**
     * Display user's orders
     */
    public function orders()
    {
        $orders = Auth::user()->orders()
            ->with('product')
            ->latest('order_date')
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Display the specified order
     */
    public function showOrder(Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('product');

        return view('user.orders.show', compact('order'));
    }
}