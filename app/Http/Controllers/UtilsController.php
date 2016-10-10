<?php

namespace App\Http\Controllers;

use App\Lib\Thl\Converter;
use Illuminate\Http\Request;

use App\Http\Requests;

class UtilsController extends Controller
{
    /**
     * Convert wylie to unicode
     * @param string $wylie
     * @return \Illuminate\Http\Response
     */
    public function wylie2uni($wylie)
    {
        if($wylie){
            return response()->json([
                'unicode' => Converter::wylie2Uni($wylie)
            ]);
        }
    }

    /**
     * Convert unicode to wylie
     * @param string $unicode
     * @return \Illuminate\Http\Response
     */
    public function uni2wylie($unicode)
    {
        if($unicode){
            return response()->json([
                'wylie' => Converter::uni2Wylie($unicode)
            ]);
        }
    }

}
