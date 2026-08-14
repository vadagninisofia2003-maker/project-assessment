<?php

namespace App\Models;

use App\Models\Project;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The primary key for the users table.
     * Laravel normally expects "id", but our database uses "uid".
     */
    protected $primaryKey = 'uid';


    /**
     * Fields that can be assigned when creating a user.
     */
    protected $fillable = [
        'username',
        'email',
        'password',
    ];


    /**
     * Hide sensitive user information
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * A user can have many projects.
     *
     * users.uid is related to projects.uid.
     */
    public function projects()
    {
        return $this->hasMany(Project::class, 'uid', 'uid');
    }


    /**
     * Define how certain attributes should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }
}
