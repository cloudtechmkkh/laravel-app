<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;

class ShopOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route()->parameter('shop');

        if(!is_null($id)){
            $shopOwnerId = Shop::findOrFail($id)->owner->id;

            if($shopOwnerId !== Auth::id()){
                abort(404);
            }
        }
        return $next($request);
    }
}
