<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Product;

class ItemMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route()->parameter('item');
        if(!is_null($id)){
            $itemId = Product::availableItems()->where('products.id', $id)->exists();
            if(!$itemId){
                abort(404);
            }
        }
        return $next($request);
    }
}
