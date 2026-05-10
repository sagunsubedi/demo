<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colonoscopy extends Model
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
    'premedication',
    'preparation',
    'anal_canal',
    'rectum',
    'sigmoid_colon',
    'descending_colon',
    'transverse_colon',
    'ascending_colon',
    'cecum_colon',
    'terminal_illeum',
    'impression',
    'diagnosis',
    'biopsy',
    'ic_value',
    'any_advice'
    ];
}
