<?php

class Action
{
    public function index() {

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
        //var_dump($first_store);
    }
}