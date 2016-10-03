<?php

namespace App\Lib;

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

class THLParser
{

    /**
     * @param GuzzleHttp\Client
     */
    protected $client;

    /**
     * @param string
     */
    protected $url = 'http://ttt.thlib.org/org.thdl.tib.scanner.OnLineScannerFilter';

    /**
     * THLParser constructor.
     */
    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * Get translations for wylie word from THL site
     * @param string $wylie
     * @return THLParserResult
     * @throws \RuntimeException
     */
    public function wylie($wylie)
    {
        $thlResult = new THLParserResult();
        $thlResult -> setWylie($wylie);

        $content = $this->getTHLResponse($wylie);

        if(!empty($content)){
            //parse html
            $crawler = new Crawler($wylie);
            $crawler = $crawler->filter('body > table tr');
            foreach($crawler as $item){
                $tds = $item->getElementsByTagName('td');
                if($tds->length === 3){
                    //tibetan title node
                    $text = $tds[0]->textContent;
                    if(preg_match('/\[#[^]]+\]/', $text, $matches)){
                        //error occurs
                        throw new \RuntimeException('Error in response: '.$matches[0]);
                        break;
                    } else {
                        $thlResult -> setTibetan($tds[0]->textContent);
                        $thlResult -> addTranslation($tds[1]->textContent, $tds[2]->textContent);
                    }
                } else if($tds->length === 2) {
                    $thlResult -> addTranslation($tds[0]->textContent, $tds[1]->textContent);
                } else {
                    throw new \RuntimeException('Empty row found');
                }
            }
        }
        return $thlResult;
    }

    /**
     * Build params for http request
     * @param string $wylie
     * @return array
     */
    protected function buildttpHRequest( $wylie )
    {
        $data = [
            'form_params' => [
                'button' => 'Translate',
                'parrafo' => $wylie,
                'script' => 'tibetan'
            ]
        ];

        for($i = 0; $i <= 19; $i++){
            $data["dict$i"] = "dict$i";
        }

        return $data;
    }

    /**
     * Execute request to THL and return response content
     *
     * @param string $wylie
     * @return string
     * @throws \RuntimeException
     */
    protected function getTHLResponse( $wylie )
    {
        $data = $this->buildttpHRequest($wylie);
        return $this->client->post($this->url,$data)->getBody()->getContents();
    }
}