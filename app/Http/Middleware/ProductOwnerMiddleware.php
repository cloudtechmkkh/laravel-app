<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route()->parameter('product');

        if(!is_null($id)){
            $productOwnerId = Product::findOrFail($id)->shop->owner->id;
            $productId = (int)$productOwnerId;
            if($productId !== Auth::id()){
                abort(404);
            }
        }

        return $next($request);
    }
}
