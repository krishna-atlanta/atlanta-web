<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wiki extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');

        $this->load->model('Fetch_datas','fetch');

        $this->load->helper('auth');

        check_session_timeout();

        date_default_timezone_set("Asia/Kolkata");

        // -------------------------
        // NO CACHE
        // -------------------------
        $this->output
                ->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0")
                ->set_header("Cache-Control: post-check=0, pre-check=0", false)
                ->set_header("Pragma: no-cache")
                ->set_header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

        // -------------------------
        // LOGIN CHECK
        // -------------------------
        $allowed_methods = ['index'];

        if (
            !in_array($this->router->fetch_method(), $allowed_methods)
            &&
            !$this->session->userdata('logged_in')
        ) {

            // save current URL if needed
            $this->session->set_userdata(
                'redirect_url',
                current_url()
            );

            redirect('auth/index');
        }
    }

    // -------------------------
    // PUBLIC PAGE
    // -------------------------
    public function index()
    {
        $data['products'] = $this->fetch->wiki();

        $this->load->view("public/wiki", $data);
    }

    // -------------------------
    // PROTECTED
    // -------------------------
    public function pages($data, $id)
    {
        if(!$this->session->userdata('logged_in')){
            redirect('auth/index');
        }

        $this->load->view("public/$data", [
            'product_id' => $id
        ]);
    }

    public function fota($data)
    {
        if(!$this->session->userdata('logged_in')){
            redirect('auth/index');
        }

        $this->load->view("public/$data");
    }

    public function detail($data, $id, $id2)
    {
        if(!$this->session->userdata('logged_in')){
            redirect('auth/index');
        }

        $this->load->view("public/$data", [
            'product_id'    => $id,
            'wiki_category' => $id2
        ]);
    }
}