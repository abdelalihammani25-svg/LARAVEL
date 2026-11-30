<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'stagiaire_id', 'encadrant_id', 'sujet', 'type',
        'date_debut', 'date_fin', 'statut', 'description',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class);
    }

    public function encadrant()
    {
        return $this->belongsTo(Encadrant::class);
    }

    public function attestation()
    {
        return $this->hasOne(Attestation::class);
    }

    public function evaluation()
    {
        return $this->hasOne(Evaluation::class);
    }
}
