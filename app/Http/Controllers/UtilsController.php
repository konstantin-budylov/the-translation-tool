<?php

namespace App\Http\Controllers;

use App\Lib\Thl\Converter;
use App\Lib\Thl\Translator;
use App\Model\Dictionary;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

use App\Http\Requests;

class UtilsController extends Controller
{
    /**
     * Search term via thl online translation tool
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function searchThl( Request $request )
    {
        $dictionaries = [];
        foreach($request->get('dictionaries') as $dict){
            if(isset($dict['active']) && $dict['active']){
                $dictionary = Dictionary::findOrFail($dict['id']);
                if($dictionary->thl_id){
                    $dictionaries[$dictionary->thl_id] = $dictionary->thl_id;
                } else {
                    //dictionary not from thl list
                }

            }
        }

        $response = [
            'results' => []
        ];

        if(!empty($dictionaries)){

            $translator = new Translator;
            $result = $translator->translateTibetan($request->get('term'), $dictionaries);
            if(!$result->hasError()){
                $words = $result->getWords();
                foreach($words as $word){

                    $resultWord = [
                        'wylie' => $word->getWylie(),
                        'tibetan' => $word->getTibetan(),
                        'error' => $word->getError(),
                        'translations' => []
                    ];

                    foreach($word->getTranslations() as $dictName => $transList){
                        $resultWord['translations'][$dictName] = implode(' -- // -- ',$transList);
                    }
                    $response['results'][] = $resultWord;
                }
            } else {
                $response['error'] = $result->getError();
            }


        }
        return response()->json($response);
    }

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

    /**
     * TODO: google translation
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function googleTranslate( Request $request )
    {
        $client = new Client();

        $term = $request->get('term');
        $key = ''; //todo get google api key
        $uri = 'https://www.googleapis.com/language/translate/v2?key='.$key.'&q='.$term.'&source=en&target=ru';

        $response = $client->get($uri)->getBody()->getContents();
        dd($response);
    }

}
