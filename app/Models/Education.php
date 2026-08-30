<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';
    protected $fillable = ['profile_id', 'institution', 'degree', 'gpa', 'start_date', 'end_date'];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
