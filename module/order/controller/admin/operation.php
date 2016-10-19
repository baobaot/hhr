<?php

class action
{
    public function DEALER_ACTION_MINUS() {

        $order_id = Request::Post('order_id', 0);

        if (!$order_id) {
            return_data(1, '无效的订单');
        }

        $order_info = _uri('order', $order_id);
        $user_info = _uri('user', $order_info['user_id']);

        $price = $order_info['price'];
        $paied = $order_info['pay_user_money'];
        $need_to_pay = $price - $paied;
        $money = $user_info['user_money'];

        if ($money < $need_to_pay) {
            return_data(2, "用户余额不足, 请充值");
        }

        $info = array(
            'pay_user_money' => $price,
            'progress' => order_config::DEALER_WAIT_CONFIRM,
        );

        $ret = _model('order')->update(array('id' => $order_info['id']), $info);

        if ($ret) {

            // 扣余额
            user_money_helper::change_user_money(array(
                'user_id' => $user_info['id'],
                'user_money' => -1 * $need_to_pay,
                'order_id' => $order_info['id'],
                'admin_id' => user_helper::get_user_id(),
                'res_id' => user_money_config::RES_TYPE_MINUS,
            ));

            // 创建记录
            order_helper::record_dealer_order_operation($order_info['id'], $info['progress'], order_config::DEALER_ACTION_MINUS);

            return_data(0, '扣款成功');
        }

        return_data(1, '操作失败, 请稍后重试');
    }

    public function DEALER_ACTION_ADD_GOODS() {

        $order_id = Request::Post('order_id', 0);
        $note = Request::Post('note', '');

        if (!$order_id) {
            return_data(1, '无效的订单');
        }

        $note = trim($note);

        if (!$note) {
            return_data(2, '备注不可为空');
        }

        $order_info = _uri('order', $order_id);
        $origin_note = $order_info['note'];

        $info = array(
            'note' => $note,
        );

        $ret = _model('order')->update(array('id' => $order_info['id']), $info);

        if ($ret) {
            // 创建记录
            order_helper::record_dealer_order_operation($order_info['id'], order_config::DEALER_WAIT_CONFIRM, order_config::DEALER_ACTION_ADD_GOODS, json_encode(array(
                $order_info,
                $info
            )));
            return_data(0, '添加成功');
        }

        return_data(1, '操作失败, 请稍后重试');
    }
}

?>