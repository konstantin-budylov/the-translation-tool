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
     * Found translations for the word
     * @var array [dictionary => translation]
     */
    protected $translations = [];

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
     * Get found translations
     * @return array
     */
    public function getTranslations()
    {
        return $this->translations;
    }

    /**
     * @param string $dictionary
     * @param string $translation
     */
    protected function addTranslation( $dictionary, $translation )
    {
        $dictionary = strtolower($dictionary);
        $this->translations[$dictionary] = $translation;
    }

    /**
     * Get specified dictionary translation
     * @param string $dictionary
     */
    protected function getTranslation( $dictionary )
    {
        //todo: get specified dictionary translation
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
                        $this->setResponseWord($tds[0]->textContent);

                        //clearify response
                        $converted = strtr($tds[1]->textContent, array_flip(get_html_translation_table(HTML_ENTITIES, ENT_QUOTES)));
                        $dict = trim($converted, chr(0xC2).chr(0xA0));
                        if($dict){
                            $this->addTranslation($dict, $tds[2]->textContent);
                        }
                    }
                } else if($tds->length === 2) {
                    $this->addTranslation($tds[0]->textContent, $tds[1]->textContent);
                } else {
                    throw new \RuntimeException('Found empty row in the response ['.$k.']');
                }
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