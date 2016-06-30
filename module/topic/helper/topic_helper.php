<?php
/**
 * alltosun.com 专题函数库 topic_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 李维 (liw@alltosun.com) $
 * $Date: 2015-3-16 下午7:11:46 $
 * $Id$
*/

class topic_helper
{
    /**
     * 图片正则
     */
    public static $img_reg = '/<img.*?src=[\'|\"](.*?)[\'|\"].*?[\/]?>/i';


    /**
     * 是否是macosx
     */
    public static function is_mac()
    {
        if(!empty($_SERVER["HTTP_USER_AGENT"]) && stripos($_SERVER["HTTP_USER_AGENT"], 'Mac OS X') !== false) {
            return true;
        }
        return false;
    }

    /**
     * 替换2倍图片
     * $content 替换的内容
     * $img_root 图片跟路径 ROOT_PATH.
     */
    public static function replace_2x_image($tpl, $tpl_2x_path) {
        $content = file_get_contents($tpl);
        if(!$content) {
            return '';
        }

        $matches = array();
        if(!preg_match_all(self::$img_reg, $content, $matches) || empty($matches[1])) {
            return '';
        }

        // matches[1]
        foreach ($matches[1] as $k=>$src) {
            $file_full_name = str_replace('{$smarty.const.STATIC_URL}', ROOT_PATH, $src);
            $file_name      = substr($src, strrpos($src, '/')+1);
            list($prefix, $suffix) = explode('.', $file_name);
            $file_2x_name      = $prefix.'-2x.'.$suffix;
            $file_2x_full_name = substr($file_full_name, 0, strrpos($file_full_name, '/')) . '/2x/'.$file_2x_name;
            $src_2x            = substr($src, 0, strrpos($src, '/')) . '/2x/'.$file_2x_name;

            if(!file_exists($file_2x_full_name)) {
                echo "FILE_NOT_EXISTS: $file_2x_full_name\n";
                continue;
            }
            list($width, $height, $type, $attr) = getimagesize($file_2x_full_name);
            $attr = 'width="'.($width/2).'"';
            //$img = '<img src="'.$src_2x.'" '.$attr.' />';

            $img = preg_replace('/src=[\'|\"].*?[\'|\"]/', 'src="'.$src_2x.'" '.$attr, $matches[0][$k]);

            echo "\nIMG_REPLACE: ".$matches[0][$k]."\n->\n".$img . "\n\n";

            $content = str_replace($matches[0][$k], $img, $content);
        }

        $tpl_2x = $tpl_2x_path.'/' .substr($tpl, strrpos($tpl, '/')+1);

        file_put_contents($tpl_2x, $content);
    }
}
?>