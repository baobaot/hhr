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
        return _model('cinema_zzb')->read(array('zzb_code' => $zzb_id));
    }
}