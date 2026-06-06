<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    //
    use HasFactory;

    protected $fillable = ['job_id', 'candidate_id','status','cover_letter',];

    public function job() {
        return $this->belongsTo(Job::class,'job_id', 'id');
    }

    public function candidate() {
        return $this->belongsTo(User::class, 'candidate_id');
    }
    
}
