<?php
/**
 * alltosun.com 测试事务  test.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-30 下午3:53:39 $
 * $Id$
 */

/**
 * 默认事务默认表
CREATE TABLE `ts` (
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='事务表';

ALTER TABLE `ts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `ts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
 */
class Action
{
    public function __call($action = '', $params = array())
    {
        ts_helper::begin();
        try {

            $data['title']      = '测试事务';
            $data['res_name']   = 'wangdk';
            $data['res_id']     = 10;
            $data['start_time'] = date('Y-m-d H:i:s');
            $data['end_time']   = date('Y-m-d H:i:s');

            $todo_id = ts_helper::_model('todo')->create($data);

            $info['todo_id']  = $todo_id;
            $info['user_id']  = 2;
            $info['res_name'] = 'wangdk';

            ts_helper::_model('todo_list')->create($info);
            ts_helper::_model('todo')->commit();

        } catch (Exception $e) {
            ts_helper::trace_log($e);
            ts_helper::rollback();
        }
    }
}