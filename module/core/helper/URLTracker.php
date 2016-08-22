<?php

class URLTracker extends Request
{
    private static $RULE;
    private static $CURRENT;

    /**
     * set/get rule
     *
     * @param array $rule
     * @return mixed
     */
    public static function rule($rule = array()) {
        if (empty($rule)) {
            return self::$RULE;
        }

        self::$RULE = $rule;
    }

    /**
     * initialize
     *
     * @param array $rule
     * @return array
     */
    public static function init(array $rule) {
        self::rule($rule);
        $_vs = array();
        foreach (self::$RULE as $k => $v) {
            $_vs[$k] = parent::Get($k, $v);
        }
        self::$CURRENT = $_vs;
        return self::$CURRENT;
    }

    /**
     * parse query args and return query string
     *
     * @param array $values
     * @param bool $update
     * @return string
     */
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

    /**
     * a single version of self::parse
     *
     * @param $key
     * @param $value
     * @param bool $update
     * @return string
     */
    public static function set($key, $value, $update = false) {
        return self::parse(array("$key" => $value), $update);
    }

    /**
     * drop query args and return query string
     */
    public static function drop($key) {
        $C = self::$CURRENT;
        if (isset(self::$CURRENT[$key])) {
            $C[$key] = self::$RULE[$key];
        }
        return http_build_query(self::diff($C, self::$RULE));
    }

    /**
     * get current value by key
     *
     * @param $key
     * @return mixed
     */
    public static function val($key, $member = null) {
        if (is_array(self::$CURRENT[$key]) && $member !== null) {
            return self::$CURRENT[$key][$member];
        } else {
            return self::$CURRENT[$key];
        }
        return null;
    }

    /**
     * deff
     *
     * @param $from
     * @param array $against
     * @return array
     */
    public static function diff($from, $against = array()) {
        $_n = array();
        foreach ($from as $k => $v) {
            if (!array_key_exists($k, $against)) {
                $_n[$k] = $v;
            } else {
                // they are all array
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

    /**
     * convert types
     *
     * @param $value
     * @param string $default
     * @return array|float|int|string
     */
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