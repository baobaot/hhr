<?php
/**
 *
 */
class cinema_helper
{
    /**
     * 根据专资办获取影院信息
     */
    public static function get_cinema_info_by_id($zzb_id)
    {
        if($zzb_id){
            return _model('cinema_zzb')->read(array('zzb_code' => $zzb_id));
        }
        return array();
    }

    /**
     * 根据关键字获取影院
     */
    public static function get_cinema_ids_by_name($cinema_name)
    {
        if($cinema_name){
            //先按照这个方式,等洗完数据了就可以做专资办数据筛选了
            return _model('store')->getFields('id', array('title LIKE' => '%'.$cinema_name.'%', 'type' => array(100, 105)));
        }
        return array();
    }

    /**
     * 根据关键字获取合伙人下的影院
     */
    public static function get_cinema_ids_by_agency_name($agency_name)
    {
        if($agency_name){
            $users = _model('user')->getFields('id', array('realname LIKE' => '%'.$agency_name.'%'));
            if($users){
                return _model('store')->getFields('id', array('agency_id' => $users, 'type' => array(100, 105)));
            }
        }
        return array();
    }

    /**
     * 根据关键字获取影院市场专员下的影院
     */
    public static function get_cinema_ids_by_cinema_assistant($agency_name)
    {
        if($agency_name){
            $users = _model('user')->getFields('id', array('realname LIKE' => '%'.$agency_name.'%'));
            if($users){
                return _model('store')->getFields('id', array('cinema_assistant_id' => $users, 'type' => array(100, 105)));
            }
        }
        return array();
    }

    /**
     * 根据关键字获取影院市场专员下的影院
     */
    public static function get_cinema_ids_by_area($province_id, $city_id, $district_id)
    {
        $sql = array();
        if($province_id){
            $sql['province_id'] = $province_id;
        }
        if($city_id){
            $sql['city_id'] = $city_id;
        }
        if($district_id){
            $sql['district_id'] = $district_id;
        }
        $sql['type'] = array(100, 105);
        return _model('store')->getFields('id', $sql);
    }

    public static function excel_column_encode($val) {
        $S = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $SL = strlen($S);
        $str = '';
        $sum = 0;
        do {
            $i = $val % $SL;
            $str = $S[$i - ($sum>0?1:0)].$str;
            $val = ($val - $i) / $SL;
            $sum++;
        } while ($val > 0);
        return $str;
    }

}