<?php

namespace App\Http\Controllers;

use App\Model\Dictionary;
use Illuminate\Http\Exception\HttpResponseException;
use Illuminate\Http\Request;


class DictionariesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * route:  GET api/v1/dictionaries
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(
            Dictionary::select([
                'id', 'name', 'title', 'description'
            ])->get()
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * route: GET|HEAD api/v1/dictionaries/create
     * @return \Illuminate\Http\Response
     * @throws HttpResponseException
     */
    public function create()
    {
        throw new HttpResponseException(404, 'Not found');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //todo: refactor this: maybe --s move validation into model
        //read laravel documentation and recipes

        $existent = Dictionary::where('name', $request->get('name'))->first();

        if($existent){

        }
    }

    /**
     * Display the specified resource.
     *
     * @route     api/dictionaries/{dictionary}
     * @param  mixed int|string  $dictionary
     * @return  \Illuminate\Http\Response
     */
    public function show($dictionary)
    {
        if(preg_match('/[^\d]+/',$dictionary)){
            $dict = Dictionary::where(['name' => $dictionary])->firstOrFail();
        } else {
            $dict = Dictionary::findOrFail($dictionary);
        }
        return response()->json($dict);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function edit( $dictionary )
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $dictionary)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function destroy( $dictionary )
    {
        //
    }
}
