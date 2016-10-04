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
            //todo: insert translations into DB
            $word = Word::firstOrNew([
                'wylie' => $response->getWylie(),
                'tibetan' => $response->getTibetan()
            ]);
            $word->save();

            foreach( $response->getTranslations() as $dictionary => $translation ) {

                $dictionaries = preg_split('/,/',$dictionary, -1, PREG_SPLIT_NO_EMPTY);

                foreach ($dictionaries as $dictionary) {

                    $dictionary = Dictionary::firstOrNew([
                        'name' => trim($dictionary)
                    ]);
                    $dictionary->save();

                    $word->addTranslation($dictionary->id, $translation);
                }
            }


            return response()->json([
                'success' => true,
                'wylie' => $response->getWylie(),
                'tibetan' => $response->getTibetan(),
                'translations' => $response->getTranslations()
            ]);
        }
    }
}
