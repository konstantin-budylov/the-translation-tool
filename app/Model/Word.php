<?php

namespace App\Model;

use App\Lib\Thl\Converter;
use Illuminate\Database\Eloquent\Model;

class Word extends Model
{
    protected $fillable = [
        'wylie', 'tibetan', 'phonetics'
    ];

    public function save(array $options = [])
    {
        if(empty($this->tibetan)){
            if(!empty($this->wylie)){
                $this->tibetan = Converter::wylie2Uni($this->wylie);
            }
        } else if(empty($this->wylie)){
            $this->wylie = Converter::uni2Wylie($this->tibetan);
        }
        return parent::save($options);
    }
}
