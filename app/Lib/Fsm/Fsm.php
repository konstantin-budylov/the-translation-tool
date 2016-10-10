<?php

namespace App\Lib\Fsm;


class Fsm
{
    const STATE_INIT = 0;
    const STATE_START = 1;
    const STATE_END = 2;
    const STATE_ERROR = 3;

    /**
     * @var Table
     */
    protected $table;

    /**
     * @var array
     */
    protected $payload = [];

    /**
     * @var State
     */
    protected $currentState;

    /**
     * Fsm constructor.
     * @param Table $table
     */
    public function __construct( array $table = [] )
    {
        $this->table = new Table();
        $this->currentState = new State(self::STATE_INIT);

        if( !empty($table) ){
            $this->table->setTable($table);
        }
    }

    /**
     * @param array $table
     */
    public function setTable( array $table )
    {
        $this->table->setTable($table);
    }

    /**
     * @return Table
     */
    public function getTable()
    {
        return $this->table->getTable();
    }

    /**
     * @return State
     */
    public function start()
    {
        $this->setState(self::STATE_START);

        return $this->currentState;
    }

    public function getState()
    {
        return $this->currentState;
    }

    protected function setState( $state )
    {
        $this->currentState->setCode( $state );
    }

    /**
     * @return string
     */
    public function result()
    {
        return '';
    }


    /**
     * @param Symbol $symbol
     */
    protected function iterate( Symbol $symbol )
    {

    }
}