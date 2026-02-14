<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $fillable = ['document_id','action','date_action'];
    public function document(){
        return $this->belongsTo(Document::class,'document_id');
        }
}
