<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['phpmailer_lib', 'email', 'form_validation', 'user_agent','session']);
        $this->load->model('Fetch_datas','fetch');
        $this->load->helper(['url', 'cookie', 'auth']);
        check_session_timeout();
    }

    public function index()
    {
        $this->load->view('public/login');
    }

    private function validate_email($email)
    {
        return filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        );
    }

    public function set_redirect($page = '', $id = '', $ref = '')
    {
        // save redirect data
        $this->session->set_userdata([
            'redirect_url' => $page.'/'.$id,
            'ref_url'      => $ref
        ]);

        redirect('auth/index');
    }

    // -------------------------------
    // REGISTER
    // -------------------------------
    public function register()
    {
        // AJAX only
        if (!$this->input->is_ajax_request()) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request'
            ]);
            return;
        }

        // POST only
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid method'
            ]);
            return;
        }

        // XSS clean
        $fname    = $this->security->xss_clean(trim($this->input->post('firstname')));
        $lname    = $this->security->xss_clean(trim($this->input->post('lastname')));
        $email    = $this->security->xss_clean(trim($this->input->post('email')));
        $phone    = $this->security->xss_clean(trim($this->input->post('phone')));
        $password = trim($this->input->post('password'));
        $cpassword = trim($this->input->post('confirm_password'));

        // Validation
        if (
            empty($fname) ||
            empty($lname) ||
            empty($email) ||
            empty($phone) ||
            empty($password)
        ) {

            echo json_encode([
                'status' => 'error',
                'message' => 'All fields required'
            ]);
            return;
        }

        // Email validate
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid email'
            ]);
            return;
        }

        // Password validate
        if (
            !preg_match(
                '/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/',
                $password
            )
        ) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Weak password'
            ]);
            return;
        }

        // Confirm password
        if ($password !== $cpassword) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Passwords do not match'
            ]);
            return;
        }

        // Duplicate email
        if ($this->fetch->get_user_by_email($email)) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Email already registered'
            ]);
            return;
        }

        // Generate secure OTP
        $otp = random_int(100000, 999999);

        // Expiry
        $otp_expiry = date(
            'Y-m-d H:i:s',
            strtotime('+5 minutes')
        );

        // Save
        $data = [
            'name'         => $fname . ' ' . $lname,
            'email'        => $email,
            'phone'        => $phone,
            'password'     => password_hash($password, PASSWORD_BCRYPT),
            'otp'          => $otp,
            'otp_expiry'   => $otp_expiry,
            'otp_attempts' => 0,
            'status'       => 0,
            'is_verified'  => 0,
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $this->fetch->register($data);

        // Session
        $this->session->set_userdata('verify_email', $email);
       
        header('Content-Type: application/json');
        // FAST RESPONSE
        echo json_encode([
            'status' => 'otp_sent',
            'email' => $email
        ]);

        // Flush
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }

        // Send mail in background
        $this->sendRegisterOtp($email, $fname, $otp);
    }

    // -----------------
    // REGISTER OTP MAIL
    // -----------------
    private function sendRegisterOtp($email, $name, $otp)
    {
        try {

            $mail = $this->phpmailer_lib->load();

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'atlinfo@atlantasys.com';
            $mail->Password   = 'bjhe zlxl mugx vgsl';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('atlinfo@atlantasys.com', 'Atlanta Systems');
            $mail->addAddress($email, $name);

            $mail->isHTML(true);

            $mail->Subject = "Verify Your Account - OTP";

            $mail->Body = '
            <div style="font-family:Arial,sans-serif;padding:20px;">
                
                <h2 style="color:#1e1e7a;">
                    Welcome to Atlanta Wiki Portal 🚀
                </h2>

                <p>Hello <b>'.$name.'</b>,</p>

                <p>
                    Your OTP verification code is:
                </p>

                <div style="
                    font-size:30px;
                    font-weight:bold;
                    letter-spacing:5px;
                    margin:20px 0;
                    color:#3a3ad8;
                ">
                    '.$otp.'
                </div>

                <p>
                    This OTP is valid for 
                    <b>5 minutes</b>.
                </p>

                <p>
                    Please do not share this OTP with anyone.
                </p>

                <br>

                <p style="font-size:13px;color:#777;">
                    Atlanta Systems Pvt. Ltd.
                </p>

            </div>';

            $mail->send();

            return true;

        } catch (Exception $e) {

            log_message(
                'error',
                'OTP Mail Error: '.$e->getMessage()
            );

            return false;
        }
    }

    // -------------------------------
    // NOTIFY ADMIN FOR NEW USER
    // -------------------------------
    private function notifyAdminNewUser($user)
    {
        try {

            $mail = $this->phpmailer_lib->load();

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'atlinfo@atlantasys.com';
            $mail->Password   = 'bjhe zlxl mugx vgsl';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom(
                'atlinfo@atlantasys.com',
                'Atlanta Systems'
            );

            // ADMIN EMAIL
            $mail->addAddress('krishna.designer@abcit.in');

            $mail->isHTML(true);

            $mail->Subject = 'Pending approvals are waiting in admin panel.';

            $mail->Body = '
            <div style="font-family:Arial,sans-serif;padding:20px;">

                <h2 style="color:#1e1e7a;">
                    Pending Approvals 🕒
                </h2>

                <table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse;width:100%;">
                    <tr>
                        <th align="left">User ID</th>
                        <td>'.$user['id'].'</td>
                    </tr>

                    <tr>
                        <th align="left">Name</th>
                        <td>'.htmlspecialchars($user['name']).'</td>
                    </tr>

                    <tr>
                        <th align="left">Email</th>
                        <td>'.htmlspecialchars($user['email']).'</td>
                    </tr>

                    <tr>
                        <th align="left">Phone</th>
                        <td>'.htmlspecialchars($user['phone']).'</td>
                    </tr>

                    <tr>
                        <th align="left">Registered At</th>
                        <td>'.$user['created_at'].'</td>
                    </tr>

                </table>

                <br>

                <a href="'.base_url('admin/page/users').'"
                style="
                        background:#1e1e7a;
                        color:#fff;
                        padding:10px 18px;
                        text-decoration:none;
                        border-radius:5px;
                        display:inline-block;
                ">
                   Review Pending Approval
                </a>

                <br><br>

                <p style="font-size:13px;color:#777;">
                    Atlanta Systems Pvt. Ltd.
                </p>

            </div>';

            $mail->send();

            return true;

        } catch (Exception $e) {

            log_message(
                'error',
                'Admin Notify Mail Error: '.$e->getMessage()
            );

            return false;
        }
    }

    // -------------------------------
    // VERIFY OTP
    // -------------------------------
    public function verify_otp()
    {
        if (!$this->input->is_ajax_request()) {

            echo json_encode([
                'status' => 'error'
            ]);
            return;
        }

        $email = trim($this->input->post('email'));
        $otp   = trim($this->input->post('otp'));

        if (!$this->validate_email($email)) {
            // log suspicious payload
            log_message(
                'error',
                'Invalid email payload: '.$email.
                ' | IP: '.$this->input->ip_address()
            );
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid email address.'
            ]);

            return;
        }

        $user = $this->fetch->get_user_by_email($email);

        if (!$user) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid account'
            ]);
            return;
        }

        // Expiry check
        if (strtotime($user['otp_expiry']) < time()) {

            echo json_encode([
                'status' => 'error',
                'message' => 'OTP expired'
            ]);
            return;
        }

        // Attempt limit
        if ($user['otp_attempts'] >= 5) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Too many attempts'
            ]);
            return;
        }

        // OTP match
        if ((string)$user['otp'] !== (string)$otp) {

            $this->fetch->increase_otp_attempt($email);

            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid OTP'
            ]);
            return;
        }

        // ✅ LOGIN SESSION CREATE
        // Regenerate session ID
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([

            'logged_in'  => TRUE,

            'user_id'    => $user['id'],

            'user_name'  => $user['name'],

            'user_email' => $user['email'],

            'login_time' => time()

        ]);

        // Verify user
        $this->fetch->update_user_status($email, [
            'is_verified' => 1,
            'otp' => null,
            'otp_attempts' => 0
        ]);

        header('Content-Type: application/json');

        $response = [
            'status' => 'success'
        ];

        echo json_encode($response);

        // force output
        if (ob_get_length()) {
            ob_end_flush();
        }

        flush();

        // NOW SEND ADMIN MAIL
        $this->notifyAdminNewUser($user);

        return;
    }

    // -------------------------------
    // Resend OTP
    // -------------------------------
    public function resend_register_otp()
    {
        if (!$this->input->is_ajax_request()) {
            exit;
        }

        $email = trim($this->input->post('email'));

        if (!$this->validate_email($email)) {
            log_message(
                'error',
                'Invalid email payload: '.$email.
                ' | IP: '.$this->input->ip_address()
            );
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid email address.'
            ]);

            return;
        }

        $user = $this->fetch->get_user_by_email($email);

        if (!$user) {

            echo json_encode([
                'status' => 'error'
            ]);

            return;
        }

        $otp = random_int(100000,999999);

        $this->fetch->update_user_status($email,[
            'otp' => $otp,
            'otp_expiry' => date(
                'Y-m-d H:i:s',
                strtotime('+5 minutes')
            )
        ]);

        $this->sendRegisterOtp(
            $email,
            $user['name'],
            $otp
        );

        echo json_encode([
            'status' => 'success'
        ]);
    }

    // -------------------------------
    // LOGIN
    // -------------------------------
    public function login()
    {
        $this->load->helper('cookie');

        // --------------------------
        // Already logged in
        // --------------------------
        $this->session->sess_regenerate(TRUE);
        if ($this->session->userdata('logged_in')) {

            $url1 = $this->session->userdata('redirect_url');
            $reff = $this->session->userdata('ref_url');

            if ($reff == "1" || $reff == "2") {
                $redirect_url = base_url("wiki_pages/$url1");
            } else {
                $redirect_url = base_url("wiki");
            }

            echo json_encode([
                'status'   => 'success',
                'redirect' => $redirect_url
            ]);
            return;
        }

        // --------------------------
        // OTP VERIFY
        // --------------------------
        if ($this->input->post('otp_submit')) {

            $otp        = trim($this->input->post('otp'));
            $stored_otp = $this->session->userdata('login_otp');
            $email      = $this->session->userdata('otp_email');
            $expiry     = $this->session->tempdata('otp_expiry');

            if (!$stored_otp || time() > $expiry) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'OTP expired. Please login again.'
                ]);
                return;
            }

            if ($otp != $stored_otp) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid OTP'
                ]);
                return;
            }

            // ✅ Login success
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid email address.'
                ]);

                return;
            }
            $user = $this->fetch->get_user_by_email($email);
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata([
                'logged_in'  => TRUE,
                'user_email' => $user['email'],
                'user_name'  => $user['name'],
                'login_time' => time(),
            ]);

            $response = [
                'status' => 'debug',
                'session' => $this->session->userdata()
            ];

            echo json_encode($response);

            exit;

            // --------------------------
            // Remember Device
            // --------------------------
            if ($this->input->post('remember_device')) {

                $token = bin2hex(random_bytes(16));

                set_cookie([
                    'name'     => 'trusted_device',
                    'value'    => $token,
                    'expire'   => 60 * 60 * 24 * 60, // ✅ 2 months
                    'secure'   => false,
                    'httponly' => true
                ]);

                $this->fetch->save_trusted_device($email, $token);
            }

            // Cleanup
            $this->session->unset_userdata(['login_otp', 'otp_email', 'show_otp']);

            // --------------------------
            // Redirect logic (YOUR)
            // --------------------------
            $url1 = $this->session->userdata('redirect_url');
            $reff = $this->session->userdata('ref_url');

            if ($reff == "1" || $reff == "2") {
                $redirect_url = base_url("wiki_pages/$url1");
            } else {
                $redirect_url = base_url("wiki");
            }

            echo json_encode([
                'status'   => 'success',
                'redirect' => $redirect_url
            ]);
            return;
        }

        // --------------------------
        // LOGIN (EMAIL + PASSWORD)
        // --------------------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email    = trim($this->input->post('email'));
            $password = trim($this->input->post('password'));

            if (!$this->validate_email($email)) {
                // log suspicious payload
                log_message(
                    'error',
                    'Invalid email payload: '.$email.
                    ' | IP: '.$this->input->ip_address()
                );
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid email address.'
                ]);

                return;
            }

            $user = $this->fetch->get_user_by_email($email);

            if (!$user) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No account found.'
                ]);
                return;
            }

            if (!$user['is_verified']) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Account not verified.'
                ]);
                return;
            }

            if ($user['status'] == '0') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Account approval pending.'
                ]);
                return;
            }

            if (!password_verify($password, $user['password'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Incorrect password.'
                ]);
                return;
            }

            // --------------------------
            // CHECK TRUSTED DEVICE
            // --------------------------
            $cookie_token = get_cookie('trusted_device');

            if ($cookie_token && $this->fetch->is_trusted_device($email, $cookie_token)) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata([
                    'logged_in'  => TRUE,
                    'user_email' => $user['email'],
                    'user_name'  => $user['name'],
                    'login_time' => time(),
                ]);

                $url1 = $this->session->userdata('redirect_url');
                $reff = $this->session->userdata('ref_url');

                if ($reff == "1" || $reff == "2") {
                    $redirect_url = base_url("wiki_pages/$url1");
                } else {
                    $redirect_url = base_url("wiki");
                }

                echo json_encode([
                    'status'   => 'success',
                    'redirect' => $redirect_url
                ]);
                return;
            }

            // --------------------------
            // GENERATE OTP
            // --------------------------
            $otp = rand(100000, 999999);

            $this->session->set_userdata('login_otp', $otp);
            $this->session->set_userdata('otp_email', $email);
            $this->session->set_tempdata('otp_expiry', time() + 300, 300);
            $this->session->set_userdata('show_otp', true);

            // ⚡ FAST RESPONSE
            echo json_encode([
                'status' => 'otp_sent'
            ]);

            // ⚡ Flush output (FAST UX)
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }

            // 🔥 Send OTP in background
            $this->sendOtpMail($email, $user['name'], $otp);

            return;
        }

        // --------------------------
        // INVALID
        // --------------------------
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid request'
        ]);
    }

    public function resend_otp()
    {
        $email = $this->session->userdata('otp_email');

        if (!$email) {
            echo json_encode(['status'=>'error']);
            return;
        }

        $otp = rand(100000, 999999);

        $this->session->set_userdata('login_otp', $otp);
        $this->session->set_tempdata('otp_expiry', time() + 300, 300);

        // send mail
        $this->sendOtpMail($email, "User", $otp);

        echo json_encode(['status'=>'success']);
    }

    private function sendOtpMail($email, $name, $otp)
    {
        $mail = $this->phpmailer_lib->load();

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'atlinfo@atlantasys.com';
        $mail->Password   = 'bjhe zlxl mugx vgsl';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('atlinfo@atlantasys.com','Atlanta Systems');
        $mail->addAddress($email);

        $mail->Subject = "Your OTP for Login";
        $mail->isHTML(true);
        $mail->Body = "Your One-Time Password (OTP) for login is: <b>$otp</b><br><br>This OTP is valid for the next 5 minutes. Please do not share it with anyone for security reasons.<br><br>If you did not request this, please ignore this email.<br><br>Regards,<br>Team Atlanta";

        $mail->send();
    }

    // public function reset_otp()
    // {
    //     $this->session->unset_userdata(['show_otp', 'login_otp', 'otp_email']);
    //     $this->session->unset_userdata(['l_err', 'l_err_class']);
    //     return redirect('auth/login');
    // }


    // -------------------------------
    // LOGOUT
    // -------------------------------
    public function wiki_logout()
    {
        // remove session data
        $this->session->unset_userdata([
            'logged_in',
            'user_id',
            'user_name',
            'user_email',
            'login_time',
            'redirect_url',
            'ref_url',
            'show_otp',
            'login_otp',
            'otp_email'
        ]);

        // clear all session
        $_SESSION = array();

        // destroy session
        session_destroy();

        // remove cache
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");

        redirect('auth/index');
    }

    // -------------------------------
    // FORGOT PASSWORD
    // -------------------------------
   public function forgot_password()
{
    header('Content-Type: application/json');

    // ajax only
    if(!$this->input->is_ajax_request()){

        echo json_encode([

            'status' => 'error',

            'message' => 'Invalid request'

        ]);

        exit;
    }

    // get email
    $email = trim(
        $this->input->post('email')
    );

    // =========================
    // SERVER VALIDATION
    // =========================

    if(empty($email)){

        echo json_encode([

            'status' => 'validation_error',

            'errors' => [

                'email' =>
                'Email is required'

            ]

        ]);

        exit;
    }

    // email format
    if(
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ){

        // log suspicious payload
        log_message(

            'error',

            'Invalid email payload: '.
            $email.

            ' | IP: '.

            $this->input->ip_address()
        );

        echo json_encode([

            'status' => 'validation_error',

            'errors' => [

                'email' =>
                'Invalid email address'

            ]

        ]);

        exit;
    }

    // =========================
    // CHECK USER
    // =========================

    $user =
    $this->fetch
    ->get_user_by_email($email);

    if(!$user){

        echo json_encode([

            'status' => 'error',

            'message' =>
            'No account found with this email'

        ]);

        exit;
    }

    // =========================
    // GENERATE TOKEN
    // =========================

    $token =
    bin2hex(
        random_bytes(32)
    );

    // save token
    $this->fetch
    ->save_password_reset_token(
        $email,
        $token
    );

    // reset link
    $reset_link =
    base_url(
        "auth/reset_password?token=".$token
    );

    // =========================
    // SEND MAIL
    // =========================

    try{

        $mail =
        $this->phpmailer_lib
        ->load();

        $mail->isSMTP();

        $mail->Host =
        'smtp.gmail.com';

        $mail->SMTPAuth =
        true;

        $mail->Username =
        'atlinfo@atlantasys.com';

        $mail->Password =
        'bjhe zlxl mugx vgsl';

        $mail->SMTPSecure =
        'tls';

        $mail->Port = 587;

        $mail->setFrom(

            'atlinfo@atlantasys.com',

            'Atlanta Systems'
        );

        $mail->addAddress($email);

        $mail->Subject =
        "Reset Password";

        $mail->isHTML(true);

        $mail->Body = "

            Hi ".$user['name']."<br><br>

            Click below link to reset
            your password:<br><br>

            <a href='".$reset_link."'>

                Reset Password

            </a><br><br>

            OR copy this link:<br><br>

            ".$reset_link."

        ";

        $mail->send();

        echo json_encode([

            'status' => 'success',

            'message' =>
            'Reset link sent to your email'

        ]);

    }catch(Exception $e){

        log_message(

            'error',

            'Forgot Password Mail Error: '.

            $e->getMessage()
        );

        echo json_encode([

            'status' => 'error',

            'message' =>
            'Unable to send email'

        ]);
    }

    exit;
}

   // -------------------------------
