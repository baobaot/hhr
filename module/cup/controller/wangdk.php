<?php
class Action
{
    public function __call($action = '', $params = array())
    {
        echo json_encode(_widget('cup')->get_app_dealer_stock(14));
    }
}