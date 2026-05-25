<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id', 
        'title', 
        'description', 
        'status'
    ];

    public const STATUS_TODO = 'todo';
    public const STATUS_PROGRESS = 'in_progress';
    public const STATUS_DONE = 'done';

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    
}
