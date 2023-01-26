<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Widget extends CI_Controller {
	public function index()
	{
        $this->load->view('template/head');
        $this->load->view('widget');
		$this->load->view('template/js');
		$this->load->view('template/sidebar');
    }
	
	function Add()
    {
        $data = array(
            'project_name'=>$this->input->post('project_name'),
			'departemen'=>$this->input->post('departemen'),
			'impact'=>$this->input->post('impact'),
			'start_date'=>$this->input->post('start_date'),
			'finish_date'=>$this->input->post('finish_date'),
			'completed'=>$this->input->post('completed'),
			'ach_target'=>$this->input->post('ach_target'),
			'actual_benefit'=>$this->input->post('actual_benefit'),
			'cost_plan'=>$this->input->post('cost_plan'),
			'actual_cost'=>$this->input->post('actual_cost'),
		);
        $this->db->insert('project',$data);
        redirect('widget');
	}

}
