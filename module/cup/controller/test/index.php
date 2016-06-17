<?php
/**
 * alltosun.com  index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2015-12-22 下午5:58:36 $
 * $Id$
 */
class Action
{
    public function wangdk()
    {
//         print _widget('cup')->get_app_dealer_stock(1);
    }

    public function save_init_cup_more()
    {
//         $store_id = 22;
//         $data = array(
//                     1 => 0,
//                     2 => 0,
//                     3 => 0,
//                     4 => 0
//                 );

//         cup_helper::init_store_cup_more($store_id, $data);
    }

    public function __call($action = '', $params = array())
    {
        echo '<pre>';
        //print_r(cup_helper::get_cup_num(100));
       // $data = cup_helper::get_dealer_cup_num(10, 300, array(1=>50, 2=>60, 3=>80, 4=>40, 5=>50, 6=>20), 1);
        // an_dump(cup_helper::save_cup_record(2, 10, $data));


//        $data[1]['box_num']          = 2;
//        $data[1]['box_cup_num']      = 100;
//        $data[1]['cup_num']          = 200;
//        $data[1]['cup2box_num']      = 3.3;
//        $data[1]['box2cup_num']      = 60;
//        $data[1]['true_cup2box_num'] = 4;
//        $data[1]['true_cup_num']     = 240;
//        $data[1]['excess_num']       = 40;
//        $data[1]['less_cup_num']     = 0;
//        $data[1]['store_excess_num'] = 40;

//        $data[2]['box_num']          = 1;
//        $data[2]['box_cup_num']      = 80;
//        $data[2]['cup_num']          = 80;
//        $data[2]['cup2box_num']      = 2.7;
//        $data[2]['box2cup_num']      = 30;
//        $data[2]['true_cup2box_num'] = 3;
//        $data[2]['true_cup_num']     = 90;
//        $data[2]['excess_num']       = 10;
//        $data[2]['less_cup_num']     = 0;
//        $data[2]['store_excess_num'] = 10;



      // print_r($data);
       //cup_helper::save_cup_data(10, $data);
    }

//     public function test1()
//     {
//         $store_id = 10;
//         $cup_type = 1;
//         $num = 1000;
//         an_dump(cup_helper::update_cup_num($store_id, $cup_type, $num));
//     }

//     public function less_cup_num()
//     {
//         $order_id = 148;
//         var_dump(cup_helper::less_cup_num($order_id));
//     }
}