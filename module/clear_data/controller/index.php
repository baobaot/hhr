<?php
/**
* alltosun.com  清楚数据控制器
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2016-01-12 12:09:54 $
* $Id$
*/

class Action
{

    private $table_list;
    private $delete_table_list;

    public function __construct()
    {
        $this->table_list = clear_data_config::$table_list;
        $this->delete_table_list = clear_data_config::$delete_table_list;
    }

    public function __call($action = '', $param = array()) {

    }

//     public function clear()
//     {
//             $table_list = $this->table_list;
//             foreach ($table_list as $key => $value) {
//                 $sql = 'TRUNCATE TABLE `'.$value.'`';

//                 $affected = _model('order')->query($sql);
//                 if($affected) {
//                     echo $value."---success<br />";
//                 } else {
//                     echo $value."---error<br />";
//                 }
//             }
//     }


//     public function delete()
//     {
//             $delete_table_list = $this->delete_table_list;

//             foreach ($delete_table_list as $key => $value) {
//                 if($value == 'user') {
//                     $filter = array(
//                             'id !=' => 1
//                     );
//                     $affected = _model($value)->delete($filter);
//                 } elseif ($value == 'role_user') {
//                     $filter = array(
//                             'user_id !=' => 1
//                     );
//                     $affected = _model($value)->delete($filter);
//                 }
//                 if($affected) {
//                     echo $value."---success<br />";
//                 } else {
//                     echo $value."---error<br />";
//                 }
//             }
//     }

}

?>