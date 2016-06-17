<?php

/**
* alltosun.com 分类静态方法 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 高昂 (gaoa@alltosun.com) $
* $Date: 2014-8-8 下午12:36:18 $
* $Id$
*/

class user_money_rule_widget
{
    /**
     * 获取余额规则列表
     */
    public function get_user_money_rule_list()
    {
        $list = _model('user_money_rule')->field('question,answer')->getList(array('status'=>1, '`sort` NOT '=>array(0)) , 'ORDER BY `sort` DESC');
        $other_list = _model('user_money_rule')->field('question,answer')->getList(array('status'=>1, '`sort`'=>array(0)), 'ORDER BY `sort` DESC');
        
        $user_money_rule_list = array();
        
        if ($list) {
            $user_money_rule_list['user_money_rule_list'] = $list;
            if ($other_list) {
            	foreach ($other_list as $k=>$v) {
            	    $user_money_rule_list['other_list'][$k]['content'] = $other_list[$k]['question'].' '.$other_list[$k]['answer'];
            	}
            }
            
        	return $user_money_rule_list;
        } else {
            return array();
        }
        
    }
    
}

?>