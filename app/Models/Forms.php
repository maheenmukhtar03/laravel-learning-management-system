<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forms extends Model
{
    use HasFactory;

    protected $casts = [
        'form' => 'array'
    ];

    public function getFormDataById($id=0)
    {
       return Forms::where('id', $id)->first();
    }

    public function getFormDataByFormBuilderId($formBuilderId=0)
    {
       return Forms::where('form_id', $formBuilderId)->paginate(config('constants.per_page'));
    }
}
