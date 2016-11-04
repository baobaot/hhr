<?php

class trace_config
{
    const SUCCESS = 0;

    const ERROR_PROCESS = 4000;
    const ERROR_PERMISSION = 4003;

    const FATAL_UNUSUAL = 5000;

    public function CODE($num = 0) {
        return 9000 + intval($num);
    }
}