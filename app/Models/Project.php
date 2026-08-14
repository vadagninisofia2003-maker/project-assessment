<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Project extends Model
{
    /**
     * The primary key for the projects table.
     * Laravel normally expects a column called "id",
     * but this database uses "pid".
     */
    protected $primaryKey = 'pid';


    /**
     * Fields that can be safely assigned when creating
     * or updating a project.
     */
    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'short_description',
        'phase',
        'uid',
    ];


    /**
     * Get the user who owns this project.
     *
     * projects.uid is related to users.uid.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'uid', 'uid');
    }
}