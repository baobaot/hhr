<?php
/**
 *
 */
class cinema_helper
{
    /**
     *
     */
    public static function get_cinema_info_by_id($zzb_id)
    {
        if($zzb_id){
            return _model('cinema_zzb')->read(array('zzb_code' => $zzb_id));
        }
        return array();
    }

    /**
     *
     */
//    public static function get_cinema_ids_by_name($cinema_name)
//    {
//        if($cinema_name){
//            return _model('cinema_zzb')->read(array('zzb_code' => $zzb_id));
//        }
//        return array();
//    }

}