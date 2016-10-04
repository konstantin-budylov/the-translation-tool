<?php
/**
 * Created by PhpStorm.
 * User: buddha
 * Date: 03.10.16
 * Time: 23:35
 */

namespace App\Lib\Thl;

use Symfony\Component\DomCrawler\Crawler;

class TranslatorResult
{
    /**
     * @var string
     */
    protected $htmlResponse;

    /**
     * Source word
     * @var string
     */
    protected $sourceWord;

    /**
     * @var string
     */
    protected $sourceFormat;

    /**
     * Response word
     * @var string
     */
    protected $responseWord;

    /**
     * @var string
     */
    protected $wylie;

    /**
     * @var string
     */
    protected $tibetan;

    /**
     * Found words
     * @var TranslatorResultWord[]
     */
    protected $words = [];

    /**
     * THL error message
     * @var null | string
     */
    protected $errorMessage;

    /**
     * TranslatorResult constructor.
     * @param string $word
     * @param string $html
     * @param string $sourceFormat
     */
    public function __construct( $word, $html, $sourceFormat = Translator::WYLIE )
    {
        $this->sourceFormat = $sourceFormat;
        $this->setSourceWord($word);

        $this->htmlResponse = $html;
        $this->parseResponse();
    }

    /**
     * @return string
     */
    public function getWylie()
    {
        return $this->wylie;
    }

    /**
     * @return string
     */
    public function getTibetan()
    {
        return $this->tibetan;
    }

    /**
     * Return source word
     * @return string
     */
    public function getSourceWord()
    {
        return $this->sourceWord;
    }

    /**
     * Return response word
     * @return string
     */
    public function getResponseWord()
    {
        return $this->responseWord;
    }

    /**
     * Get found words
     * @return TranslatorResultWord[]
     */
    public function getWords()
    {
        return $this->words;
    }

    /**
     * @param TranslatorResultWord $word
     */
    protected function addWord( TranslatorResultWord $word )
    {
        $this->words[] = $word;
    }

    /**
     * @return string
     */
    public function getHtmlResponse()
    {
        return $this->htmlResponse;
    }

    /**
     * Is error found in response
     * @return bool
     */
    public function hasError()
    {
        return !empty($this->errorMessage);
    }

    /**
     * @return string|null
     */
    public function getError()
    {
        return $this->errorMessage;
    }

    /**
     * Parse raw html from THL site
     */
    protected function parseResponse()
    {
        $crawler = new Crawler($this->htmlResponse);

        try{
            $crawler = $crawler->filter('body > table tr');

            $currentWord = null;

            //todo: parse multiple words in the response
            foreach($crawler as $k => $item){
                $tds = $item->getElementsByTagName('td');

                if($tds->length === 3){
                    //tibetan title node
                    $text = $tds[0]->textContent;

                    if(preg_match('/\[#[^]]+\]/', $text, $matches)){
                        throw new \RuntimeException('Found error in the response: ['.$matches[0].']');
                        break;
                    } else {

                        if( $currentWord ){
                            $this->addWord($currentWord);
                        }
                        $currentWord = new TranslatorResultWord();

                        if( $this->sourceFormat === Translator::WYLIE ){
                            $wylie = Converter::uni2Wylie($text);
                            $unicode = preg_replace('/\x{0f0b}$/u','',$text);
                        } else {
                            $wylie = $text;
                            $unicode = preg_replace('/\x{0f0b}$/u','',Converter::wylie2Uni($text));
                        }

                        if($wylie && $unicode){
                            $currentWord -> setWylie($wylie);
                            $currentWord -> setTibetan($unicode);
                        } else {
                            //probably, converter error
                            throw new \RuntimeException("Empty wylie ($wylie) or unicode ($unicode) for word [$k]");
                        }

                        //clear response
                        $converted = strtr($tds[1]->textContent, array_flip(get_html_translation_table(HTML_ENTITIES, ENT_QUOTES)));
                        $dict = trim($converted, chr(0xC2).chr(0xA0));
                        if($dict){
                            $currentWord -> addTranslation($dict, $tds[2]->textContent);
                        } else {
                            if(preg_match('/\[([^\]]+)\]/', $tds[2]->textContent, $matches)){
                                $currentWord->setError($matches[1]);
                            }
                        }
                    }
                } else if($tds->length === 2) {
                    if($currentWord){
                        $currentWord->addTranslation($tds[0]->textContent, $tds[1]->textContent);
                    } else {
                        throw new \RuntimeException('Undefined word on ['.$k.']');
                    }

                } else {
                    throw new \RuntimeException('Found empty row in the response ['.$k.']');
                }
            }
            if( $currentWord ){
                $this->addWord($currentWord);
            }
        } catch (\RuntimeException $e) {
            $this->errorMessage = 'Parser error: '.$e->getMessage();
        }
    }

    /**
     * @param string $sourceWord
     */
    protected function setSourceWord( $sourceWord )
    {
        $this->sourceWord = trim($sourceWord);
        if( $this->sourceFormat === Translator::WYLIE ){
            $this->wylie = $this->sourceWord;
        } else {
            $this->tibetan = $this->sourceWord;
        }
    }

    /**
     * @param string $responseWord
     */
    public function setResponseWord( $responseWord )
    {
        if( $this->sourceFormat === Translator::WYLIE ){
            $this->tibetan= $responseWord;
        } else {
            $this->wylie = $responseWord;
        }
    }
}