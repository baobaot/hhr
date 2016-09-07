<?php

/**
 * 发票辅助方法
 * User: xiaolin
 * Date: 16/8/31
 * Time: 上午10:51
 */
class invoice_helper
{
    /**
     * 根据发票的ID获取订单的数量
     * @author xiaolin
     * @date   2016-08-31
     * @return int
     */
    public static function get_order_total_by_invoiceId($invoice_id) {
        return _model('invoice_relation')->getTotal(array(
            'invoice_id' => $invoice_id
        ));
    }

    /**
     * 获取用户可开票金额(上个月剩余额度到今天额度的总和)
     * @author xiaolin
     * @date   2016-08-31
     * @return int
     */
    public static function get_user_invoice_amount($user_id, $object_type = null) {
        $array_type = array();
        if ($object_type) {
            $array_type['object_type'] = $object_type;
        }

        $filter = array(
            'user_id' => $user_id,
            'month' => array(date('Y-m', strtotime('-1 month')), date('Y-m'))
        );
        $filter = array_merge($filter, $array_type);
        api_helper::_p($filter);
        $amount = _model('user_invoice_amount')->getFields('amount', $filter);
        api_helper::_p(DB::lastSQL());
        return format_money(array_sum($amount));
    }

    /**
     * 增加或减少可开发票额度
     * @author xiaolin
     * @date   2016-08-31
     * @return array
     */
    public static function change_user_invoice_amount($user_id, $price, $object_type = null, $operate = '') {
        $price = format_money($price);
        $array_type = array();
        if ($object_type) {
            $array_type['object_type'] = $object_type;
        }

        //增加
        if ($operate == 1) {
            $filter = array(
                'user_id' => $user_id,
                'month' => date('Y-m')
            );
            $filter = array_merge($filter, $array_type);

            $data = _model('user_invoice_amount')->field('id', 'amount')->read($filter);
            //不存在先添加一条记录
            if (!$data) {
                unset($filter);
                $filter = array(
                    'user_id' => $user_id,
                    'month' => date('Y-m'),
                    'amount' => $price,
                    'add_time' => date('Y-m-d H:i:s'),
                    'update_time' => date('Y-m-d H:i:s')
                );
                $filter = array_merge($filter, $array_type);

                _model('user_invoice_amount')->create($filter);
                return array('flag' => 0, 'data' => array());
            }
            $data['amount'] = format_money($data['amount']);
            //存在则修改记录,增加当月的额度
            $data['amount'] += $price;
            _model('user_invoice_amount')->update($data['id'], array(
                'amount' => $data['amount'],
                'update_time' => date('Y-m-d H:i:s')
            ));
            return array('flag' => 0, 'data' => array());
        }

        //减少
        if ($operate == 2) {
            $filter = array(
                'user_id' => $user_id,
                'month' => array(date('Y-m', strtotime('-1 month')), date('Y-m'))
            );
            $filter = array_merge($filter, $array_type);

            $data = _model('user_invoice_amount')->field('id', 'amount')->order('id')->getList($filter);
            $data = format_money($data, 'amount');

            //没有记录说明这两个月没进货,额度为0,不能操作减少
            if (!$data) {
                return array('flag' => 1);
            }

            if ($price > $data[0]['amount']) {
                //如果开票金额大于前一个月的额度,那么先将前一个月额度清零,最后再减少当月的额度
                $log = array();
                if ($data[0]['amount'] != 0.00) {
                    _model('user_invoice_amount')->update($data[0]['id'], array(
                        'amount' => 0,
                        'update_time' => date('Y-m-d H:i:s')
                    ));
                    $log[date('Y-m', strtotime('-1 month'))] = $data[0]['amount'];
                }

                _model('user_invoice_amount')->update($data[1]['id'], array(
                    'amount' => $data[0]['amount'] + $data[1]['amount'] - $price,
                    'update_time' => date('Y-m-d H:i:s')
                ));

                $log[date('Y-m')] = $price - $data[0]['amount'];
                $log = json_encode($log, JSON_BIGINT_AS_STRING | JSON_UNESCAPED_UNICODE);

                return array('flag' => 0, 'data' => $log);
            } else {
                //如果开票金额小于前一个月的额度,那么直接用前一个月的额度减去开票金额即可
                _model('user_invoice_amount')->update($data[0]['id'], array(
                    'amount' => $data[0]['amount'] - $price,
                    'update_time' => date('Y-m-d H:i:s')
                ));

                $log = json_encode(array(date('Y-m', strtotime('-1 month')) => $price), JSON_BIGINT_AS_STRING | JSON_UNESCAPED_UNICODE);
                return array('flag' => 0, 'data' => $log);
            }
        }
    }
}