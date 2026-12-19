<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email_send extends CI_Controller {
	
	private $blacklistedPatterns = [
    '/\bSEO\b/i',
    '/free money/i',
    '/crypto/i',
    '/investment/i',
    '/loan/i',
    '/earn/i',
    '/casino/i',
    '/bitcoin/i',
    '/buybuyavto\.ru/i',               // Blocks any mention of buybuyavto.ru
    '/[А-Яа-яЁё]/u',                    // Matches Cyrillic characters (blocks Russian text)
];
	
	public function __construct(){
		parent::__construct();
		$this->load->model('Fetch_datas','fetch');
		$this->load->library('phpmailer_lib');
		date_default_timezone_set("Asia/Kolkata");
	}
	public function index()
	{
		return redirect("home/index");
	}
	
	public function p($page){
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$career = $this->fetch->fetch_detail('career','status','1');
		//$pro = $this->fetch->fetch_detail('products','status','1');
		$faq = $this->fetch->fetch_detail('faq','status','1');
		$all_blog = $this->fetch->fetch_all_latest2('blog','1');
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$category = $this->fetch->fetch_all_cond("product_categories","1");
		
		$pro = $this->fetch->fetch_all_cond("products","1");
		
		$count = $this->fetch->count_list("products","status","1");
		
		$catt = $this->fetch->fetch_all_cond("product_categories","1");
				
		$this->load->view("public/".$page,["careers"=>$career,"product"=>$pro,"cat"=>$all,"faqs"=>$faq,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"blogsall"=>$all_blog,"cate"=>$category,"counts"=>$count,"categ"=>$catt]);
	}
	
	public function contact()
    {
        $this->load->library(['form_validation']);
        $this->load->helper('url');

        // Only allow POST
        if ($this->input->method() !== 'post') {
            return redirect("email_send/p/contact");
        }

        date_default_timezone_set('Asia/Kolkata');
        $date = date("d-m-Y h:i:s A");

        // -------------------------
        // 1. Form validation rules
        // -------------------------
        $this->form_validation->set_rules(
            'name',
            'Full Name',
            'trim|required|min_length[2]|max_length[100]'
        );
        $this->form_validation->set_rules(
            'contact',
            'Phone Number',
            'trim|required|min_length[7]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
            ['regex_match' => 'Please enter a valid phone number.']
        );
        $this->form_validation->set_rules(
            'email',
            'Email Address',
            'trim|required|valid_email|max_length[150]'
        );
        $this->form_validation->set_rules(
            'message',
            'Query',
            'trim|required|min_length[5]'
        );

        if ($this->form_validation->run() === FALSE) {
            // Send validation errors back via flashdata
            $msg = strip_tags(validation_errors());
            redirect('email_send/p/contact?contact_msg=validation_failed&msg=' . urlencode($msg));
            return;
        }

        // -------------------------
        // 2. Get POST data (safe)
        // -------------------------
        $name  = $this->input->post('name', true);
        $phone = $this->input->post('contact', true);
        $email = $this->input->post('email', true);
        $mess  = $this->input->post('message', true);
        $subject = "New Enquiry Form Submission from {$name}";

        // -------------------------
        // 3. reCAPTCHA validation
        // -------------------------
        $contact_recaptchaResponse = $this->input->post('g-recaptcha-response');

        if ( !$contact_recaptchaResponse ) {
            return redirect("email_send/p/contact?newsletter_msg=captcha");
        }

        $contact_secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
        $contact_verifyResponse = @file_get_contents(
            'https://www.google.com/recaptcha/api/siteverify?secret='
            . $contact_secret
            . '&response='
            . $contact_recaptchaResponse
        );
        $contact_responseData = $contact_verifyResponse ? json_decode($contact_verifyResponse) : null;

        if (!$contact_responseData || empty($contact_responseData->success)) {
            return redirect("email_send/p/contact?newsletter_msg=captcha-failed");
        }

        // -------------------------
        // 4. Escape for HTML email
        // -------------------------
        $safe_name  = htmlspecialchars($name,  ENT_QUOTES, 'UTF-8');
        $safe_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safe_phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
        $safe_mess  = nl2br(htmlspecialchars($mess, ENT_QUOTES, 'UTF-8'));

        // -------------------------
        // 5. PHPMailer config
        // -------------------------
        $mail = $this->phpmailer_lib->load();

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'atlinfo@atlantasys.com';
        $mail->Password   = 'bjhe zlxl mugx vgsl';  // TODO: move to config/env
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('atlinfo@atlantasys.com', $safe_name);
        $mail->addAddress('enquiry@atlantasys.com');

        $mail->Subject = $subject;
        $mail->isHTML(true);

        $message = '<html><body>';
        $message .= "<p><strong>Hi Team,</strong></p>
            <p>We have received a new enquiry form submission from {$safe_name}. Below are the details provided:</p>
            <table style='width:100%'>
                <tr>
                    <td>Full Name</td>
                    <td>{$safe_name}</td>
                </tr>
                <tr>
                    <td>Email Address</td>
                    <td>{$safe_email}</td>
                </tr>
                <tr>
                    <td>Phone Number</td>
                    <td>{$safe_phone}</td>
                </tr>
                <tr>
                    <td>Query</td>
                    <td>{$safe_mess}</td>
                </tr>
            </table>";
        $message .= '</body></html>';

        $mail->Body = $message;

        // -------------------------
        // 6. Send mail & save DB
        // -------------------------
        if ($mail->send()) {
            $data = [
                'name'     => $name,
                'contact'  => $phone,
                'email'    => $email,
                'query'    => $mess,
                'datetime' => $date,
            ];

            $this->fetch->insert_data('contact', $data);

            return redirect("email_send/p/contact?contact_msg=success");
        } else {
            // log_message('error', 'Contact mail error: ' . $mail->ErrorInfo);
            return redirect("email_send/p/contact?contact_msg=error");
        }
    }
	
	public function sendCareer()
    {
        $this->load->library(['form_validation']);
        $this->load->helper('url');

        if ($this->input->method() !== 'post') {
            return redirect('email_send/p/career');
        }

        date_default_timezone_set('Asia/Kolkata');
        $date = date("d-m-Y h:i:s A");

        // -------------------------
        // 1. Form validation rules
        // -------------------------
        $this->form_validation->set_rules(
            'job_position',
            'Job Position',
            'trim|required|min_length[2]|max_length[150]'
        );
        $this->form_validation->set_rules(
            'fname',
            'First Name',
            'trim|required|min_length[2]|max_length[100]'
        );
        $this->form_validation->set_rules(
            'lname',
            'Last Name',
            'trim|required|min_length[2]|max_length[100]'
        );
        $this->form_validation->set_rules(
            'email',
            'Email Address',
            'trim|required|valid_email|max_length[150]'
        );
        $this->form_validation->set_rules(
            'contact',
            'Phone Number',
            'trim|required|min_length[7]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
            ['regex_match' => 'Please enter a valid phone number.']
        );
        $this->form_validation->set_rules(
            'qualification',
            'Qualification',
            'trim|required|min_length[2]|max_length[200]'
        );
        $this->form_validation->set_rules(
            'experience',
            'Experience',
            'trim|required|min_length[1]|max_length[100]'
        );
        $this->form_validation->set_rules(
            'description',
            'About',
            'trim|required|min_length[5]'
        );

        if ($this->form_validation->run() === FALSE) {
            $msg = strip_tags(validation_errors());
            return redirect('email_send/p/career?newsletter_msg=validation_failed&msg=' . urlencode($msg));
        }

        // -------------------------
        // 2. reCAPTCHA validation
        // -------------------------
        $career_recaptchaResponse = $this->input->post('g-recaptcha-response');

        if (!$career_recaptchaResponse) {
            return redirect('email_send/p/career?newsletter_msg=captcha');
        }

        $career_secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
        $career_verifyResponse = @file_get_contents(
            'https://www.google.com/recaptcha/api/siteverify?secret='
            . $career_secret
            . '&response='
            . $career_recaptchaResponse
        );
        $career_responseData = $career_verifyResponse ? json_decode($career_verifyResponse) : null;

        if (empty($career_responseData) || empty($career_responseData->success)) {
            return redirect('email_send/p/career?newsletter_msg=captcha-failed');
        }

        // -------------------------
        // 3. Get and sanitize input
        // -------------------------
        $job_position = $this->input->post('job_position', true);
        $fname        = $this->input->post('fname', true);
        $lname        = $this->input->post('lname', true);
        $email        = $this->input->post('email', true);
        $contact      = $this->input->post('contact', true);
        $qualification= $this->input->post('qualification', true);
        $experience   = $this->input->post('experience', true);
        $about        = $this->input->post('description', true);
        $date         = date("d-m-Y h:i:s A");

        // Escape for HTML email
        $safe_job_position  = htmlspecialchars($job_position, ENT_QUOTES, 'UTF-8');
        $safe_fname         = htmlspecialchars($fname, ENT_QUOTES, 'UTF-8');
        $safe_lname         = htmlspecialchars($lname, ENT_QUOTES, 'UTF-8');
        $safe_email         = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safe_contact       = htmlspecialchars($contact, ENT_QUOTES, 'UTF-8');
        $safe_qualification = htmlspecialchars($qualification, ENT_QUOTES, 'UTF-8');
        $safe_experience    = htmlspecialchars($experience, ENT_QUOTES, 'UTF-8');
        $safe_about         = nl2br(htmlspecialchars($about, ENT_QUOTES, 'UTF-8'));
        $safe_date          = htmlspecialchars($date, ENT_QUOTES, 'UTF-8');

        $document = "";

        // -------------------------
        // 4. Resume upload (optional)
        // -------------------------
        if (!empty($_FILES['resume']['name'])) {
            $config['upload_path']   = 'uploads/';
            $config['allowed_types'] = 'pdf|doc|docx';
            $config['max_size']      = 2048; // 2MB
            $config['file_name']     = $_FILES['resume']['name'];

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('resume')) {
                $uploadData = $this->upload->data();
                $document   = $uploadData['file_name'];
            } else {
                // If resume is mandatory, you can treat this as an error instead
                return redirect('email_send/p/career?newsletter_msg=resume_failed&resume_msg='. strip_tags($this->upload->display_errors()));
            }
        }

        // -------------------------
        // 5. PHPMailer configuration
        // -------------------------
        $subject = "New Career Form Submission from {$safe_fname} {$safe_lname}";

        $mail = $this->phpmailer_lib->load();

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'atlinfo@atlantasys.com';
        $mail->Password   = 'bjhe zlxl mugx vgsl';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('atlinfo@atlantasys.com', $safe_fname);
        $mail->addAddress('hr@atlantasys.com');

        if (!empty($document)) {
            $mail->addAttachment("uploads/" . $document);
        }

        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $mailContent = "
            <p><strong>Hi Team,</strong></p>
            <p>We have received a new career form submission from {$safe_fname} {$safe_lname} for the <strong>{$safe_job_position}</strong> position. Below are the details provided:</p>
            <table style='width:100%'>
                <tr>
                    <td>Full Name</td>
                    <td>{$safe_fname} {$safe_lname}</td>
                </tr>
                <tr>
                    <td>Email Address</td>
                    <td>{$safe_email}</td>
                </tr>
                <tr>
                    <td>Phone Number</td>
                    <td>{$safe_contact}</td>
                </tr>
                <tr>
                    <td>Qualification</td>
                    <td>{$safe_qualification}</td>
                </tr>
                <tr>
                    <td>Experience</td>
                    <td>{$safe_experience}</td>
                </tr>
                <tr>
                    <td>About</td>
                    <td>{$safe_about}</td>
                </tr>
                <tr>
                    <td>Submitted On</td>
                    <td>{$safe_date}</td>
                </tr>
            </table>
        ";

        $mail->Body = $mailContent;

        // -------------------------
        // 6. Send email + save in DB
        // -------------------------
        if ($mail->send()) {

            $data = [
                'job_position'  => $job_position,
                'fname'         => $fname,
                'lname'         => $lname,
                'email'         => $email,
                'contact'       => $contact,
                'qualification' => $qualification,
                'experience'    => $experience,
                'about'         => $about,
                'date'          => $date,
                'resume'        => $document,
            ];

            $this->fetch->insert_data('career_form', $data);

            return redirect("email_send/p/career?newsletter_msg=career_success");
        } else {
            // log_message('error', 'Career mail error: ' . $mail->ErrorInfo);
            return redirect("email_send/p/career?newsletter_msg=career_failed");
        }
    }

	public function support_ticket()
	{
		header('Content-Type: application/json');

		if (!$this->input->is_ajax_request()) {
			echo json_encode([
				'status' => false,
				'message' => 'Invalid Request'
			]);
			exit;
		}

		$this->load->library('form_validation');

		// VALIDATION
		$this->form_validation->set_rules('name', 'Full Name', 'trim|required|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|max_length[150]');
		$this->form_validation->set_rules('phone', 'Phone Number', 'trim|required|min_length[7]|max_length[20]');
		$this->form_validation->set_rules('company', 'Company Name', 'trim|required|max_length[200]');
		$this->form_validation->set_rules('category', 'Category', 'trim|required');
		$this->form_validation->set_rules('priority', 'Priority', 'trim|required');
		$this->form_validation->set_rules('subject', 'Subject', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('message', 'Issue Description', 'trim|required|min_length[10]');

		if ($this->form_validation->run() == FALSE) {

			echo json_encode([
				'status' => false,
				'message' => strip_tags(validation_errors())
			]);
			exit;
		}

		// PRIVACY CHECK
		if (!$this->input->post('agree')) {

			echo json_encode([
				'status' => false,
				'message' => 'Please accept Privacy Policy.'
			]);
			exit;
		}

		// CAPTCHA CHECK
		$captcha = $this->input->post('g-recaptcha-response');

		if (empty($captcha)) {

			echo json_encode([
				'status' => false,
				'message' => 'Please verify reCAPTCHA.'
			]);
			exit;
		}

		$secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';

		$verifyResponse = @file_get_contents(
			'https://www.google.com/recaptcha/api/siteverify?secret=' .
			$secret .
			'&response=' .
			$captcha
		);

		$responseData = json_decode($verifyResponse);

		if (!$responseData || empty($responseData->success)) {

			echo json_encode([
				'status' => false,
				'message' => 'Captcha verification failed.'
			]);
			exit;
		}

		// FORM DATA
		$name      = $this->input->post('name', true);
		$email     = $this->input->post('email', true);
		$phone     = $this->input->post('phone', true);
		$company   = $this->input->post('company', true);
		$category  = $this->input->post('category', true);
		$priority  = $this->input->post('priority', true);
		$subject   = $this->input->post('subject', true);
		$message   = $this->input->post('message', true);

		// FILE UPLOAD (OPTIONAL)
		$attachment = '';

		if (!empty($_FILES['attachment']['name'])) {

			if (!is_dir('./uploads/support/')) {
				mkdir('./uploads/support/', 0777, true);
			}

			$config['upload_path']   = './uploads/support/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|doc|docx|txt|zip';
			$config['max_size']      = 10240;
			$config['encrypt_name']  = TRUE;

			$this->load->library('upload');
			$this->upload->initialize($config);

			if ($this->upload->do_upload('attachment')) {

				$uploadData = $this->upload->data();
				$attachment = $uploadData['file_name'];

			} else {

				echo json_encode([
					'status' => false,
					'message' => strip_tags($this->upload->display_errors())
				]);
				exit;
			}
		}

		// INSERT FIRST
		$insertData = [

			'name'       => $name,
			'email'      => $email,
			'phone'      => $phone,
			'company'    => $company,
			'category'   => $category,
			'priority'   => $priority,
			'subject'    => $subject,
			'message'    => $message,
			'attachment' => $attachment,
			'status'     => 'Open',
			'created_at' => date('Y-m-d H:i:s')

		];

		$this->db->insert('support_tickets', $insertData);

		$insert_id = $this->db->insert_id();

		// GENERATE SEQUENTIAL TICKET ID
		$ticket_id =
			'ATS-' .
			date('Y') .
			'-' .
			str_pad($insert_id, 6, '0', STR_PAD_LEFT);

		// UPDATE SAME RECORD
		$this->db
			->where('id', $insert_id)
			->update('support_tickets', [
				'ticket_id' => $ticket_id
			]);

		try {

			// COMPANY MAIL
			$mail = $this->phpmailer_lib->load();

			$mail->isSMTP();
			$mail->Host       = 'smtp.gmail.com';
			$mail->SMTPAuth   = true;
			$mail->Username   = 'atlinfo@atlantasys.com';
			$mail->Password   = 'bjhe zlxl mugx vgsl';
			$mail->SMTPSecure = 'tls';
			$mail->Port       = 587;

			$mail->setFrom('atlinfo@atlantasys.com', 'AtlantaSys Support');

			$mail->addAddress('support@atlantasys.com');

			if (!empty($attachment)) {
				$mail->addAttachment('./uploads/support/' . $attachment);
			}

			$mail->isHTML(true);

			$mail->Subject = 'New Support Ticket - ' . $ticket_id;

			$mail->Body = "
			<h2>New Support Ticket Received</h2>

			<table border='1' cellpadding='8' cellspacing='0' width='100%'>
				<tr><td><strong>Ticket ID</strong></td><td>{$ticket_id}</td></tr>
				<tr><td><strong>Name</strong></td><td>{$name}</td></tr>
				<tr><td><strong>Email</strong></td><td>{$email}</td></tr>
				<tr><td><strong>Phone</strong></td><td>{$phone}</td></tr>
				<tr><td><strong>Company</strong></td><td>{$company}</td></tr>
				<tr><td><strong>Category</strong></td><td>{$category}</td></tr>
				<tr><td><strong>Priority</strong></td><td>{$priority}</td></tr>
				<tr><td><strong>Subject</strong></td><td>{$subject}</td></tr>
				<tr><td><strong>Issue</strong></td><td>{$message}</td></tr>
			</table>
			";

			$mail->send();

			// CUSTOMER MAIL
			$mail2 = $this->phpmailer_lib->load();

			$mail2->isSMTP();
			$mail2->Host       = 'smtp.gmail.com';
			$mail2->SMTPAuth   = true;
			$mail2->Username   = 'atlinfo@atlantasys.com';
			$mail2->Password   = 'bjhe zlxl mugx vgsl';
			$mail2->SMTPSecure = 'tls';
			$mail2->Port       = 587;

			$mail2->setFrom('atlinfo@atlantasys.com', 'AtlantaSys Support');

			$mail2->addAddress($email);

			$mail2->isHTML(true);

			$mail2->Subject = 'Support Request Received - ' . $ticket_id;

			$mail2->Body = "
			<h2>Support Ticket Created Successfully</h2>

			<p>Hello {$name},</p>

			<p>
				Thank you for contacting AtlantaSys Support.
			</p>

			<p>
				<strong>Ticket ID:</strong> {$ticket_id}<br>
				<strong>Status:</strong> Open
			</p>

			<p>
				Our support team has received your request and will get back to you shortly.
			</p>

			<br>

			<p>
				Regards,<br>
				AtlantaSys Support Team
			</p>
			";

			$mail2->send();

		} catch (Exception $e) {

			log_message('error', $e->getMessage());
		}

		echo json_encode([
			'status'    => true,
			'ticket_id' => $ticket_id,
			'message'   => 'Support ticket created successfully.'
		]);

		exit;
	}
	
	public function partner()
	{
	    $this->load->library(['form_validation']);
	    $this->load->helper('url');

	    // Only allow POST
	    if ($this->input->method() !== 'post') {
	        return redirect('email_send/p/partner-with-us');
	    }

	    date_default_timezone_set('Asia/Kolkata');
	    $date = date("d-m-Y h:i:s A");

	    // -------------------------
	    // 1. Form validation rules
	    // -------------------------
	    $this->form_validation->set_rules(
	        'enquiry',
	        'Type of Enquiry',
	        'trim|required|min_length[2]|max_length[100]'
	    );
	    $this->form_validation->set_rules(
	        'name',
	        'Full Name',
	        'trim|required|min_length[2]|max_length[100]'
	    );
	    $this->form_validation->set_rules(
	        'email',
	        'Email Address',
	        'trim|required|valid_email|max_length[150]'
	    );
	    $this->form_validation->set_rules(
	        'contact',
	        'Phone Number',
	        'trim|required|min_length[7]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
	        ['regex_match' => 'Please enter a valid phone number.']
	    );
	    $this->form_validation->set_rules(
	        'company',
	        'Company Name',
	        'trim|required|min_length[2]|max_length[150]'
	    );
	    $this->form_validation->set_rules(
	        'subject',
	        'Subject Line',
	        'trim|required|min_length[3]|max_length[200]'
	    );
	    $this->form_validation->set_rules(
	        'message',
	        'Message',
	        'trim|required|min_length[5]'
	    );

	    if ($this->form_validation->run() === FALSE) {
	        return redirect('email_send/p/partner-with-us?newsletter_msg=validation_failed&msg='. strip_tags(validation_errors()));
	    }

	    // -------------------------
	    // 2. reCAPTCHA validation
	    // -------------------------
	    $recaptchaResponse = $this->input->post('g-recaptcha-response');
	    if (!$recaptchaResponse) {
	        return redirect('email_send/p/partner-with-us?newsletter_msg=captcha');
	    }

	    $secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk'; // same as other forms
	    $verifyResponse = @file_get_contents(
	        'https://www.google.com/recaptcha/api/siteverify?secret='
	        . $secret
	        . '&response='
	        . $recaptchaResponse
	    );
	    $responseData = $verifyResponse ? json_decode($verifyResponse) : null;

	    if (!$responseData || empty($responseData->success)) {
	        return redirect('email_send/p/partner-with-us?newsletter_msg=captcha-failed');
	    }

	    // -------------------------
	    // 3. Get and sanitize fields
	    // -------------------------
	    $enquiry = $this->input->post('enquiry', true);
	    $name    = $this->input->post('name', true);
	    $email   = $this->input->post('email', true);
	    $contact = $this->input->post('contact', true);
	    $company = $this->input->post('company', true);
	    $sub     = $this->input->post('subject', true);
	    $mess    = $this->input->post('message', true);

	    // -------------------------
	    // 4. Blacklist / spam check
	    // -------------------------
	    foreach ($this->blacklistedPatterns as $pattern) {
	        if (preg_match($pattern, $mess) || preg_match($pattern, $sub)) {
	            return redirect('email_send/p/partner-with-us?newsletter_msg=spam-content');
	        }
	    }

	    // -------------------------
	    // 5. Escape for HTML email
	    // -------------------------
	    $safe_enquiry = htmlspecialchars($enquiry, ENT_QUOTES, 'UTF-8');
	    $safe_name    = htmlspecialchars($name,    ENT_QUOTES, 'UTF-8');
	    $safe_email   = htmlspecialchars($email,   ENT_QUOTES, 'UTF-8');
	    $safe_contact = htmlspecialchars($contact, ENT_QUOTES, 'UTF-8');
	    $safe_company = htmlspecialchars($company, ENT_QUOTES, 'UTF-8');
	    $safe_sub     = htmlspecialchars($sub,     ENT_QUOTES, 'UTF-8');
	    $safe_mess    = nl2br(htmlspecialchars($mess, ENT_QUOTES, 'UTF-8'));
	    $safe_date    = htmlspecialchars($date,    ENT_QUOTES, 'UTF-8');

	    // -------------------------
	    // 6. PHPMailer config
	    // -------------------------
	    $mail = $this->phpmailer_lib->load();

	    $mail->isSMTP();                          
		$mail->Host       = 'smtp.gmail.com';  
		$mail->SMTPAuth   = true;                
		$mail->Username   = 'atlinfo@atlantasys.com'; 
		$mail->Password   = 'bjhe zlxl mugx vgsl';  
		$mail->SMTPSecure = 'tls';              
		$mail->Port       = 587;

	    $mail->setFrom('atlinfo@atlantasys.com', $safe_name);
	    $mail->addAddress('krishna.designer@abcit.in');

	    $mail->Subject = 'Partnership Form Submission';
	    $mail->isHTML(true);
	    $mail->CharSet = 'UTF-8';

	    $mailContent = "
	        <p><strong>Hi Team,</strong></p>
	        <p>We have received a new partnership form submission from {$safe_company} ({$safe_name}). The details are as follows:</p>
	        <table style='width:100%'>
	            <tr>
	                <td>Full Name</td>
	                <td>{$safe_name}</td>
	            </tr>
	            <tr>
	                <td>Email Address</td>
	                <td>{$safe_email}</td>
	            </tr>
	            <tr>
	                <td>Phone Number</td>
	                <td>{$safe_contact}</td>
	            </tr>
	            <tr>
	                <td>Type of Enquiry</td>
	                <td>{$safe_enquiry}</td>
	            </tr>
	            <tr>
	                <td>Company Name</td>
	                <td>{$safe_company}</td>
	            </tr>
	            <tr>
	                <td>Subject Line</td>
	                <td>{$safe_sub}</td>
	            </tr>
	            <tr>
	                <td>Message</td>
	                <td>{$safe_mess}</td>
	            </tr>
	            <tr>
	                <td>Submitted On</td>
	                <td>{$safe_date}</td>
	            </tr>
	        </table><br>
	        <p>Please review the request and follow up as needed to initiate the partnership process.</p>
	    ";

	    $mail->Body = $mailContent;

	    // -------------------------
	    // 7. Send email & save DB
	    // -------------------------
	    if ($mail->send()) {
	        $data = [
	            'enquiry'  => $enquiry,
	            'name'     => $name,
	            'email'    => $email,
	            'contact'  => $contact,
	            'company'  => $company,
	            'subject'  => $sub,
	            'message'  => $mess,
	            'datetime' => $date,
	        ];

	        $this->fetch->insert_data('partner', $data);

	        return redirect("email_send/p/partner-with-us?newsletter_msg=partner_success");
	    } else {
	        // log_message('error', 'Partner mail error: ' . $mail->ErrorInfo);
	        return redirect("email_send/p/partner-with-us?newsletter_msg=partner_failed");
	    }
	}

	public function quotation_send()
	{
	    $this->load->library(['form_validation']);
	    $this->load->helper('url');

	    // Only allow POST
	    if ($this->input->method() !== 'post') {
	        redirect('home/index');
	        return;
	    }

	    date_default_timezone_set('Asia/Kolkata');

	    // --------------------------------
	    // 1. Check "I agree" checkbox
	    // --------------------------------
	    if (!$this->input->post('privacy')) {
            $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('home/index');
            $separator = (parse_url($ref, PHP_URL_QUERY)) ? '&' : '?';
            redirect($ref . $separator . 'newsletter_msg=privacy_error');
            return;
	    }

	    // --------------------------------
	    // 2. Form validation rules
	    // --------------------------------
	    $this->form_validation->set_rules(
	        'full_name',
	        'Full Name',
	        'trim|required|min_length[2]|max_length[100]'
	    );
	    $this->form_validation->set_rules(
	        'mobile_no',
	        'Mobile Number',
	        'trim|required|min_length[7]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
	        ['regex_match' => 'Please enter a valid mobile number.']
	    );
	    $this->form_validation->set_rules(
	        'email',
	        'Email',
	        'trim|required|valid_email|max_length[150]'
	    );
	    $this->form_validation->set_rules(
	        'location',
	        'Location',
	        'trim|required|max_length[200]'
	    );
	    $this->form_validation->set_rules(
	        'message',
	        'Message',
	        'trim|required|min_length[5]'
	    );
	    $this->form_validation->set_rules(
	        'company_name',
	        'Company Name',
	        'trim|max_length[200]'
	    );
	    $this->form_validation->set_rules(
	        'product_name',
	        'Product Name',
	        'trim|required|max_length[200]'
	    );

	    if ($this->form_validation->run() === FALSE) {
	        // Send validation errors back via flashdata
	        $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('home/index');
	        $separator = (parse_url($ref, PHP_URL_QUERY)) ? '&' : '?';
            redirect($ref . $separator . 'newsletter_msg=validation_failed&msg'. strip_tags(validation_errors()));
            return;
	    }

	    // --------------------------------
	    // 3. reCAPTCHA validation
	    // --------------------------------
	    $recaptchaResponse = $this->input->post('g-recaptcha-response');
	    if (!$recaptchaResponse) {
            $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('home/index');
            $separator = (parse_url($ref, PHP_URL_QUERY)) ? '&' : '?';
            redirect($ref . $separator . 'newsletter_msg=captcha');
            return;

	    }

	    $secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk'; // move to config/env later
	    $verifyResponse = @file_get_contents(
	        'https://www.google.com/recaptcha/api/siteverify?secret='
	        . $secret
	        . '&response='
	        . $recaptchaResponse
	    );
	    $responseData = $verifyResponse ? json_decode($verifyResponse) : null;

	    if (!$responseData || empty($responseData->success)) {
	        $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('home/index');
	        $separator = (parse_url($ref, PHP_URL_QUERY)) ? '&' : '?';
            redirect($ref . $separator . 'newsletter_msg=captcha-failed');
            return;
	    }

	    // --------------------------------
	    // 4. Get and sanitize form inputs
	    // (all passed validation already)
	    // --------------------------------
	    $full_name    = $this->input->post('full_name', true);
	    $mobile_no    = $this->input->post('mobile_no', true);
	    $email        = $this->input->post('email', true);
	    $location     = $this->input->post('location', true);
	    $company_name = $this->input->post('company_name', true);
	    $mess         = $this->input->post('message', true);
	    $product_name = $this->input->post('product_name', true);
	    $pro_id       = (int) $this->input->post('pro_id');
	    $date         = date("d-m-Y h:i:s A");

	    // Escape for HTML email body
	    $safe_full_name   = htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8');
	    $safe_email       = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
	    $safe_mobile_no   = htmlspecialchars($mobile_no, ENT_QUOTES, 'UTF-8');
	    $safe_location    = htmlspecialchars($location, ENT_QUOTES, 'UTF-8');
	    $safe_company     = htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8');
	    $safe_message     = nl2br(htmlspecialchars($mess, ENT_QUOTES, 'UTF-8'));
	    $safe_product     = htmlspecialchars($product_name, ENT_QUOTES, 'UTF-8');
	    $safe_date        = htmlspecialchars($date, ENT_QUOTES, 'UTF-8');

	    // 5. Build the email content
	    $htmlMessage = "<html><body>
	        <p><strong>Hi Team,</strong></p>
	        <p>{$safe_full_name} has inquired for a quotation of <strong>{$safe_product}</strong>. Details are as follows:</p>
	        <table style='width:100%; border-collapse: collapse;'>
	            <tr><td><strong>Full Name</strong></td><td>{$safe_full_name}</td></tr>
	            <tr><td><strong>Email Address</strong></td><td>{$safe_email}</td></tr>
	            <tr><td><strong>Contact Number</strong></td><td>{$safe_mobile_no}</td></tr>
	            <tr><td><strong>Company</strong></td><td>{$safe_company}</td></tr>
	            <tr><td><strong>Location</strong></td><td>{$safe_location}</td></tr>
	            <tr><td><strong>Query Message</strong></td><td>{$safe_message}</td></tr>
	            <tr><td><strong>Enquiry Date</strong></td><td>{$safe_date}</td></tr>
	        </table>
	    </body></html>";

	    // 6. Insert into DB (safe via Query Builder)
	    $quotation = [
	        'full_name'    => $full_name,
	        'mobile_no'    => $mobile_no,
	        'email'        => $email,
	        'location'     => $location,
	        'company_name' => $company_name,
	        'message'      => $mess,
	        'product_name' => $product_name,
	        'date'         => $date,
	    ];

	    $this->fetch->insert_data('quotation', $quotation);

	    // 7. Send email via PHPMailer
	    $mail = $this->phpmailer_lib->load();

	    $mail->isSMTP();
	    $mail->Host       = 'smtp.gmail.com';
	    $mail->SMTPAuth   = true;
	    $mail->Username   = 'atlinfo@atlantasys.com';      // move to config/env
	    $mail->Password   = 'bjhe zlxl mugx vgsl';         // move to config/env
	    $mail->SMTPSecure = 'tls';
	    $mail->Port       = 587;

	    $mail->setFrom('atlinfo@atlantasys.com', $safe_full_name);
	    $mail->addAddress('enquiry@atlantasys.com');

	    $mail->Subject = "{$safe_full_name} has inquired for a Quotation of {$safe_product}";
	    $mail->isHTML(true);
	    $mail->Body = $htmlMessage;

	    if ($mail->send()) {
            redirect('home/index?newsletter_msg=quotation_success');
            return;
	    } else {
	        // log_message('error', 'Quotation mail error: ' . $mail->ErrorInfo);
            redirect('home/index?newsletter_msg=quotation_error');
            return;
	    }
	}

	public function ads_lead()
	{
		header('Content-Type: application/json');

		if (!$this->input->is_ajax_request()) {
			echo json_encode([
				'status'=>false,
				'message'=>'Invalid Request'
			]);
			exit;
		}

		$this->load->library('form_validation');

		$this->form_validation->set_rules('name','Name','required|trim');
		$this->form_validation->set_rules('company','Company','required|trim');
		$this->form_validation->set_rules('email','Email','required|valid_email');
		$this->form_validation->set_rules('phone','Phone','required');
		$this->form_validation->set_rules('fleet_size','Fleet Size','required');
		$this->form_validation->set_rules('industry','Industry','required');

		if($this->form_validation->run()==FALSE){

			echo json_encode([
				'status'=>false,
				'message'=>strip_tags(validation_errors())
			]);

			exit;
		}

		$data=array(

			'campaign_type'=>$this->input->post('campaign_type',TRUE),

			'campaign_name'=>$this->input->post('campaign_name',TRUE),

			'landing_page'=>$this->input->post('landing_page',TRUE),

			'product'=>$this->input->post('product',TRUE),

			'name'=>$this->input->post('name',TRUE),

			'company'=>$this->input->post('company',TRUE),

			'phone'=>$this->input->post('phone',TRUE),

			'email'=>$this->input->post('email',TRUE),

			'fleet_size'=>$this->input->post('fleet_size',TRUE),

			'industry'=>$this->input->post('industry',TRUE),

			'message'=>$this->input->post('message',TRUE),

			'utm_source'=>$this->input->post('utm_source',TRUE),

			'utm_medium'=>$this->input->post('utm_medium',TRUE),

			'utm_campaign'=>$this->input->post('utm_campaign',TRUE),

			'utm_term'=>$this->input->post('utm_term',TRUE),

			'utm_content'=>$this->input->post('utm_content',TRUE),

			'gclid'=>$this->input->post('gclid',TRUE),

			'ip_address'=>$this->input->ip_address(),

			'user_agent'=>$this->input->user_agent(),

			'created_at'=>date('Y-m-d H:i:s')

		);

		$this->db->insert('ads_leads',$data);

		$insert_id=$this->db->insert_id();

		if(!$insert_id){

			echo json_encode([
				'status'=>false,
				'message'=>'Unable to save lead.'
			]);

			exit;
		}

		// MAIL START

		$mail=$this->phpmailer_lib->load();

		$mail->isSMTP();

		$mail->Host='smtp.gmail.com';

		$mail->SMTPAuth=true;

		$mail->Username='atlinfo@atlantasys.com';

		$mail->Password='YOUR APP PASSWORD';

		$mail->SMTPSecure='tls';

		$mail->Port=587;

		$mail->setFrom('atlinfo@atlantasys.com','Atlanta Systems');

		$mail->addAddress('enquiry@atlantasys.com');

		$mail->isHTML(true);

		$mail->Subject='New Google Ads Lead - AVD-201';

		$mail->Body='
		<h2>New Lead</h2>

		<table border="1" cellpadding="8">

		<tr><td>Name</td><td>'.$data['name'].'</td></tr>

		<tr><td>Company</td><td>'.$data['company'].'</td></tr>

		<tr><td>Email</td><td>'.$data['email'].'</td></tr>

		<tr><td>Phone</td><td>'.$data['phone'].'</td></tr>

		<tr><td>Fleet Size</td><td>'.$data['fleet_size'].'</td></tr>

		<tr><td>Industry</td><td>'.$data['industry'].'</td></tr>

		<tr><td>Message</td><td>'.$data['message'].'</td></tr>

		</table>';

		if($mail->send()){

			echo json_encode([
				'status'=>true,
				'message'=>'Thank you! Our team will contact you shortly.'
			]);

		}else{

			echo json_encode([
				'status'=>false,
				'message'=>'Lead saved but mail failed.'
			]);

		}

	}
	
}
