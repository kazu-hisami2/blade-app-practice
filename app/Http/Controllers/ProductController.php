<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $pageTitle = '商品一覧';
        $products = collect([
            (object)['name'=>'ノートパソコン','category'=>'電子機器','price'=>89800,'in_stock'=>1],
            (object)['name'=>'ワイヤレスマウス','category'=>'周辺機器','price'=>3980,'in_stock'=>1],
            (object)['name'=>'USBハブ','category'=>'周辺機器','price'=>2480,'in_stock'=>0],
            (object)['name'=>'タブレット','category'=>'電子機器','price'=>100000,'in_stock'=>1],
            (object)['name'=>'デスク','category'=>'家具','price'=>10000,'in_stock'=>0],
            (object)['name'=>'ゲーミングチェア','category'=>'家具','price'=>25000,'in_stock'=>1],
        ]);
        $lastUpdated = '2030年1月1日 0:00';
        // view()関数の第2引数で、用意されている 'profile' 側にデータを渡す
        return view('products.index', compact('pageTitle','products','lastUpdated'));
    }
}
