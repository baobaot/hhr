<?php

class topic_helper
{
    public static function get_job_list() {
        return api_helper::array_to_filelds_assoc('id', _model('topic_job')->getList(array(1 => 1)));
    }

    public static function get_default_job_id() {
        $info = _model('topic_job')->read(array(1 => 1));
        if ($info) {
            return $info['id'];
        } else {
            return 0;
        }
    }

    public static function get_actived_job_list() {
        $today = date('Y-m-d');
        $filter = array();

        $filter['start_date <= '] = $today;
        $filter['end_date >= '] = $today;

        $list = _model('topic_job')->getList($filter);
        if (!empty($list)) {
            return $list;
        } else {
            return array();
        }
    }
}