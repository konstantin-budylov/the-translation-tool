<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Word extends Model
{
    protected $fillable = [
        'wylie', 'tibetan', 'transcribtion'
    ];

    public function addTranslation( $dictionary_id, $text )
    {
        Translation::firstOrNew([
            'dictionary_id' => $dictionary_id,
            'word_id' => $this->id,
            'text' => $text
        ])->save();
    }
}
