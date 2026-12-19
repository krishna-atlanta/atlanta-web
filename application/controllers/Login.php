<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate");
        $this->output->set_header("Cache-Control: post-check=0, pre-check=0",false);
        $this->output->set_header("Pragma: no-cache");

        $this->load->library(['upload','session','form_validation']);
        $this->load->model('Fetch_datas','fetch');
        $this->load->helper('auth');

       check_admin_session_timeout();
    }

    public function index()
    {
        // If already login
        if($this->session->userdata('admin_logged_in')){
            return redirect('admin/home');
        }

        $data['login_failed'] = $this->session->flashdata('login_failed');

        $this->load->view('admin/index',$data);
    }


    /* ================= ALERT HELPER ================= */

    private function alert($msg,$type="success")
    {
        $class = ($type=="success") ? "alert-success" : "alert-danger";

        $this->session->set_flashdata('feedback',$msg);
        $this->session->set_flashdata('feedback_class',$class);
    }



    /* ================= LOGIN ================= */
    public function admin_login()
    {
        // AJAX only
        if(!$this->input->is_ajax_request()){

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request'
            ]);

            return;
        }

        // validation rules
        $this->form_validation->set_rules(
            'username',
            'Username',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|trim'
        );

        // validation fail
        if($this->form_validation->run() == FALSE){

            echo json_encode([
                'status' => 'validation_error',

                'errors' => [

                    'username' => form_error('username'),

                    'password' => form_error('password')

                ]
            ]);

            return;
        }

        // inputs
        $username = trim(
            $this->input->post('username')
        );

        $password = trim(
            $this->input->post('password')
        );

        // validate user
        $user = $this->fetch->validate_user(
            'admin',
            $username,
            $password
        );

        // invalid credentials
        if(!$user){

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid Username or Password'
            ]);

            return;
        }

        // regenerate clean session
        $this->session->sess_regenerate(TRUE);

        // create session
        $this->session->set_userdata([

            'admin_logged_in' => TRUE,

            'user_id'   => $user->id,

            'username'  => $user->username,

            'role'      => $user->role,
            'admin_last_activity' => time()

        ]);

        //session_write_close();

        // =====================
        // REDIRECT AFTER LOGIN
        // =====================

        $redirect =

        $this->session->userdata('redirect_after_login');

        // remove redirect session
        $this->session->unset_userdata('redirect_after_login');

        // default redirect
        $redirect_url =  base_url('admin/home');

        // if saved redirect exists
        if(!empty($redirect)){

            $redirect_url = $redirect;
        }

        // success
        echo json_encode([

            'status' => 'success',

            'redirect' => $redirect_url

        ]);

        exit;

        // success
        echo json_encode([

            'status'   => 'success',

            'redirect' => base_url('admin/home')

        ]);
    }

    /* ================= LOGOUT ================= */

    public function logout()
    {

        if($this->session->userdata('admin_logged_in'))
        {
            $this->session->sess_destroy();
        }

        return redirect('login/index');
    }

}

?>