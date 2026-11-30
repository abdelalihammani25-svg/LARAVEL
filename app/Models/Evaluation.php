<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = ['stage_id', 'note', 'appreciation', 'date_evaluation'];

    protected function casts(): array
    {
        return ['date_evaluation' => 'date'];
    }

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}