// RESET PASSWORD
// -------------------------------

public function reset_password()
{
    // token
    $token =
    $this->input->get('token');

    // get user by token
    $user =
    $this->fetch
    ->get_user_by_token($token);

    // =========================
    // INVALID TOKEN
    // =========================

    if(!$user){

        // ajax response
        if(
            $this->input
            ->is_ajax_request()
        ){

            header(
                'Content-Type: application/json'
            );

            echo json_encode([

                'status' => 'error',

                'message' =>
                'Invalid or expired token'

            ]);

            exit;
        }

        // normal page
        $this->load->view(

            'public/reset_password',

            ['token'=>false]

        );

        return;
    }

    // =========================
    // NORMAL PAGE LOAD
    // =========================

    if(
        !$this->input->post()
    ){

        $this->load->view(

            'public/reset_password',

            ['token'=>$token]

        );

        return;
    }

    // =========================
    // AJAX ONLY
    // =========================

    if(
        !$this->input
        ->is_ajax_request()
    ){

        header(
            'Content-Type: application/json'
        );

        echo json_encode([

            'status' => 'error',

            'message' =>
            'Invalid request'

        ]);

        exit;
    }

    // json header
    header(
        'Content-Type: application/json'
    );

    // =========================
    // GET INPUTS
    // =========================

    $password =
    trim(
        $this->input
        ->post('password')
    );

    $confirm_password =
    trim(
        $this->input
        ->post('confirm_password')
    );

    // errors
    $errors = [];

    // =========================
    // SERVER VALIDATION
    // =========================

    // password empty
    if(empty($password)){

        $errors['password'] =
        'Password is required';
    }

    // minimum length
    else if(
        strlen($password) < 6
    ){

        $errors['password'] =
        'Minimum 6 characters required';
    }

    // confirm empty
    if(
        empty($confirm_password)
    ){

        $errors['confirm_password'] =
        'Confirm password is required';
    }

    // match check
    else if(
        $password !=
        $confirm_password
    ){

        $errors['confirm_password'] =
        'Passwords do not match';
    }

    // validation fail
    if(!empty($errors)){

        echo json_encode([

            'status' =>
            'validation_error',

            'errors' => $errors

        ]);

        exit;
    }

    // =========================
    // UPDATE PASSWORD
    // =========================

    $update =
    $this->fetch
    ->update_password(

        $user['email'],

        password_hash(

            $password,

            PASSWORD_BCRYPT
        )
    );

    // update fail
    if(!$update){

        echo json_encode([

            'status' => 'error',

            'message' =>
            'Password not updated'

        ]);

        exit;
    }

    // =========================
    // DELETE TOKEN
    // =========================

    $this->fetch
    ->delete_password_token(
        $token
    );

    // =========================
    // SUCCESS
    // =========================

    echo json_encode([

        'status' => 'success',

        'message' =>
        'Password updated successfully'

    ]);

    exit;
}
}
