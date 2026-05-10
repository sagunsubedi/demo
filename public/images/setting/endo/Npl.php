<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Npl extends Model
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
        'nasopharynx',
        'vallecula',
        'pharyngoepiglottic_fold',
        'lingual_surface',
        'laryngeal_surface',
        'aryepiglotis_fold',
        'arytenoid',
        'false_cord',
        'venticle',
        'anterior_commisure',
        'posterior_commisure',
        'mobility_of_cords',
        'lateral_wall',
        'medial_wall',
        'apex',
        'post_cricoid_region',
        'subglottis',
        'posterior_pharygeal_wall',
        'biopsy',
        'impression',
        'advice','left_tvc','right_tvc',
        'arytenoid_right',
        'aryepiglotis_fold_right'
        ];
}
