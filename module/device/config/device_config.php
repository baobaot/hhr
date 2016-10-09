<?php

/**
 * Class device_config
 *
 * 设备配置
 */
class device_config
{
    public static $STATUS = array(
        0 => '未激活',
        1 => '停用',
        2 => '已绑定',
        3 => '损坏',
        4 => '已发货',
        5 => '入库',
        6 => '生产完成',
    );

    /**
     * @var array
     *
     * prefix     编号前缀
     * id         类型唯一识别, res_name (即将废弃)
     * class      设备类型, 用于自动生成算法
     * name       设备名称
     * bindable   绑定
     * table      表名称 (即将废弃)
     */
    public static $TYPES = array(
        'ZX' => array(
            'prefix' => 'ZX',
            'id' => 'old_machine',
            'class' => 'WARMER_BOX',
            'name' => '一代保温箱',
            'bindable' => 1,
            'table' => 'machine'
        ),
        'MX' => array(
            'prefix' => 'MX',
            'id' => 'machine',
            'class' => 'WARMER_BOX',
            'name' => '二代保温箱',
            'bindable' => 1,
            'table' => 'machine'
        ),
        'FX' => array(
            'prefix' => 'FX',
            'id' => 'warmer_IV',
            'class' => 'WARMER_BOX',
            'name' => '四代保温箱',
            'bindable' => 1,
            'table' => 'device'
        ),
        'AD' => array(
            'prefix' => 'AD',
            'id' => 'adbox',
            'class' => 'AD_BOX',
            'name' => '广告机',
            'bindable' => 1,
            'table' => 'adbox'
        ),
        'TA' => array(
            'prefix' => 'TA',
            'id' => 'game_table',
            'class' => 'AD_BOX',
            'name' => '游戏桌',
            'bindable' => 1,
            'table' => 'game_table'
        ),
        'OS' => array(
            'prefix' => 'OS',
            'id' => 'ibeacon',
            'class' => 'IBEACON',
            'name' => '外置摇一摇设备',
            'bindable' => 1,
            'table' => 'ibeacon'
        ),
        'CS' => array(
            'prefix' => 'CS',
            'id' => 'TMS',
            'class' => 'IBEACON',
            'name' => '影院摇一摇设备',
            'bindable' => 1,
            'table' => 'device'
        ),
    );

    /**
     * @var array
     *
     * 编号生成过算法配置
     */
    public static $RULES = array(
        'WARMER_BOX' => array(
            'BATCH' => array(
                '批次',
                1,
                array(
                    '1' => '无屏工程机',
                    '2' => '无屏样机',
                    '3' => '无屏量产机',
                    '4' => '无屏次品',
                    '5' => '无屏翻新机',
                    '6' => '有屏工程机',
                    '7' => '有屏样机',
                    '8' => '有屏量产机',
                    '9' => '有屏次品',
                    '0' => '有屏翻新机',
                )
            ),
            'COLOR' => array(
                '颜色',
                1,
                array(
                    '1' => '有Ibeacon紫',
                    '2' => '有Ibeacon白',
                    '3' => '以后再定',
                    '4' => '以后再定',
                    '5' => '以后再定',
                    '6' => '无Ibeacon紫',
                    '7' => '无Ibeacon白',
                )
            ),
            'RAND' => 8,
        ),
        'AD_BOX' => array(
            'SIZE' => array(
                '规格',
                3,
                array(
                    '430' => '430尺寸',
                    '180' => '180尺寸'
                )
            ),
            'BATCH' => array(
                '批次',
                1,
                array(
                    '1' => '工程机',
                    '2' => '样机',
                    '3' => '量产机',
                    '4' => '次品',
                    '5' => '翻新机',
                )
            ),
            'RAND' => 6,
        ),
        'IBEACON' => array(
            'STYLE' => array(
                '样式',
                2,
                array(
                    '13' => '黑盒型i3',
                    '27' => '工卡型'
                )
            ),
            'BATCH' => array(
                '批次',
                1,
                array(
                    '1' => '工程机',
                    '2' => '样机',
                    '3' => '量产机',
                    '4' => '次品',
                    '5' => '员工机',
                )
            ),
            'RAND' => 6,
        ),
    );

    public static function res_index() {
        return self::id_index();
    }

    public static function id_index() {
        return api_helper::array_to_filelds_assoc('id', self::$TYPES);
    }

    public static function prefix_index() {
        return self::$TYPES;
    }

    public static function name_index() {
        return api_helper::array_to_filelds_assoc('name', self::$TYPES);
    }

    public static function create_config() {
        $c = self::$SOURCE;
        foreach ($c as & $item) {
            $item['rule'] = self::$CREATER[$item['class']];
        }
        return $c;
    }
}
