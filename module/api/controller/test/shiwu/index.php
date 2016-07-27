<?php 
use Acme\tester;
/**
 * alltosun.com 测试事物
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-3-30 下午5:59:42 $
 * $Id: $
 */

class Action
{
    public function __construct($action = '', $params = array())
    {
            if ($params == 'test_delete') {
                echo '<pre>';
                var_dump($_REQUEST);
            }
    }
    
    public function __destruct(){
        echo '<pre>';
        var_dump($_REQUEST);
        var_dump($GLOBALS);
        var_dump($_SESSION);
    }
    
    public function test_shiwu()
    {
        echo '<pre>';
        ts_helper::begin();
        try {
            $data['title']      = '测试事务';
            $data['res_name']   = 'wangdk';
            $data['res_id']     = 10;
            $data['start_time'] = date('Y-m-d H:i:s');;
            $data['end_time']   = date('Y-m-d H:i:s');
    
            $todo_id = ts_helper::_model('todo')->create($data);
    
            $info['todo_id']  = $todo_id;
            $info['user_id']  = 2;
            $info['res_name'] = 'asdfas';
            // $info = array();
            // $info['res_name2'] = 'sdad';
            
            $res_id = ts_helper::_model('todo_list')->create(1, $info);
            echo $res_id;
            if (!$res_id) {
                ts_helper::rollback();
            } else {
                ts_helper::_model('todo')->commit();
                echo 'success';
            }
            
        } catch (Exception $e) {
            
            ts_helper::trace_log($e, 1);
            ts_helper::rollback();
            echo 'rollback';
        }
    }

    public function test_delete()
    {
        var_dump(_model('todo')->delete(array('id'=>6)));
    }
}

?>