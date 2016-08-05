<?php

/**
 * alltosun.com 抱抱币记录方法 bbcoin_record.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2014-8-8 下午12:36:18 $
 * $Id: bbcoin_record_helper.php 156300 2015-12-17 04:13:18Z gaoa $
 */
class bbcoin_helper
{
    /**
     * 判断用户是否打开抱抱币
     */
    public static function is_bbcoin_enable($user_id) {
        if (!$user_id) {
            return 0;
        }

        $user_info = user_helper::get_user_info($user_id);
        if (!$user_info) {
            return 0;
        }

        $role_id = user_helper::get_user_role_id($user_id);

        if ($role_id == user_config::AGENCY) {
            return $user_info['is_bbcoin_enable'];
        } elseif ($role_id == user_config::STORE_MANAGER || $role_id == user_config::STORE_OWNER) {
            $store_info = store_helper::get_user_store($user_id);
            if (!$store_info) {
                $store_info = store_helper::get_store_info_by_user_id($user_id);
            }
            $dealer_info = user_helper::get_user_info($store_info['agency_id']);
            return $dealer_info['is_bbcoin_enable'];
        } else {
            return 0;
        }
    }

    /**
     * 散装货每箱5个包包币
     * @return number
     */
    public static function get_goods_baobaob_num() {
        return 5;
    }

    public static function get_goods_baobaob_num2($num) {
        return 5 * $num;
    }


    /**
     * 格式化抱抱币列表
     * @param unknown_type $data
     */
    public static function bbcoin_record_format($data) {
        $bbcoin_record_list = array();
        if ($data) {
            foreach ($data as $k => $record) {

                $bbcoin_record_list[$k]['user_id'] = $record['user_id'];
                $bbcoin_record_list[$k]['add_time'] = $record['add_time'];
                $bbcoin_record_list[$k]['bbcoin'] = $record['bbcoin'];

                // 减抱抱币
                $bbcoin_record_list[$k]['minus'] = $record['bbcoin'] < 0 ? 1 : 0;

                // 抱抱币类型
                $type_info = _uri('bbcoin_type', $record['res_id']);
                if ($type_info && $type_info['status'] == 1) {
                    $bbcoin_record_list[$k]['res_name'] = $type_info['res_name'];
                } else {
                    $bbcoin_record_list[$k]['res_name'] = '其他途径';
                }

                $bbcoin_record_list[$k]['content'] = '';

                // 获取抱抱币类型 1:后台添加,2;进货 3,发货 4,违规 5,用户初始添加抱抱币 6,核销
                switch ($record['res_id']) {

                    // 1:后台添加
                    case 1:
                        $bbcoin_record_list[$k]['content'] = $type_info['res_name'];
                        break;

                    // 2;进货 3,发货
                    case 2:
                        $order_info = order_helper::get_order_detail($record['order_id']);
                        if ($order_info) {
                            $bbcoin_record_list[$k]['content'] = '订单编号: ' . $order_info['order_no'];
                        }
                        break;
                    case 3:
                        $order_info = order_helper::get_order_detail($record['order_id']);
                        if ($order_info) {
                            $bbcoin_record_list[$k]['content'] = '完成' . $order_info['goods_num'] . '箱发货';
                        }
                        break;
                    case 5:
                        // 用户初始添加抱抱币
                        $bbcoin_record_info = _model('bbcoin_record')->read(array(
                            'user_id' => $record['user_id'],
                            'res_id' => 5
                        ));
                        $bbcoin_record_list[$k]['res_name'] = '用户初始添加' . $bbcoin_record_info['bbcoin'] . '抱抱币';
                        break;
                    case 4:
                        //违规(没有抱抱币子类型,只是违规)
                        break;
                    case 6:
                        // 核销
                        $vocher_record_info = _model('store_verify_vocher_record')->read(array(
                            'user_id' => $record['user_id'],
                            'add_time' => $record['add_time']
                        ));
                        if ($vocher_record_info) {
                            $bbcoin_record_list[$k]['content'] = '优惠码: ' . $vocher_record_info['discount_code'];
                        }
                        break;
                    default:
                        //此处判断违规(有子类型)
                        //通过res_id获取父级id
                        $bbcoin_type_info = _model('bbcoin_type')->read(array(
                            'parent_id' => 4,
                            'id' => $record['res_id']
                        ));
                        if ($bbcoin_type_info) {
                            $bbcoin_record_list[$k]['content'] = $bbcoin_type_info['res_name'];
                        }
                        break;
                }
            }
            return $bbcoin_record_list;
        }
        return false;
    }

