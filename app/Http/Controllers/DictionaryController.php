<?php

namespace App\Http\Controllers;

use App\Lib\Thl\Translator;
use App\Model\Dictionary;
use App\Model\Translation;
use App\Model\Word;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DictionaryController extends Controller
{
    public function index()
    {
        return view('dictionary/add');
    }

    /**
     * @param Request $request
     * @throws \RuntimeException
     * @return Response
     */
    public function addWord(Request $request)
    {
        $wylie = $request->get('wylie');
        $tibetan = $request->get('tibetan');
        $russian = $request->get('russian');

        if( $wylie ) {
            $format = Translator::TIBETAN;
        } else if($tibetan) {
            $format = Translator::WYLIE;
        } else if($russian) {
            //todo: translate from russian directly
            return response()->json([
                'success' => false,
                'error' => 'This feature has not been implemented yet'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error' => 'No word specified'
            ]);
        }



        $thl = new Translator();
        $response = $thl->translateWylie($wylie, $format);

        if ($response->hasError()) {
            return response()->json([
                'success' => false,
                'error' => $response->getError()
            ]);
        } else {

            $words = $response->getWords();

            $wordsArray = [];

            foreach($words as $item){

                $wordItem = [
                    'wylie' => $item->getWylie(),
                    'tibetan' => $item->getTibetan(),
                    'error' => $item->getError(),
                    'translations' => []
                ];

                $word = Word::firstOrNew([
                    'wylie' => $item->getWylie(),
                    'tibetan' => $item->getTibetan()
                ]);
                $word->save();

                if(!$item->getError()){

                    foreach( $item->getTranslations() as $dictionary => $translations ) {

                            if(!isset($wordItem['translations'][$dictionary])){
                                $wordItem['translations'][$dictionary] = [];
                            }

                            $dictObject = Dictionary::firstOrNew([
                                'name' => $dictionary
                            ]);
                            $dictObject->save();
                            foreach ($translations as $translation){
                                $wordItem['translations'][$dictionary][] = $translation;
                                $word->addTranslation($dictObject->id, $translation);
                            }
                    }
                } else {

                    $word->status = $item->getError();
                    $word->save();

                }
                $wordsArray[] = $wordItem;
            }

            return response()->json([
                'success' => true,
                'words' => $wordsArray
            ]);
        }
    }
}
