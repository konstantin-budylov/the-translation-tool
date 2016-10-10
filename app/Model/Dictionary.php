<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Dictionary extends Model
{
    //Local dictionaries codes
    const JH_ENG = 'jh-eng';
    const JH_OE = 'jh-oe';
    const JH_T = 'jh-t';
    const JH_SKT = 'jh-skt';
    const JH_DEFT = 'jh-deft';
    const JH_DEFE = 'jh-defe';
    const JH_DIVT = 'jh-divt';
    const JH_DIVE = 'jh-dive';
    const JH_ST = 'jh-st';
    const JH_SE = 'jh-se';
    const JH_C = 'jh-c';
    const JH_EXT = 'jh-ext';
    const JH_EXE = 'jh-exe';
    const YOGA = 'yoga';
    const DM = 'dm';
    const JV = 'jv';
    const IW = 'iw';
    const RB = 'rb';
    const RY = 'ry';
    const GT = 'gt';
    const OT = 'ot';

    protected $fillable = [
        'name', 'title', 'thl_id'
    ];

    protected $hidden = [

    ];
}
