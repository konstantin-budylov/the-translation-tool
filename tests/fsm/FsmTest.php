<?php

/**
 * Project tibetan-translation-tool.
 * @author Konstantin Budylov <k.budylov@gmail.com>
 * @Created 05.10.16 17:42
 *****************************************************************/
class FsmTest extends TestCase
{
    protected $tableDefault = [
        'start' => [
            '*' => 'end'
        ]
    ];

    /*
    public function testBasicCompleteParsing()
    {
        $source = 'oM aHhU~M` badz+ra gu ru pad+ma sid+dhi hU~M`:';

        $table = new \App\Lib\Fsm\Table();
        $fsm = new \App\Lib\Fsm\Fsm($table);

        $fsm->start($source);

        $actualResult = $fsm->result();
        $actualState = $fsm->state();

        $expectedResult = 'ཨོཾ་ཨཿཧཱུྂ་བཛྲ་གུ་རུ་པདྨ་སིདྡྷི་ཧཱུྂ༔';
        $expectedState = 'end';

        $this->assertInstanceOf('State', $actualState);



        $this->assertEquals($actualResult, $expectedResult);
    }
    */

    public function testFsmReturnTableArray()
    {
        $fsm = new \App\Lib\Fsm\Fsm([]);
        $this->assertInternalType('array', $fsm->getTable());
    }

    public function testFsmEmptyTableOnInit()
    {
        $fsm = new \App\Lib\Fsm\Fsm();
        $this->assertEquals([], $fsm->getTable());
    }

    public function testFsmTableEquals()
    {
        $fsm = new \App\Lib\Fsm\Fsm($this->tableDefault);
        $this->assertEquals($fsm->getTable(), $this->tableDefault);

    }

    public function testFsmStateCodeTypes()
    {
        $fsm = new \App\Lib\Fsm\Fsm();
        $this->assertInstanceOf(\App\Lib\Fsm\State::class, $fsm->getState());
        $type = gettype(\App\Lib\Fsm\Fsm::STATE_INIT);
        $this->assertInternalType($type, $fsm->getState()->getCode(), 'State code is not ['.$type.']');
    }

    public function testFsmInitState()
    {
        $fsm = new \App\Lib\Fsm\Fsm();
        $this->assertEquals(\App\Lib\Fsm\Fsm::STATE_INIT, $fsm->getState()->getCode());
    }

    public function testFsmStartState()
    {
        $fsm = new \App\Lib\Fsm\Fsm();
        $start = $fsm -> start();
        $this->assertInstanceOf(\App\Lib\Fsm\State::class, $start);
        $this->assertEquals(\App\Lib\Fsm\Fsm::STATE_START, $start->getCode(), 'Fsm state must be ['.\App\Lib\Fsm\Fsm::STATE_START.']');
        $this->assertEquals(\App\Lib\Fsm\Fsm::STATE_START, $fsm->getState()->getCode(), 'Fsm state must be ['.\App\Lib\Fsm\Fsm::STATE_START.']');
    }

    //todo: test for fsm processing something
    public function testFsmReturnState()
    {
        $fsm = new \App\Lib\Fsm\Fsm([
            App\Lib\Fsm\Fsm::STATE_START => [
                'e' => App\Lib\Fsm\Fsm::STATE_ERROR,
                '*' => App\Lib\Fsm\Fsm::STATE_END
            ]
        ]);

    }
}
