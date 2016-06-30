<?php 
/**
 * alltosun.com  play_list_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王磊 (wangl@alltosun.com) $
 * $Date: 2015-12-16 上午11:52:55 $
*/
class play_list_helper
{
    /**
     * 判断节目单中是否存在某个素材
     * @param int $material_id  素材id
     * @param int $play_list_id 节目单id
     * @retur bool 存在返回true, 不存在返回false
     */
    public static function material_is_in_play_list($material_id, $play_list_id)
    {
        if (!$material_id || !$play_list_id) {
            return 0;
        }
        $filter = array('play_list_id'=>$play_list_id, 'material_id'=>$material_id);
        return (bool)_uri('play_material', $filter);
        //an_dump(_uri('play_material', $filter));
    }
}
?>