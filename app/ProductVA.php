<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductVA extends Model{

    protected $connection = 'gviz';
    protected $table = 'products';
    protected $fillable = ['code', 'name', 'description', 'stock', '_category', '_status', '_unit', '_provider', 'pieces', 'dimensions', 'weight', 'cost', 'large', 'label'];


    public function prices(){
        return $this->belongsToMany('App\PriceListVA', 'product_prices', '_product', '_type')
                    ->withPivot(['price']);
    }








    }
