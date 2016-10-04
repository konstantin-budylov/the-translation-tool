<?php
/**
 * Created by PhpStorm.
 * User: buddha
 * Date: 04.10.16
 * Time: 16:38
 */

namespace App\Lib\Thl;


class TranslatorResultWord
{
    /**
     * @var string
     */
    public $wylie;

    /**
     * @var string
     */
    public $tibetan;

    /**
     * @var array
     */
    public $translations = [];

    /**
     * @var string
     */
    public $error;

    /**
     * TranslatorResultWord constructor.
     */
    public function __construct()
    {

    }

    /**
     * @return string
     */
    public function getTibetan()
    {
        return $this->tibetan;
    }

    /**
     * @return string
     */
    public function getWylie()
    {
        return $this->wylie;
    }

    /**
     * @param string $wylie
     */
    public function setWylie($wylie)
    {
        $this->wylie = $wylie;
    }

    /**
     * @param string $tibetan
     */
    public function setTibetan($tibetan)
    {
        $this->tibetan = $tibetan;
    }

    /**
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
    public function addTranslation( $dictionary, $translation )
    {
        $dictionariesFound = preg_split('/[, ]/',$dictionary, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($dictionariesFound as $dictionaryName) {
            $dictionaryName = trim(mb_strtolower($dictionaryName));
            if(!isset($this->translations[$dictionaryName])){
                $this->translations[$dictionaryName] = [];
            }
            $this->translations[$dictionaryName][] = $translation;
        }
    }

    /**
     * @return string
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * @param string $status
     */
    public function setError($status)
    {
        $this->error = $status;
    }
}