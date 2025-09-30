<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About_me extends Model
{
    protected $fillable = [
        'title' ,
        'description',
        'image',
        'state',
        'expert',
        'languages'
    ];
     public function getImageUrlAttribute(){
        if ($this->image) {
            $basePath = 'storage';
            $imagePath = str_replace('public/' , '' , $this->image);
            return url("$basePath/$imagePath");
        }
        return null ;}

}
