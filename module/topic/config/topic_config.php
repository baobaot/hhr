<?php

class topic_config
{
    public static $TOPIC = array(
        'fengshen',
        'weicheng',
        'olympic',
        'dahuaxiyou',
        'glacial_era',
    );
    
    public static $term = array(
        'dahuaxiyou' => '72437,46350,45713,45830,45848,45735,45743,45804,45884,72436,46309,45531,45759,45841,46441,45750,45881,46347,45754,61719,45836,46341,45739,46333,45829,45520,46075,46320,46106,45800,46335,45749,45712,45944',
    );

    public static $STATUS = array(
        '0' => '未开始',
        '1' => '进行中',
        '2' => '结束',
    );

    public static $COMPLY_STATUS = array(
        '0' => '未审核',
        '1' => '已通过',
        '2' => '已驳回',
    );
}

?>