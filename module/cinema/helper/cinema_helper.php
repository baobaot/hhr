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

}