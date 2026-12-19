<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function check_session_timeout()
{
    $CI =& get_instance();

if (!$CI->session->userdata('logged_in')) {
        return;
    }

    $timeout = 1800; // 30 min

    $last_activity = $CI->session->userdata('last_activity');

    if ($last_activity && (time() - $last_activity > $timeout)) {

        $CI->session->sess_destroy();

        redirect('login');
    }

    $CI->session->set_userdata('last_activity', time());
}

function check_admin_session_timeout()
{
    $CI =& get_instance();

    if (!$CI->session->userdata('admin_logged_in')) {
        return;
    }

    $timeout = 1800; // 30 min

    $last_activity = $CI->session->userdata('admin_last_activity');

    if ($last_activity && (time() - $last_activity > $timeout)) {

        $CI->session->sess_destroy();

        redirect('login/index');
    }

    $CI->session->set_userdata('admin_last_activity', time());
}