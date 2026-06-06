<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'employer_id', 'title', 'description', 'location', 'salary','skills_required', 'status'
    ];

    public function employer() {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function applications() {
         return $this->hasMany(Application::class,'job_id');
    }

    //  protected static function booted()
    // {
    //     static::deleting(function ($job) {
    //         $job->applications()->delete();
    //     });
    // }
    
}
