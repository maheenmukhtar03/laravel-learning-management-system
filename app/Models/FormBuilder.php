<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormBuilder extends Model
{
    use HasFactory;
    protected $casts = [
        'content' => 'array'
    ];

    public function getFormBuilderById($id=0)
    {
       return FormBuilder::where('id', $id)->first();
    }

    public function getAllFormBuilder()
    {
        return FormBuilder::paginate(config('constants.per_page'));
    }
}
