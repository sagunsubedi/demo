<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndoscopyImage extends Model
{
    protected $connection = 'mysql';
    protected $table = 'endoscopy_images';
    protected $fillable = [ 
    'type',
    'endoscopy_id',
    'image_name',
    'image_label',
    'image_position',
    'status'
    ];
    public $timestamps = false;


    protected $appends = [
        'imageLink'
    ];


    public function getImageLinkAttribute(){
        return asset('images/endoscopy/'.$this->type.'/'.$this->endoscopy_id.'/'.$this->image_name);
    }
}