    /**
     * 通过订单id获取抱抱币的数量
     */
    public static function get_bbcoin_by_order_id($order_id) {
        if (!$order_id) {
            return 0;
        }

        // 获取此订单的散装订单商品列表信息
        // 统计所有是散装的商品id
        $goods_ids = _model('goods')->getFields('id', array('category_id' => 1));
        $order_relation_list = order_helper::get_order_relation_by_order_id($order_id, '', array(
            'order_id' => $order_id,
            'goods_id' => $goods_ids
        ));
        if (!$order_relation_list) {
            return 0;
        }

        // 散装商品箱数
        $goods_num = 0;
        foreach ($order_relation_list as $k => $v) {
            $goods_num += $v['goods_num'];
        }

        $bbcoin_rate = bbcoin_helper::get_goods_baobaob_num();
        return $bbcoin_rate * $goods_num;
    }

    /**
     * 通过订单id增加用户抱抱币,返回增加的抱抱币数
     * @param unknown $order_id
     */
    public static function add_bbcoin($order_id) {
        if (!$order_id) {
            return 0;
        }

        $order_info = order_helper::get_order_info($order_id);
        if (!$order_info) {
            return 0;
        }

        $bbcoin_num = $order_info['bbcoin'];
        if (!$bbcoin_num) {
            return 0;
        }

        $type = $order_info['type'];
        $progress = $order_info['progress'];
        $user_id = $order_info['user_id'];
        $user_info = user_helper::get_user_info($user_id);
        $role_id = user_helper::get_user_role_id($user_id);

        // 如果是合伙人则增加其抱抱币的总限额数 ,如果是商家则根据订单状态(暂定只在确认到货之后)增加其抱抱币
        /**
         * 先判断是否允许使用抱抱币 如果允许
         *      判断如果是合伙人则增加抱抱币限额
         *      如果是商家则增加抱抱币余额, 并增加合伙人已发抱抱币
         * 如果不允许使用抱抱币,返回0
         */
        if ($order_info['is_bbcoin_enable']) {
            if ($role_id == user_config::AGENCY) {
                $order_total_bbcoin = $user_info['order_total_bbcoin'] + $bbcoin_num;
                user_helper::update_user_info($user_id, array('order_total_bbcoin' => $order_total_bbcoin));
                // @TODO 增加抱抱币总额是否需要记录到增加抱抱币的记录中
                return $bbcoin_num;
            } elseif ($role_id == user_config::STORE_MANAGER || $role_id == user_config::STORE_OWNER) {
                // 如果是第一家分店,则抱抱币加给总店
                $store_info = store_helper::get_store($order_info['store_id']);
                if ($store_info['store_order'] == 1) {
                    $user_id = $store_info['owner_id'];
                    $user_info = user_helper::get_user_info($user_id);
                }
                $bbcoin = $user_info['bbcoin'] + $bbcoin_num;
                user_helper::update_user_info($user_id, array('bbcoin' => $bbcoin));
                bbcoin_helper::add_bbcoin_record($user_id, $bbcoin);
                // 增加所属合伙人的已发抱抱币总量
                $dealer_info = user_helper::get_user_info($order_info['agency_id']);
                $sell_store_bbcoin = $dealer_info['sell_store_bbcoin'] + $bbcoin;
                user_helper::update_user_info($order_info['agency_id'], array('sell_store_bbcoin' => $sell_store_bbcoin));
                return $bbcoin_num;
            } else {
                return 0;
            }
        } else {

            return 0;
        }

    }

