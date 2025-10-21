<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model {
    
    protected $fillable = [
        'data_source_id','name'
    ];
    public function dataSource() { 
        
        return $this->belongsTo(DataSource::class); 
    }
}
