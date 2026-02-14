<?php

namespace App\Models;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom','description'];

    public function documents(){
        return $this->hasMany(Document::class);
    }
}
