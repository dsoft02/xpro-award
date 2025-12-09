<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $guarded=[];

    public function voter()
    {
        return $this->belongsTo(Voter::class);
    }

    // Relationship with nominee
    public function nominee()
    {
        return $this->belongsTo(Nominee::class);
    }

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
