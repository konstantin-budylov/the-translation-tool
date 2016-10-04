<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    protected $fillable = [
        'word_id', 'dictionary_id', 'text'
    ];

    public function save(array $options = [])
    {
        $this->hash = $this->generateHash($this->text);
        return parent::save($options);
    }

    protected function generateHash($text)
    {
        return md5($text);
    }
}
