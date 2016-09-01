<?php

class topic_helper
{
    /**
     * 获取任务列表, ID索引
     *
     * @return multitype
     * @throws AnException
     */
    public static function get_job_list() {
        return api_helper::array_to_filelds_assoc('id', _model('topic_job')->getList(array(1 => 1)));
    }

    /**
     * 获取第一个任务
     *
     * @return int
     * @throws AnException
     */
    public static function get_default_job_id() {
        $info = _model('topic_job')->read(array(1 => 1));
        if ($info) {
            return $info['id'];
        } else {
            return 0;
        }
    }

    /**
     * 获取激活的任务列表
     *
     * @return array
     * @throws AnException
     */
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

    /**
     * 根据id获取任务名称
     *
     * @param int $id
     * @return bool
     * @throws AnException
     */
    public static function get_job_name_by_id($id = 0) {
        if ($id == 0) {
            return false;
        }
        $ret = _model('topic_job')->getFields('name', array('id' => $id));

        return empty($ret) ? false : $ret[0];
    }
}