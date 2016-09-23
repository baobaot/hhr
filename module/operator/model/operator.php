<?php

class operator_model extends ModelRes
{
    public function run($table, $action, $sql) {
        $this->cache = 0;
        $this->setTable($table);
        return $this->__call($action, array($sql));
    }
}