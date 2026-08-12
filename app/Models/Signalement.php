<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
        protected $fillable = ['description', 'categorie', 'geometrie', 'photo', 'statut', 'utilisateur_id'];
        public function utilisateur()
        {
            return $this->belongsTo(User::class, 'utilisateur_id');
        }
}





