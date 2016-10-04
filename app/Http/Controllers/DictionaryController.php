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
        $response = $thl->translate($wylie, $format);

        if ($response->hasError()) {
            return response()->json([
                'success' => false,
                'error' => $response->getError()
            ]);
        } else {

            $words = $response->getWords();

            $wordsArray = [];

            foreach($words as $item){

                /*
                $word = Word::firstOrNew([
                    'wylie' => $item->getWylie(),
                    'tibetan' => $item->getTibetan()
                ]);
                $word->save();
                */
                $wordItem = [
                    'wylie' => $item->getWylie(),
                    'tibetan' => $item->getTibetan(),
                    'error' => $item->getError(),
                    'translations' => []
                ];

                if(!$item->getError()){
                    foreach( $item->getTranslations() as $dictionary => $translation ) {

                        $dictionariesFound = preg_split('/,/',$dictionary, -1, PREG_SPLIT_NO_EMPTY);
                        foreach ($dictionariesFound as $dictionaryName) {

                            /*
                            $dictObject = Dictionary::firstOrNew([
                                'name' => trim($dictionaryName)
                            ]);
                            $dictObject->save();

                            $word->addTranslation($dictObject->id, $translation);
                            */

                            $wordItem['translations'][] = [
                                'dictionary' => $dictionaryName,
                                'translation' => $translation
                            ];
                        }
                    }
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
