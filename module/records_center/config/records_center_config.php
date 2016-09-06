<?php
//商品种类配置文件
class records_center_config
{
    //所有商品种类
    public static $article_category = array(
        'in_bulk_popcorn' => '散装爆米花',
        'canning_popcorn' => '罐装爆米花',
        'chips' => '散装薯条',
        'raw_material' => '原料',
        'cups' => '纸杯',
        'device' => '设备',
        'unclassified_stores' => '其他物料',
        'new_product' => '新品',
    );

    //散装爆米花
    public static $in_bulk_popcorn = array(
        '12' => '美式球豆 奶油',
        '13' => '美式球豆 焦糖',
        '14' => '美式球豆 巧克力',
    );

    // 罐装爆米花
    public static $canning_popcorn = array(
        'hard_canning_popcorn_100' => '100g硬罐',
        'hard_canning_popcorn_130' => '130g硬罐',
        'hard_canning_popcorn_150' => '150g硬罐',
        'mild_canning_popcorn_55' => '55g软罐',
        'mild_canning_popcorn_90' => '90g软罐',
        'mild_canning_popcorn_120' => '120g软罐',
    );

    //硬罐爆米花
    public static $hard_canning_popcorn_100 = array(
        '2' => '100g美式球豆 奶油味',
        '3' => '100g美式球豆 焦糖味',
        '4' => '100g美式球豆 番茄味',
        '5' => '100g美式球豆 香蕉味',
        '6' => '100g美式球豆 巧克力',
    );

    //硬罐爆米花
    public static $hard_canning_popcorn_130 = array(
        '51' => '130g美式球豆 香郁奶油',
        '52' => '130g美式球豆 枫叶焦糖',
        '53' => '130g美式球豆 巧克力味',
        '54' => '130g美式球豆 浓情番茄',
        '55' => '130g美式球豆 清新香蕉',
    );

    //硬罐爆米花
    public static $hard_canning_popcorn_150 = array(
        '7' => '150g美式球豆 奶油味',
        '8' => '150g美式球豆 焦糖味',
        '9' => '150g美式球豆 番茄味',
        '10' => '150g美式球豆 巧克力',
        '11' => '150g美式球豆 香蕉味',
    );

    //软罐爆米花
    public static $mild_canning_popcorn_55 = array(
        '23' => '55g美式球豆 奶油味',
        '24' => '55g美式球豆 焦糖味',
        '25' => '55g美式球豆 番茄味',
        '26' => '55g美式球豆 香蕉味',
    );

    //软罐爆米花
    public static $mild_canning_popcorn_90 = array(
        '19' => '90g美式球豆 奶油味',
        '20' => '90g美式球豆 焦糖味',
        '21' => '90g美式球豆 番茄味',
        '22' => '90g美式球豆 香蕉味',
    );

    //软罐爆米花
    public static $mild_canning_popcorn_120 = array(
        '15' => '120g美式球豆 奶油味',
        '16' => '120g美式球豆 焦糖味',
        '38' => '120g美式球豆 巧克力',
        '17' => '120g美式球豆 番茄味',
        '18' => '120g美式球豆 香蕉味',
    );

    //原料（影院专用）
    public static $raw_material = array(
        '32' => '美国进口蓓芬玉米',
        '33' => '顶级进口椰子油',
        '34' => '韩进口CJ焦糖粉',
        '35' => 'Gold Madel焦糖',
    );

    //散装薯条
    public static $chips = array(
        '36' => '奥尔良烤翅口味薯条',
        '37' => '香葱口味薯条',
    );

    //纸杯
    public static $cups = array(
        '47' => '32盎司款 爆米花专用杯',
        '48' => '46盎司款 爆米花专用杯',
        '49' => '65盎司款 爆米花专用杯',
        '50' => '85盎司款 爆米花专用杯',
        '44' => '32盎司款 薯条专用方杯',
        '45' => '46盎司款 薯条专用方杯',
    );

    //设备
    public static $device = array(
        'in_bulk_device' => '散装设备',
        'cinema_device' => '影院设备',
    );

    //散装设备
    public static $in_bulk_device = array(
            '75' => '4代爆米花多功能箱',
            '76' => '2代爆米花多功能箱',
            '56' => '18.5寸LED屏',
            '57' => '摇一摇模块',
            '73' => '罐装陈列架（含摇一摇）',
            '74' => '罐装陈列架（无摇一摇）',
    );

    //影院设备
    public static $cinema_device = array(
            '72' => '影院爆米花机',
            '63' => '娱乐桌',
            '64' => '冷冻柜',
            '65' => '影院保温箱',
            '66' => 'Smart TMS 3.0 （8个以内）',
            '68' => 'Smart TMS 3.0 （9-14个）',
            '69' => 'Smart TMS 3.0 （15-20个）',
            '70' => 'Smart TMS 3.0 （20个以上）',
    );

    //其他物料
    public static $unclassified_stores = array(
        '59' => '抱抱堂品牌T-shirt',
        '60' => '抱抱堂品牌帽子',
        '61' => '抱抱堂品牌帐篷',
        '62' => '抱抱堂品牌太阳伞',
        '67' => '门形展架',
    );

    //新品
    public static $new_product = array(
        '77' => '20箱焦糖冰河世纪大杯组合',
        '78' => '15箱焦糖冰河世纪中杯组合',
        '79' => '15箱焦糖冰河世纪小杯组合',
    );

}

?>