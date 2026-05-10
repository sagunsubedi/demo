<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bronchoscopy extends Model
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
    'epiglottis',
    'trachea',
    'vocal_cord',
    'carina',
    'left_main_bronchus',
    'upper_lobe_bronchus',
    'superior_division_b1_b2_b3',
    'inferior_division_b4_b5',
    'lower_lobe_bronchus_b6_10',
    'right_main_bronchus',
    'upper_lobe_bronchus_b1_b2_b3',
    'truncus_intermediate',
    'middle_lobe_bronchus_b4_b5',
    'lower_lobe_bronchus_b6_10',
    'diagnosis',
    'advice'
    ];

}
