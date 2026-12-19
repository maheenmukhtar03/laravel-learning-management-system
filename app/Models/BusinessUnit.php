<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessUnit extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'business_units';

    public function users()
    {
        // Assuming that 'business_unit_id' is the foreign key in the 'users' table
        return $this->hasMany(User::class, 'business_unit_id');
    }

}
