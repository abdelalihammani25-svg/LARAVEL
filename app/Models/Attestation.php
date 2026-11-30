<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attestation extends Model
{
    use HasFactory;

    protected $fillable = ['stage_id', 'numero', 'date_delivrance', 'commentaire'];

    protected function casts(): array
    {
        return ['date_delivrance' => 'date'];
    }

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}
