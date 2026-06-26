<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'img','product_id'
    ];

    public function product(){
        return  $this->belongsTo(Product::class);

    }

    public static function deleteFile($product_id){
         $images = Image::where("product_id", $product_id)->pluck('img');

             foreach($images as $img){
                 unlink(storage_path('app/public/' . $img));
             }

    }
}
