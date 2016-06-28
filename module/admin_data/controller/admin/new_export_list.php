<?php 
/**
 * alltosun.com 导出Excel
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-3-16 上午10:54:56 $
 * $Id: $
 */


class Action
{
    private $col_arr = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN');
    private static $set_up_time = '2016-02-18 23:59:59';
    private $enable_user_ids = array();
    private $enable_store_ids = array();
    
    
    /**
     * 测试
     */
    public function test_get_store_data_list()
    {
        var_dump(_widget('admin_data.data')->get_store_data_list());
    }
    
    public function get_data()
    {
        $data = _model('admin_dealer_store_device_data_day')->getList(array(1=>1));
        echo '<pre>';
        print_r($data);
    }
    
    /**
     * 获取线上数据
     */
    public function get_data_list()
    {
        echo '<pre>';
        print_r(_model('admin_dealer_store_data_day')->getList(array(1=>1)));
        echo '<hr/>';
        echo '<hr/>';
        print_r(_model('admin_dealer_store_data_week')->getList(array(1=>1)));
        echo '<hr/>';
        echo '<hr/>';
        print_r(_model('admin_dealer_store_data_month')->getList(array(1=>1)));
    }
    
    /**
     * 存入数据表
     */
    public function save_dealer_store_data()
    {
        _widget('admin_data.new_data')->save_dealer_store_data();
        
    }
    
    /**
     * worksheet(工作表)和title_list(标题)和data_list(数据)的个数一一对应
     */
    public function export_list()
    {
        _widget('admin_data.new_data')->export_list(1);
    }
    
}
?>