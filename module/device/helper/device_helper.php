<?php

class device_helper
{
    public static function code_generate() {
        $args = func_get_args();
        $res = '';
        foreach ($args as $value) {
            if (0 === strpos($value, '::')) {
                list($call, $len) = explode('|', substr($value, 2));
                $res .= call_user_func(array('self', $call), intval($len));
            } else {
                list($val, $len) = explode('|', $value);
                $res .= sprintf("%0${len}d", $val);
            }
        }

        return $res;
    }

    public static function RAND($length = 10) {
        return mt_rand(pow(10, $length - 1), pow(10, $length) - 1);
    }
}