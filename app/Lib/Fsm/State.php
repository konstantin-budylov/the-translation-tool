<?php
/**
 * Created by PhpStorm.
 * User: buddha
 * Date: 05.10.16
 * Time: 16:47
 */

namespace App\Lib\Fsm;

//FSM State
class State
{
    protected $code;

    public function __construct( $code )
    {
        $this->code = $code;
    }

    /**
     * @return mixed
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * @param mixed $code
     */
    public function setCode($code)
    {
        $this->code = $code;
    }
}