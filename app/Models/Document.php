<?php

namespace App\Models;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Model;
use App\Models\Historique;

class Document extends Model
{
    protected $fillable = ['reference','titre','description','type','fichier','type','date_depot','montant','est_actif','categorie_id'];

    public function categorie(){
        return $this->belongsTo(Categorie::class,'categorie_id');
    }
    public function historiques(){
        return $this->hasMany(Historique::class);
    }
}
