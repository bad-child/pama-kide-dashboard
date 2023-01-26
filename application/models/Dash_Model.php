<?php
class Dash_Model extends CI_Model
{
    public function get()
    {
        return $this->db->get('project')->result_array();
    }
}
