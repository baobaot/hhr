<?php
/**
* alltosun.com 余额记录列表 user_money_record.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 高昂 (gaoa@alltosun.com) $
* $Date: 2015-7-3 上午9:42:33 $
* $Id: user_money_record.php 156996 2015-12-22 10:13:52Z gaoa $
*/

class user_money_record_widget
{
    // 每页显示条数
    private $per_page = 20;

    public function get_user_money_record_list($user_id, $page_no = 1)
    {
        $record_filter = array();
        $record_filter['user_id'] = $user_id;

        $record_list = get_app_data_list('user_money_record',$record_filter,  'ORDER BY `id` DESC ', $page_no, $this->per_page);
        if (!$record_list) {
            return false;
        }

        $record_list['data'] = user_money_record_helper::user_money_record_format($record_list['data']);
        $record_list['user_money_info'] = array();
        //获取用户的总余额
        $record_list['user_money_info']['user_money'] = user_money_record_helper::get_user_user_money($user_id);
        //获取用户余额等级
        $record_list['user_money_info']['level'] = user_money_record_helper::get_user_user_money_level($record_list['user_money_info']['user_money']);
        //获取到达下一等级仍需的余额数
        $record_list['user_money_info']['user_money_left'] = user_money_record_helper::user_money_left($record_list['user_money_info']['user_money']);
        //获取到达此余额等级的人数
        $record_list['user_money_info']['arrive_level_user_num'] = user_money_record_helper::arrive_level_user_num($record_list['user_money_info']['level']);
        
        
        return $record_list;
    }



    /**
     * 对外的增加余额的接口
     * @param $user_id 当前登陆用户id
     * @param $store_id,店铺的id
     * @param $order_id,订单的id
     * @param $user_money 余额数,如果需要减余额,直接传负数即可
     * @param $res_id 余额类型id(管理员添加是1,进货是2,发货是3,违规是4,用户初始添加余额是5,核销是6,默认是进货2)
     * @param $admin_id, 执行添加余额的用户id(默认是系统添加id=0)
     */
    public function change_user_money($user_id, $store_id, $order_id, $user_money, $res_id = 2, $admin_id = 0)
    {
        if (!$user_id) {
            return '用户id未知';
        }

        if (!$order_id) {
            return '订单id未知';
        }

        if (!$store_id) {
            return '店铺id未知';
        }

        if (!$user_money || !is_numeric($user_money)) {
            return '没有传入余额数,或余额格式错误';
        }

        // 验证当前登陆用户和店铺是否对应
        /* $res = store_helper::get_user_store($user_id);
        if (!$res) {
            return '用户和店铺不对应';
        } */

        // 创建数据
        $user_money_record['user_id']  = $user_id;
        $user_money_record['order_id'] = $order_id;
        $user_money_record['user_money']    = $user_money;
        $user_money_record['admin_id'] = $admin_id;
        $user_money_record['res_id']   = $res_id;
        $user_money_record['add_time'] = date('Y-m-d H:i:s', time());

        $record_id = _model('user_money_record')->create($user_money_record);
        //增加user表中的用户总余额
        $user_info = _uri('user', $user_id);
        
        if ($user_info) {
        	$new_user_money = $user_money + $user_info['user_money'];
            _model('user')->update($user_id, array('user_money'=>$new_user_money));
        } else {
            return '用户不存在';
        }
        
        if ($record_id) {
            return 'success';
        } else {
            return '记录写入错误';
        }
    }

    /**
     * 余额数格式化(@TODO 输入箱数返回余额)
     * @param $user_money
     */

    public function user_money_format($num)
    {
        if (!is_numeric($num)) {
        	return false;
        }
        
        return round($num)*5;
        
    }

    


}