<?php


namespace App\Lib\Wylie;


class Converter
{
    /**
     * Convert wylie string to tibetan unicode
     *
     * @param $wylie
     * @return string
     * @throws \RuntimeException
     */
    public static function wylie2uni( $wylie )
    {
        return $wylie;
    }

    /**
     * Convert tibetan unicode string to wylie format
     *
     * @param string $unicode
     * @return string
     * @throws \RuntimeException
     */
    public static function uni2wylie( $unicode )
    {
        return $unicode;
    }
}