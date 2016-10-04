<?php

namespace App\Lib\Thl;

use GuzzleHttp\Client;

class Translator
{
    /**
     * @var string
     */
    const TIBETAN = 'tibetan';

    /**
     * @var string
     */
    const WYLIE = 'wylie';

    /**
     * URL for THL online translation
     * @param string
     */
    protected static $thlUrl = 'http://ttt.thlib.org/org.thdl.tib.scanner.OnLineScannerFilter';

    /**
     * Dictionaries field values for thl online translation
     * @var array
     */
    protected static $thlDictionaries = [
        'dict0' => 'dict0',
        'dict1' => 'dict1',
        'dict2' => 'dict2',
        'dict3' => 'dict3',
        'dict4' => 'dict4',
        'dict5' => 'dict5',
        'dict6' => 'dict6',
        'dict7' => 'dict7',
        'dict8' => 'dict8',
        'dict9' => 'dict9',
        'dict10' => 'dict10',
        'dict11' => 'dict11',
        'dict12' => 'dict12',
        'dict13' => 'dict13',
        'dict14' => 'dict14',
        'dict15' => 'dict15',
        'dict16' => 'dict16',
        'dict17' => 'dict17',
        'dict18' => 'dict18',
        'dict19' => 'dict19'
    ];

    /**
     * Params for THL online translator
     * @var array
     */
    protected static $thlParams = [
        'button' => 'Translate',
        'script' => 'tibetan'
    ];

    /**
     * Name of the 'word' param for THL online translator
     * @var string
     */
    protected static $thlSrcParamName = 'parrafo';

    /**
     * Configuration
     * @var array
     */
    protected $config = [];


    /**
     * @param GuzzleHttp\Client
     */
    protected $httpClient;

    /**
     * THLParser constructor.
     * @param array $config
     */
    public function __construct( array $config=[] )
    {
        $this->config = $config;
        $this->httpClient = new Client();
    }

    /**
     * Get translations for wylie word from THL site
     * @param string $word
     * @param string $format
     * @return TranslatorResult
     * @throws \RuntimeException
     */
    public function translate( $word, $format = self::TIBETAN )
    {
        $response = $this->sendRequest( $word, self::$thlDictionaries, $format );
        if( $response->getStatusCode() === 200 ) {
            return  new TranslatorResult( $word, $response->getBody()->getContents() );
        } else {
            throw new \RuntimeException('Request error occurs');
        }
    }

    /**
     * @param $word
     * @param array $dictionaries
     * @param string $format
     * @return \Psr\Http\Message\ResponseInterface
     */
    protected function sendRequest( $word, array $dictionaries = [], $format = self::TIBETAN )
    {
        $params = $this->buildRequestParams($word, $dictionaries, $format);
        return $this->httpClient->post(self::$thlUrl,[
            'form_params' => $params
        ]);
    }

    /**
     * Build params for thl request
     * @param string $word
     * @param array $dictionaries
     * @param string $format
     * @return array
     */
    protected function buildRequestParams( $word, array $dictionaries = [], $format = self::TIBETAN )
    {
        $data = [
            'button' => 'Translate',
            'script' => $format,
            self::$thlSrcParamName => $word
        ];
        foreach($dictionaries as $dict) {
            $data[$dict] = self::$thlDictionaries[$dict];
        }
        return $data;
    }
}