<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model {
    
    protected $fillable = [
        'data_source_id','source_id','author','title',
        'description','image','content','published_at', 'category'
    ];
    
    protected $casts = [
        'published_at'=>'datetime',
        'data_source_id'=>'integer'
    ];
}
