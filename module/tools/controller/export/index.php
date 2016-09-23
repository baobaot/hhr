<?php

class Action
{
    public function delivery_order() {
        $SQL = 'SELECT ' .
               join(',', array(
                   'o.`id`',
                   'od.`status`',
                   'od.`return_cash`',
                   'od.`return_bbcoin`',
                   'od.`submit_time`',
                   'od.`verify_time`',
                   'od.`is_return_cash`',
                   'od.`return_cash_time`',
                   'od.`is_return_bbcoin`',
                   'od.`return_bbcoin_time`',
                   'u.`realname` "user_name"',
                   'u.`mobile` "user_mobile"',
                   'u2.`realname` "agency_name"',
                   'u2.`mobile` "agency_mobile"',
                   's.`title`',
                   's.`title_branch`',
               )) .
               ' FROM `order` o' .
               ' LEFT JOIN `order_delivery_note` od ON od.`order_id`= o.`id`' .
               ' LEFT JOIN `user` u ON o.`user_id`= u.`id`' .
               ' LEFT JOIN `user` u2 ON o.`agency_id`= u2.`id`' .
               ' LEFT JOIN `store` s ON o.`store_id`= s.`id`' .
               ' WHERE o.`delivery_note_status` IS NOT NULL' .
               ' AND u.`is_enable`=1' .
               ' AND s.`is_enable`=1' .
               ' ORDER BY od.`status` ASC, o.`add_time` DESC';
        $order_list = _model('operator')->run('order', 'getAll', $SQL);
        foreach ($order_list as $k => $v) {
            $v['order_number'] = order_helper::order_id_encode($v['id']);
            $v['status_info'] = order_config::$delivery_status[$v['status']];
            if ($v['submit_time'] == '0000-00-00 00:00:00') {
                $v['submit_time'] = '';
            }
            if ($v['verify_time'] == '0000-00-00 00:00:00') {
                $v['verify_time'] = '';
            }
            if ($v['return_cash_time'] == '0000-00-00 00:00:00') {
                $v['return_cash_time'] = '';
            }

            if ($v['return_bbcoin_time'] == '0000-00-00 00:00:00') {
                $v['return_bbcoin_time'] = '';
            }

            $order_list[$k] = parse_param(array_fill_keys(array(
                'order_number',
                'id',
                'status',
                'status_info',
                'return_cash',
                'return_bbcoin',
                'submit_time',
                'verify_time',
                'is_return_cash',
                'return_cash_time',
                'is_return_bbcoin',
                'return_bbcoin_time',
                'title',
                'title_branch',
                'user_name',
                'user_mobile',
                'agency_name',
                'agency_mobile',
            ), ''), $v);
        }

        array_unshift($order_list, array(
            '订单号',
            '订单id',
            '送货单状态',
            '送货单状态描述',
            '将返余额',
            '将返抱抱币',
            '送货单上传时间',
            '审批时间(二审)',
            '是否返余额',
            '余额返还时间',
            '是否返还抱抱币',
            '抱抱币返还时间',
            '门店',
            '门店后缀',
            '掌柜',
            '掌柜手机',
            '合伙人',
            '合伙人手机',
        ));
        //var_dump($order_list);
        _widget('tools.csv')->export('export', $order_list);

    }
}

?>