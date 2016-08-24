<?php

class action
{
    public function get_job_list() {

        $job_list = _model('topic_job')->getList(array('status' => 1));
        if (empty($job_list)) {
            $job_list = array();
        }

        api_helper::return_data(0, 'success', array('job_list' => $job_list));
    }
}