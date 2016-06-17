<?php
/**
 * alltosun.com  aliyun_sso_config.php
* ============================================================================
* 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 王德康 (wangdk@alltosun.com) $
* $Date: 2016-1-6 下午2:28:49 $
* $Id$
*/
class aliysso_config
{
    // 阿里云 access_id
    const OSS_ACCESS_ID = 'oltB7YdChsg07N8r';

    // 阿里云 access_key
    const OSS_ACCESS_KEY = '0VY9Rb1wLUpquxmj7OdZ5EzoHqJ6ve';

    // 阿里云 Bucket 自定义的域名
    const OSS_ENDPOINT = 'baobaotang.oss-cn-beijing.aliyuncs.com';

    // 阿里云 Bucket
    const OSS_BUCKET = 'baobaotang';

    const OSS_THUMB_SEPARATOR = '@';

    const OSS_CND_HOST = 'http://thumb.img.baobaot.com';

    // 缩略图配置
    public static $oss_thumbs  = array(
                'small' => '1e_1c_0o_0l_400h_400w_90q.src',
                'store-small' => '0o_0l_100w_72q.src'
            );
}