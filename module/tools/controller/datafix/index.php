<?php

class Action
{
    public function goods_category() {
        return false;
        //        $list = _model('category')->getList(array(
        //            'res_name' => 'goods'
        //        ));
        //        var_dump($list);
        //        if (0 == _model('goods_category')->getTotal(array('1' => 1))) {
        //            foreach ($list as $item) {
        //                _model('goods_category')->create(parse_param(array_fill_keys(array(
        //                    'id',
        //                    'title',
        //                    'parent_id',
        //                    'status',
        //                    'add_time',
        //                ), ''), $item));
        //            }
        //            var_dump('success!');
        //        }
    }

    // 移动门店抱抱币/余额至门店的第一分店
    public function store_money_bbcoin() {

        return false;
        /*
                $verify = Request::Get('verify', 0);

                $first_store = _model('store')->getList(array('store_order' => '1', 'status > ' => '0', 'is_enable' => '1'));

                foreach ($first_store as $item) {
                    $user_info = _uri('user', $item['owner_id']);
                    if ($user_info['bbcoin'] > 0 || $user_info['user_money'] > 0) {
                        var_dump($user_info['id'], $user_info['bbcoin'], $user_info['user_money']);
                        if ($verify == 1) {
                            _model('user')->update($item['user_id'], array(
                                'bbcoin' => $user_info['bbcoin'],
                                'user_money' => $user_info['user_money']
                            ));
                        }
                    }
                }
        */
        //var_dump($first_store);
    }

    public function return_owns_money() {

        return false;
        /*
                $order_delivery_note_list = _model('order_delivery_note')->getList(array(1 => 1));
                $order_delivery_note_list = api_helper::array_to_filelds_assoc('order_id', $order_delivery_note_list);
                $order_ids = array_keys($order_delivery_note_list);
                $order_list = _model('order')->getList(array('id' => $order_ids));

                $owned_order_list = array();
                $charge_order_list = array();
                foreach ($order_list as $order_detail) {
                    $store_info = store_helper::get_store($order_detail['store_id']);
                    $agency_info = user_helper::get_user_info($order_detail['agency_id']);

                    if ($store_info['is_allow_credit'] == 1 && $order_detail['is_ious'] == 1 && $order_detail['is_pay'] == 1) {
                        if ($order_detail['delivery_note_status'] == 4) {
                            $owned_order_list[] = array($order_detail['id'], $order_detail['agency_id'], $store_info['title']);

                            $order_delivery_note = $order_delivery_note_list[$order_detail['id']];

                            $set_delivery = array();

                            // 下发余额
                            if ($order_delivery_note['is_return_cash'] != 1) {
                                $return_cash = $order_delivery_note['return_cash'];
                                $extra = '白条支付自动返还，金额 ' . $return_cash . ';';

                                // user_id: 合伙人
                                user_money_helper::change_user_money(array(
                                    'user_id' => $order_detail['agency_id'],
                                    'user_money' => $return_cash,
                                    'order_id' => $order_detail['id'],
                                    'store_id' => $order_detail['store_id'],
                                    'res_id' => 10,
                                    'role_id' => user_helper::get_admin_role_id(),
                                    'admin_id' => user_helper::get_admin_id(),
                                    'extra' => $extra,
                                ));

                                $set_delivery['return_cash_time'] = datetime(); // 下发余额时间
                                $set_delivery['is_return_cash'] = 1; // 标识已下发余额
                            }

                            if ($order_delivery_note['is_return_bbcoin'] != 1) {
                                $return_bbcoin = $order_delivery_note['return_bbcoin'];
                                $extra = '白条支付自动返还，数量 ' . $return_bbcoin . ';';

                                // user_id: 合伙人
                                bbcoin_helper::change_bbcoin(array(
                                    'user_id' => $order_detail['agency_id'],
                                    'bbcoin' => $return_bbcoin,
                                    'order_id' => $order_detail['id'],
                                    'store_id' => $order_detail['store_id'],
                                    'res_id' => 10,
                                    'role_id' => user_helper::get_admin_role_id(),
                                    'admin_id' => user_helper::get_admin_id(),
                                    'extra' => $extra,
                                ));

                                $set_delivery['return_bbcoin_time'] = datetime(); // 下发的抱抱币时间
                                $set_delivery['is_return_bbcoin'] = 1; // 标识已下发抱抱币
                            }


                            echo join(',', array(
                                order_helper::order_id_encode($order_detail['id']),
                                $store_info['title'] . $store_info['title_branch'],
                                $agency_info['realname'],
                                '开启账期成功',
                                $order_delivery_note['return_cash'],
                                $order_delivery_note['return_bbcoin']
                            ));

                            if (!empty($set_delivery)) {
                                _model('order_delivery_note')->update(array('order_id' => $order_detail['id']), $set_delivery);
                            }
                            _model('order')->update(array('id' => $order_detail['id']), array('is_ious' => 1));

                        } elseif ($order_detail['delivery_note_status'] < 2) {
                            $charge_order_list[] = array($order_detail['id'], $order_detail['agency_id'], $store_info['title']);
                            echo join(',', array(
                                order_helper::order_id_encode($order_detail['id']),
                                $store_info['title'] . $store_info['title_branch'],
                                $agency_info['realname'],
                                '开启账期成功',
                            ));
                            _model('order')->update(array('id' => $order_detail['id']), array('is_pay' => 0, 'is_ious' => 1));
                        }

                        echo '<br/>';
                    }
                }
        */
    }
}