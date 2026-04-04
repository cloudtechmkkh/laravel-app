<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Middleware\ShopOwnerMiddleware;
use App\Http\Requests\UploadImageRequest;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;
use App\Services\ImageService;

class ShopController extends Controller
{
    public static function middleware(): array//ミドルウェアは専用のクラスをartisan make:middlewareコマンドで作成する
    {
        return [
            'auth:owners',
            ShopOwnerMiddleware::class,
        ];
    }

    public function index() {
       $shops = Shop::where('owner_id', Auth::id())->get();

       return view('owner.shops.index', compact('shops'));
    }

    public function edit($id){
        $shop = Shop::findOrFail($id);

        return view('owner.shops.edit', compact('shop'));
    }

    public function update(UploadImageRequest $request, $id){
       $request->validate([
        'name' => ['required', 'string', 'max:50'],
        'information' => ['required', 'string', 'max:1000'],
        'is_selling' => ['required', 'boolean'],
       ]);

        $imageFile = $request->image;
        if(!is_null($imageFile) && $imageFile->isValid()){
            $fileNameToStore = ImageService::upload($imageFile, 'shops');
        }

        $shop = Shop::findOrFail($id);
        $shop->name = $request->name;
        $shop->information = $request->information;
        $shop->is_selling = $request->is_selling;
        if(isset($fileNameToStore)){
              $shop->filename = $fileNameToStore;
        }
        $shop->save();

        return redirect()->route('owner.shops.index')
        ->with([
            'message' => '店舗情報を更新しました。',
            'status' => 'info'
        ]);
    }
}
