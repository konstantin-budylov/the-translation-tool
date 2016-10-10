<?php

namespace App\Http\Controllers;

use App\Lib\Thl\Converter;
use App\Model\Dictionary;
use App\Model\Translation;
use App\Model\Word;
use Illuminate\Http\Request;

use App\Http\Requests;

class DictionaryTranslationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param string $dictionary
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($dictionary, Request $request)
    {
        $dictionary = Dictionary::where('name', $dictionary)->firstOrFail();
        if($dictionary){

            $words = $request->get('words', []);
            $results = [];

            foreach( $words as $word){

                $weight = 100;
                foreach(preg_split('/,/', $word['wylie'], -1, PREG_SPLIT_NO_EMPTY) as $wylie){
                    ///search word in the database
                    $model = Word::firstOrNew([
                        'wylie' => trim($wylie)
                    ]);
                    $model->save();

                    $results[$model->id] = [
                        'wylie' => $model->wylie,
                        'tibetan' => $model->tibetan,
                        'translations' => []
                    ];

                    $results[$model->id]['translations'] = Translation::create([
                        'dictionary' => Dictionary::GT,
                        'word_id' => $model->id,
                        'text' => $word['russian'],
                        'weight' => $weight--
                    ]);
                }


            }

            return response()->json($results);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
