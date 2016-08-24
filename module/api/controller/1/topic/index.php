<?php

class action
{
    public function get_topic_list() {
        $topic_list = _uri('topic', array(1 => 1));
    }
}