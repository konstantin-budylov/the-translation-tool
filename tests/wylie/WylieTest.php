<?php

/**
 * Project tibetan-translation-tool.
 * @author Konstantin Budylov <k.budylov@gmail.com>
 * @Created 05.10.16 18:48
 *****************************************************************/
class WylieTest extends TestCase
{
    public function testWylie2Unicode()
    {
        $wylie = 'oM aHhU~M` badz+ra gu ru pad+ma sid+dhi hU~M`:';
        $expected = 'ཨོཾ་ཨཿཧཱུྂ་བཛྲ་གུ་རུ་པདྨ་སིདྡྷི་ཧཱུྂ༔';
        $this->assertEquals(\App\Lib\Wylie\Converter::wylie2uni($wylie), $expected);
    }

    public function testUnicode2Wylie()
    {
        $unicode = 'ཨོཾ་ཨཿཧཱུྂ་བཛྲ་གུ་རུ་པདྨ་སིདྡྷི་ཧཱུྂ༔';
        $expected = 'oM aHhU~M` badz+ra gu ru pad+ma sid+dhi hU~M`:';
        $this->assertEquals(\App\Lib\Wylie\Converter::uni2wylie($unicode), $expected);
    }

}