<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	function __construct()
    {
        parent::__construct();
		$this->load->model('chart');
        $this->load->model('Dash_Model');

    }

	public function index()
	{
		$xvarz = $this->Dash_Model->get();
		$lunas = $this->chart->invoicelunas()->lunas;
        $bllunas = $this->chart->invoicebelumlunas()->bllunas;
        $total1  = $this->chart->totalinvoice()->total;
        $percentlunas = ($lunas!=0)?($lunas/$total1)*100:0;	
        $percentbllunas = ($bllunas!=0)?($bllunas/$total1)*100:0;
        $data1 = [
            "tot" => $total1,
            "bllunas" => $bllunas,
            "lunas" => $lunas,
            "percentbllunas" => $percentbllunas,
            "percentlunas" => $percentlunas,
			"xvarz" => $xvarz,
			"chart" => $this->chart->chart2()->result(),
			"deptx" => $this->chart->chart1()->result(),
        ];
		$data['xvarz'] = $this->Dash_Model->get();
        $this->load->view('template/head');
        $this->load->view('dashboard/dashboard', $data1);
		$this->load->view('template/js');
		$this->load->view('template/sidebar');
    }
}
