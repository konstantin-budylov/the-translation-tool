<?php
/**
 * Created by PhpStorm.
 * User: buddha
 * Date: 04.10.16
 * Time: 18:07
 */

namespace App\Lib\Thl;

//TODO: make this local only
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

class Converter
{
    /**
     * @param string $wylie
     * @return string
     * @throws \RuntimeException
     */
    public static function wylie2Uni( $wylie )
    {
        $client = new Client();
        $response = $client -> post('http://www.thlib.org/cgi-bin/thl/lbow/wylie.pl',[
            'form_params' => [
                'conversion' => 'wy2uni',
                'input' => $wylie,
                'send' => 'Convert!',
                'tib_font' => 'Tibetan Machine Uni',
                'tib_size' => '28px'
            ]
        ]);
        if($response->getStatusCode() === 200){
            $text = self::parseResponse($response->getBody()->getContents(), './/*[@id=\'id__tib_out\']');
            return $text;
        } else {
            throw new \RuntimeException('Request error: '.$response->getStatusCode().': '.$response->getReasonPhrase());
        }
    }


    /**
     * @param string $unicode
     * @return string
     * @throws \RuntimeException
     */
    public static function uni2Wylie( $unicode )
    {
        $client = new Client();
        $response = $client -> post('http://www.thlib.org/cgi-bin/thl/lbow/wylie.pl',[
            'form_params' => [
                'conversion' => 'uni2wy',
                'input' => $unicode,
                'send' => 'Convert!',
                'tib_font' => 'Tibetan Machine Uni',
                'tib_size' => '28px'
            ]
        ]);
        if($response->getStatusCode() === 200){
            $text = self::parseResponse($response->getBody()->getContents(), './/*[@id=\'content\']/textarea');
            return $text;
        } else {
            throw new \RuntimeException('Request error: '.$response->getStatusCode().': '.$response->getReasonPhrase());
        }
    }

    /**
     * @param string $text
     * @param string $path
     * @return string
     * @throws \RuntimeException
     */
    protected static function parseResponse($text, $path)
    {
        //fix for unicode pages
        $text = preg_replace('<head>', "<head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">\n", $text);
        $crawler = new Crawler($text);
        try{
            $crawler = $crawler->filterXPath($path);
            return trim($crawler->text());
        } catch(\Exception $e) {
            throw new \RuntimeException('Parse exception: '.$e->getMessage());
        }

    }
}