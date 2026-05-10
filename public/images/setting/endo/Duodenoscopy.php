<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Duodenoscopy extends Model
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
        'pharynx',
        'oesophagus',
        'stomach',
        'duodenum',
        'ercp_findings',
        'therapeutic_procedure',
        'comment'
        ];
}
