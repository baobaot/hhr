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

    public function get_job_list() {

        $job_list = _model('topic_job')->getList(array('status' => 1));
        if (empty($job_list)) {
            $job_list = array();
        }

        api_helper::return_data(0, 'success', array('job_list' => $job_list));
    }

    public function get_store_list() {

        $role_id = user_helper::get_user_role_id($this->user_id);

        switch ($role_id) {
            case user_config::AGENCY:
                $store_list = _model('store')->getList(array('agency_id' => $this->user_id));
                break;
            case user_config::MARKETING:
                $store_list = _model('store')->getList(array('marketing_id' => $this->user_id));
                break;
        }

        $user_info = user_helper::get_user_info($this->user_id);

        $S = array();
        foreach ($store_list as $item) {
            $S[] = array('id' => $item['id'], 'title' => $item['title'] . '-' . $item['title_branch']);
        }

        api_helper::return_data(0, 'success', array('store_list' => $S));
    }
}