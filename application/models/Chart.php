<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chart extends CI_Model
{

	function chart2()
    {
    $query = $this->db->query("SELECT DISTINCT impact AS bulan12, COUNT(*) AS 'total' FROM project GROUP BY bulan12");
    return $query;
    }

    function chart1()
    {
		$query = $this->db->query("SELECT departemen,COUNT(*) as 'total' FROM project GROUP BY departemen");
    return $query;
    }
    

    function totalinvoice()
    {
    $query = $this->db->query("SELECT COUNT(id) as total FROM project");
    return $query->row();
    }

    function invoicelunas()
    {
    $query = $this->db->query("SELECT COUNT(id) AS lunas FROM project where completed = '100'");
    return $query->row();
    }

    function invoicebelumlunas()
    {
    $query = $this->db->query("SELECT COUNT(id) AS bllunas FROM project where completed <> '100'");
    return $query->row();
    }

    
}

