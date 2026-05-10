<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndoscopicUltrasound extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [ 
    'name',
    'patient_id',
    'date_of_examination',
    'age',
    'indication',
    'reference_no',
    'sex',
    'endoscopist',
    'address',
    'referred_by',
    'medication',
    'sedation',
    'scope',
    'pancreas',
    'bile_duct',
    'solid_organs',
    'vessels',
    'lymph_node',
    'others',
    'impression',
    'any_advice'
    ];
}
