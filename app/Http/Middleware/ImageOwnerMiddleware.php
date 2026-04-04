<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;

class ImageOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         $id = $request->route()->parameter('image');
            if(!is_null($id)){
                $imageOwnerId = Image::findOrFail($id)->owner->id;
                $imageId = (int)$imageOwnerId;
                if($imageId !== Auth::id()){
                    abort(404);
                }
            }
        return $next($request);
    }
}
