<?php

class action
{
    private $user_id = 0;
    private $user_info = array();

    public function __construct() {
        $this->token = an_request('token');
        if ($this->token) {
            $user_info = user_helper::get_user_info_by_token($this->token);
            if ($user_info && $user_info['status'] == 1) {
                $this->user_id = $user_info['id'];
                $this->user_info = $user_info;
            }
        }
    }

    /**
     * 获取任务列表
     *
     * @throws AnException
     */
    public function get_job_list() {
        $actived_list = topic_helper::get_actived_job_list();
        if (!empty($actived_list)) {
            foreach ($actived_list as $k => $job) {
                $actived_list[$k]['remaining'] = ceil((strtotime($job['end_date']) - time()) / 86400);
            }
        }
        api_helper::return_data(0, 'success', array('job_list' => $actived_list));
    }

    /**
     * 获取门店列表
     *
     * @throws AnException
     */
    public function get_store_list() {

        if ($this->user_id == 0) {
            api_helper::return_data(1, '身份错误');
        }

        //api_helper::check_sign(array());

        $role_id = user_helper::get_user_role_id($this->user_id);

        switch ($role_id) {
            case user_config::AGENCY:
                $user_store_list = _model('user_store')->getList(array('agency_id' => $this->user_id));
                $store_list = _model('store')->getList(array('agency_id' => $this->user_id));
                break;
            case user_config::MARKETING:
                $user_store_list = _model('user_store')->getList(array('marketing_id' => $this->user_id));
                $store_list = _model('store')->getList(array('marketing_id' => $this->user_id));
                break;
        }

        $sl_index = array();
        foreach ($store_list as $store) {
            $sl_index[$store['owner_id']][] = parse_param(array(
                'id' => '',
                'title' => '',
                'title_branch' => '',
            ), $store);
        }

        $S = array();
        foreach ($user_store_list as $user_store) {
            if (isset($sl_index[$user_store['user_id']])) {
                $S[] = parse_param(array(
                    'id' => '',
                    'title' => '',
                    'store_num' => '',
                    'store_list' => '',
                ), $user_store, array(
                    'store_num' => count($sl_index[$user_store['user_id']]),
                    'store_list' => $sl_index[$user_store['user_id']],
                ));
            }
        }

        //        $user_info = user_helper::get_user_info($this->user_id);

        api_helper::return_data(0, 'success', array('user_store_list' => $S));
    }
}