<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
    protected $fillable=[
        'resume_id',
        'name',
        'school',
        'starting_date',
        'ending_date',
        'present',
    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}