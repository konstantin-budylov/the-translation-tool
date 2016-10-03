<?php
/**
 * Created by PhpStorm.
 * User: buddha
 * Date: 03.10.16
 * Time: 23:35
 */

namespace App\Lib;

class THLParserResult
{
    protected $wylie;

    protected $tibetan;

    protected $translations = [];

    public function __construct()
    {

    }

    public function getWylie()
    {
        return $this->wylie;
    }

    /**
     * @return mixed
     */
    public function getTibetan()
    {
        return $this->tibetan;
    }

    /**
     * @return array
     */
    public function getTranslations()
    {
        return $this->translations;
    }

    /**
     * @param mixed $tibetan
     */
    public function setTibetan($tibetan)
    {
        $this->tibetan = $tibetan;
    }

    /**
     * @param mixed $wylie
     */
    public function setWylie($wylie)
    {
        $this->wylie = $wylie;
    }

    /**
     * @param array $translations
     */
    public function setTranslations($translations)
    {
        $this->translations = $translations;
    }

    public function addTranslation($dict, $translation)
    {
        if(!array_key_exists($dict, $this->translations[])){
            $this->translations[$dict] = $translation;
        }
    }
}