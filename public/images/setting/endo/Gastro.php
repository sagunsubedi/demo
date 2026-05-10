<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gastro extends Model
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
        'ec_mucosal_junction',
        'mucosa',
        'varices',
        'hiatus_hernia',
        'erythema_erosion',
        'd1',
        'd2',
        'cardia',
        'fundus',
        'body',
        'antrum',
        'pyloric_ring',
        'diagnosis','advice'
        ];
}
