<?php
/**
 * Created by PhpStorm.
 * User: buddha
 * Date: 05.10.16
 * Time: 16:54
 */

namespace App\Lib\Fsm;

/**
 * FSM table of transitions
 * @package App\Lib\Fsm
 */
class Table
{
    protected $table = [];

    /**
     * Table constructor.
     * @param array $table
     */
    public function __construct( array $table = [] )
    {
        $this->table = $table;
    }

    /**
     * @param array $table
     */
    public function setTable($table)
    {
        $this->table = $table;
    }

    /**
     * @return array
     */
    public function getTable()
    {
        return $this->table;
    }

    public function transitionExists( $state, $symbol )
    {

    }

    //todo: add transition to table
    public function addTransition($state, $symbol, $transition)
    {

    }
}