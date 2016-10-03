<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Symfony\Component\DomCrawler\Crawler;

class DictionaryController extends Controller
{
    public function index()
    {
        return view('dictionary/add');
    }

    /**
     * @param Request $request
     */
    public function addWord(Request $request)
    {
        $result = [
            'wylie' => $request->get('wylie')
        ];

        $client = new \GuzzleHttp\Client([]);

        $data = [
            'button' => 'Translate',
            //'parrafo' => 'nyi ma',
            'parrafo' => $request->get('wylie'),
            'script' => 'tibetan'
        ];

        for($i = 0; $i <= 19; $i++){
            $data["dict$i"] = "dict$i";
        }

        $response = $client -> post('http://ttt.thlib.org/org.thdl.tib.scanner.OnLineScannerFilter',[
            'form_params' => $data
        ]);
        $content = $response->getBody()->getContents();
        if(!empty($content)){
            //parse html

            //TODO: parse THL response
            //http://www.thlib.org/reference/dictionaries/tibetan-dictionary/translate.php
            $crawler = new Crawler($content);
            foreach($crawler->filter('body > table tr') as $tr){
                $tds = $tr->getElementsByTagName('td');
                if($tds->length === 3){
                    //tibetan title node
                    $result['tibetan'] = $tds[0]->textContent;
                    $result['dicts'][$tds[1]->textContent] = $tds[2]->textContent;
                } else if($tds->length == 2) {
                    $result['dicts'][$tds[0]->textContent] = $tds[1]->textContent;
                } else {
                    //everything is ok?
                }
            }
        }
        return response()->json($result);

    }
}
