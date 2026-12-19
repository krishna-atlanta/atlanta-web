<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }

    private function get_location($ip) {
        $location = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city");
        $details = json_decode($location, true);

        if ($details && $details['status'] === 'success') {
            return [
                'country' => $details['country'] ?? null,
                'region'  => $details['regionName'] ?? null,
                'city'    => $details['city'] ?? null,
            ];
        }

        return ['country' => null, 'region' => null, 'city' => null];
    }

    public function track()
{
    // ❌ NO SESSION HERE

    $visitor_id = $this->input->post('visitor_id'); // from JS (localStorage)
    if (!$visitor_id) {
        // silently ignore bad requests
        echo json_encode(['status' => 'ignored']);
        return;
    }

    $page_url = $this->input->post('page_url');
    $duration = (int) $this->input->post('duration');
    $action   = $this->input->post('action') ?? 'page_view';

    $ip         = $this->input->ip_address();
    $user_agent = $this->input->user_agent();

    // Optional: IP based location
    $location = $this->get_location($ip);

    $data = [
        'visitor_id' => $visitor_id,
        'ip_address' => $ip,
        'user_agent' => $user_agent,
        'page_url'   => $page_url,
        'action'     => $action,
        'duration'   => $duration,
        'country'    => $location['country'] ?? null,
        'region'     => $location['region'] ?? null,
        'city'       => $location['city'] ?? null,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $this->db->insert('user_analytics', $data);

    echo json_encode(['status' => 'ok']);
}


    // frontend report
    public function report()
    {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('user_analytics');
        $data['analytics'] = $query->result();

        $this->load->view('report', $data);
    }
}
