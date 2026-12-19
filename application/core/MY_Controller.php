<?php
class MY_Controller extends CI_Controller {
    protected $data = [];

    public function __construct() {
        parent::__construct();
        $this->output->set_header("Cache-Control: public, max-age=31536000");
        $this->load->helper('url');

        // ❌ NO session here
        // ❌ NO session_id creation

        // Stateless analytics (no session)
        $this->data['track_url']   = site_url('analytics/track');
        $this->data['current_url'] = current_url();
    }

    protected function render($view, $view_data = []) {
        $data = array_merge($this->data, $view_data);

        $this->load->view('header', $data);
        $this->load->view($view, $data);
        $this->load->view('footer', $data);
    }
}
