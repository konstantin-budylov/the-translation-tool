<?php
/**
 * Project tibetan-translation-tool.
 * @author Konstantin Budylov <k.budylov@gmail.com>
 * @Created 11.10.16 0:54
 *****************************************************************/

namespace App\Lib\Google\Translate;

use \GuzzleHttp\Client as HttpClient;

class Client
{
    protected $config = [

    ];

    protected $key;
    protected $version = '2';
    protected $uri = '';
    protected $client;

    /**
     * Client constructor.
     * @param null $key
     */
    public function __construct( $key = null )
    {
        $this->key = $key;
        $this->client = new HttpClient();
    }

    /**
     * @param $term
     * @param $source
     * @param $destination
     */
    public function translate( $term, $source, $destination )
    {
        $response = $this->client->get($this->buildUri($term, $source, $destination));
    }

    protected function buildUri( $term, $source, $destination )
    {

    }
}