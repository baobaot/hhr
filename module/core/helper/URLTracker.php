<?php

class URLTracker extends Request
{
    private static $RULE;
    private static $CURRENT;

    public static function rule($rule = array()) {
        if (empty($rule)) {
            return self::$RULE;
        }

        self::$RULE = $rule;
    }

    public static function init(array $rule) {
        self::rule($rule);
        $_vs = array();
        foreach (self::$RULE as $k => $v) {
            $_vs[$k] = parent::Get($k, $v);
        }
        self::$CURRENT = $_vs;
        return self::$CURRENT;
    }

    public static function parse($values = array(), $update = false) {
        if (is_string($values)) {
            parse_str($values, $_Q);
            $values = $_Q;
        }
        $C = parse_param(self::$CURRENT, $values);
        foreach ($C as $k => $v) {
            $C[$k] = self::reflex($v, self::$RULE[$k]);
        }
        if ($update) {
            self::$CURRENT = $C;
        }
        return http_build_query(self::diff($C, self::$RULE));
    }

    public static function set($key, $value, $update = false) {
        return self::parse(array("$key" => $value), $update);
    }

    public static function val($key) {
        return self::$CURRENT[$key];
    }

    public static function diff($from, $against = array()) {
        $_n = array();
        foreach ($from as $k => $v) {
            if (!array_key_exists($k, $against)) {
                $_n[$k] = $v;
            } else {
                // 同为数组
                if (is_array($v) && is_array($against[$k])) {
                    $_cmb = self::diff($v, $against[$k]);
                    if (!empty($_cmb)) {
                        $_n[$k] = $_cmb;
                    }
                } elseif ($v !== $against[$k]) {
                    $_n[$k] = $from[$k];
                }
            }
        }
        return $_n;
    }

    private static function reflex($value, $default = '') {
        if (is_string($default)) {
            return (string)$value;
        }

        if (is_int($default)) {
            return (int)$value;
        }

        if (is_array($default)) {
            return (array)$value;
        }

        if (is_float($default)) {
            return (float)$value;
        }

        return $value;
    }
}