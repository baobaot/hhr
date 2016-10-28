<?php

/**
 * alltosun.com 核销平台接口 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2015-7-3 上午9:42:33 $
 * $Id$
 */

class Action
{
    private $per_page = 50;

    private $token = '';
    private $user_id = 0;
    private $user_info = array();
    private $api_stat_id = 0;

    public function __construct()
    {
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
     * 获取核销平台的展示列表
     */
    public function get_group_platform_list()
    {
        // 验证接口
        $api_stat_id = api_helper::check_sign(array());
        $platform_list = _widget('group_platform')->get_group_platform_list();

        if ($platform_list) {
            api_helper::return_data(0, 'success', $platform_list, $api_stat_id);
        } else {
            api_helper::return_data(1, '暂无核销记录');
        }
    }

    /**
     * 根据核销码查询核销信息
     * @author xiaolin
     * @date   2016-09-30
     * @return json
     */
    public function get_coupon_by_verification_code() {
        $code = an_request('code');

        //数据必填及格式验证
        $this->validation_code($code);

        //加密参数
        $sign_param = array(
            'code' => $code
        );

        //验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        //此核销码不存在
        //TODO

        //此核销码已过期
        //TODO

        //此核销码已使用
        //TODO

        //获取核销信息
        $data = array(
            'platform_name' => '抱抱堂',
            'good_name' => '抱抱堂爆米花1杯(中杯)',
            'code' => $code,
            'use_time' => '2015.08.22 - 2016.09.08，周一至周五 全天',
            'use_condition' => '无最低消费限制；全场通用，不限品类',
            'bbcoin' => '抱抱币10个',
        );


        //修改核销码状态
        //TODO
        api_helper::return_data(0, 'success', array('data' => $data), $this->api_stat_id);
    }

    /**
     * 确认核销
     * @author xiaolin
     * @date   2016-09-30
     * @return json
     */
    public function make_verification() {
        $code = an_request('code');

        //数据必填及格式验证
        $this->validation_code($code);

        //加密参数
        $sign_param = array(
            'code' => $code
        );

        //验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        //此核销码不存在
        //TODO

        //此核销码已过期
        //TODO

        //此核销码已使用
        //TODO

        //获取核销信息
        $bbcoin = 10;

        bbcoin_helper::change_bbcoin(array(
            'user_id' => $this->user_id,
            'res_id' => bbcoin_config::RES_TYPE_VERIFICATION_REWARD,
            'bbcoin' => intval($bbcoin)
        ));

        //记录核销
        //TODO
        _model('verification_record')->create(array(
            'user_id' => $this->user_id,
            'platform_name' => '抱抱堂',
            'good_name' => '抱抱堂爆米花1杯(中杯)',
            'code' => $code,
            'use_time' => '2015.08.22 - 2016.09.08，周一至周五 全天',
            'use_condition' => '无最低消费限制；全场通用，不限品类',
            'bbcoin' => 10
        ));

        api_helper::return_data(0, 'success', array(), $this->api_stat_id);
    }

    /**
     * 核销记录总数
     * @author xiaolin
     * @date   2016-10-12
     * @return json
     */
    public function verification_record_count() {
        //加密参数
        $sign_param = array();

        // 验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        //查询条件
        $filter['user_id'] = $this->user_id;
        $count = _model('verification_record')->getTotal($filter);

        api_helper::return_data(0, 'success', array('count' => $count), $this->api_stat_id);
    }

    /**
     * 核销记录列表
     * @author xiaolin
     * @date   2016-09-30
     * @return json
     */
    public function verification_record_list() {
        $page_no = an_request('page_no', 1);

        //加密参数
        $sign_param = array(
            'page_no' => $page_no
        );

        // 验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        //查询条件
        $filter['user_id'] = $this->user_id;
        $count = _model('verification_record')->getTotal($filter);
        if (!$count) {
            api_helper::return_data(1, '暂无数据');
        }

        //分页配置
        $pager = new Pager($this->per_page);
        $pager->generate($count);
        $page_arr['page_no'] = $page_no;
        $page_arr['pages'] = $pager->getPages();

        $verification_record_list = _model('verification_record')->getList($filter, 'ORDER BY `id` DESC ' . $pager->getLimit($page_no));

        api_helper::return_data(0, 'success', array('verification_record_list' => $verification_record_list, 'pages' => $page_arr), $this->api_stat_id);
    }

    /**
     * 核销记录详情
     * @author xiaolin
     * @date   2016-09-30
     * @return json
     */
    public function verification_record_detail() {
        $id = an_request('id');

        //核销验记录验证
        $this->validation_verification_record($id);

        //加密参数
        $sign_param = array(
            'id' => $id
        );

        //验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        $res = _uri('verification_record', $id);
        if (!$res) {
            api_helper::return_data(1, '此核销记录不存在');
        }

        api_helper::return_data(0, 'success', array('verification_record' => $res), $this->api_stat_id);
    }
    
    /**
     * 核销码验证
     * @author xiaolin
     * @date   2016-09-30
     * @param  string $code 核销码
     * @return json
     */
    private function validation_code($code) {
        if (!$code) {
            api_helper::return_data(1, '核销码不能为空');
        }
        if (!preg_match('/^\d+$/', $code)) {
            api_helper::return_data(1, '核销码格式不正确');
        }
    }

    /**
     * 核销验记录验证
     * @author xiaolin
     * @date   2016-09-30
     * @param  int $id 核销记录ID
     * @return json
     */
    private function validation_verification_record($id) {
        if (!$id) {
            api_helper::return_data(1, '请选择一条核销记录');
        }
    }
}
?>