<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Middleware\ItemMiddleware;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use App\Models\PrimaryCategory;

class ItemsController extends Controller
{
    public static function middleware(): array
    {
        return [
            'auth:users',
            ItemMiddleware::class,
        ];
    }
    public function index(Request $request)
    {

        $categories = PrimaryCategory::with('secondary')->get();

        $products = Product::availableItems()
        ->sortOrder($request->sort)
        ->selectCategory($request->category ?? '0')
        ->searchKeyword($request->keyword)
        ->paginate($request->pagination ?? '20');

        return view('user.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $quantity = Stock::where('product_id', $product->id)->sum('quantity');

        if($quantity > 9){
            $quantity = 9;
        }

        return view('user.show', compact('product', 'quantity'));
    }
}