    /**
     * 打开抱抱币使用限制(是否是打开合伙人的抱抱币则合伙人旗下的门店都打开,还是自己是自己的限制?@TODO)
     */
    public static function open_bbcoin_limit($dealer_id) {
        // 暂定为打开合伙人的限制则打开旗下所有商家的限制
        //         $store_list = store_helper::get_store_list_by_dealer_id($dealer_id);
        //         $user_store_list = store_helper::get_user_store_list_by_id($dealer_id, 0);
        $time = date('Y-m-d H:i:s');
        //         if ($store_list) {
        //             foreach ($store_list as $k=>$v) {
        //                 user_helper::update_user_info($v['user_id'], array('is_bbcoin_enable'=>1, 'open_bbcoin_time'=>$time));
        //             }
        //         }
        //         if ($user_store_list) {
        //             foreach ($user_store_list as $k=>$v) {
        //                 user_helper::update_user_info($v['user_id'], array('is_bbcoin_enable'=>1, 'open_bbcoin_time'=>$time));
        //             }
        //         }

        user_helper::update_user_info($dealer_id, array('is_bbcoin_enable' => 1, 'open_bbcoin_time' => $time));
    }

    /**
     * 增加抱抱币记录(默认是确认到货增加抱抱币)
     */
    public static function add_bbcoin_record($param = array()) {

        $rule = array(
            'user_id' => null,
            'role_id' => 0,
            'admin_id' => 0,
            'bbcoin' => 0,
            'add_time' => datetime(),
            'res_id' => 2,
            'order_id' => 0,
            'extra' => '',
        );

        $record = parse_param($rule, $param);

        if (!$record['user_id']) {
            return false;
        }

        if ($record['admin_id'] > 0) {
            $record['role_id'] = user_helper::get_user_role_id($record['admin_id']);
        }

        $res = _model('bbcoin_record')->create($record);

        return $res ? true : false;
    }

    /**
     * 变更抱抱币
     *
     * @param {array}
     *  => {integer} user_id 当前登陆用户id
     *  => {integer} store_id 店铺的id
     *  => {integer} order_id 订单id
     *  => {integer} bbcoin 抱抱币数,如果需要减抱抱币,直接传负数即可
     *  => {integer} res_id 抱抱币类型id 参考 bbcoin_type
     *  => {integer} admin_id 管理员id
     *  => {integer} role_id 角色id
     *  => {string} extra 备注
     * @return {boolean}
     * @throws AnException
     */
    public static function change_bbcoin($param = array()) {

        $rule = array(
            'user_id' => null,
            'admin_id' => 0,
            'bbcoin' => 0,
            'res_id' => bbcoin_config::RES_TYPE_PURCHASE, // 默认进货
            'order_id' => 0,
            'extra' => '',
        );

        $data = parse_param($rule, $param);

        if (!$data['user_id'] || !is_numeric($data['bbcoin'])) {
            return false;
        }

        $user_info = user_helper::get_user_info($data['user_id']);
        if (!$user_info) {
            return false;
        }

        $new_bbcoin = $data['bbcoin'] + $user_info['bbcoin'];

        if ($new_bbcoin < 0) {
            $new_bbcoin = 0;
        }

        // if ($data['bbcoin'] != 0) {
        $res = user_helper::update_user_info($data['user_id'], array(
            'bbcoin' => $new_bbcoin,
            'update_time' => datetime()
        ));
        if (!$res) {
            return false;
        }
        // }

        // 仅仅是记录一下
        self::add_bbcoin_record($data);

        return true;
    }

    public static function get_bbcoin_by_user_id($user_id) {
        return _uri('user', $user_id, 'bbcoin');
    }
}

?>