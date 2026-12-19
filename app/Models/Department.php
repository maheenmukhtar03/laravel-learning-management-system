<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'departments';

    public function users()
    {
        // Assuming that 'department_code' is the foreign key in the 'users' table
        return $this->hasMany(User::class, 'department_code', 'code');
    }

}
