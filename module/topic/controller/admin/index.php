<?php

class action
{
    public function index() {
        $topic_list = _uri('topic', array(1 => 1));

        Response::assign('topic_list', $topic_list);
        Response::display('admin/topic_list');
    }
}