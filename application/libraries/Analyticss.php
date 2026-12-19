<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics {
    protected $CI;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
        $this->CI->load->library('session');
    }


    public function track()
    {

        $session_id = $this->input->post('session_id') ?? $this->session->userdata('session_id');
        $page_url   = $this->input->post('page_url');
        $duration   = (int) $this->input->post('duration'); // real time (sec)
        $action     = $this->input->post('action') ?? 'page_view';

        $ip         = $this->input->ip_address();
        $user_agent = $this->input->user_agent();

        $data = [
            'session_id' => $session_id,
            'ip_address' => $ip,
            'user_agent' => $user_agent,
            'country'    => 'India',
            'region'     => 'Delhi',
            'city'       => 'New Delhi',
            'page_url'   => $page_url,
            'action'     => $action,
            'duration'   => $duration,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('user_analytics', $data);

        echo json_encode(['status' => 'ok']);
    }

    public function view()
    {
        $this->load->database();
        $query = $this->db->order_by('created_at','DESC')->get('user_analytics');
        $data['analytics'] = $query->result_array();
        $this->load->view('analytics_view', $data);
    }
}
