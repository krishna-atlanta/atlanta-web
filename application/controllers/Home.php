<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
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
		date_default_timezone_set("Asia/Kolkata");
		$this->load->library('phpmailer_lib');
	}
	public function index()
	{
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$category = $this->fetch->fetch_all_cond("product_categories","1");
		
		$ais_140 = $this->fetch->fetch_details('products','pro_cat','AIS-140 (Vehicle Tracking Device)');
		$blog = $this->fetch->latest_cond("DESC","status","1","3","blog");
		
		$this->load->view('public/index',["cat"=>$all,"ais"=>$ais_140,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"blogs"=>$blog,"cate"=>$category]);
	}
	public function page($data,$para="")
	{
		if ( ! preg_match('/^[A-Za-z0-9_-]+$/', $data) OR ! file_exists(APPPATH.'views/public/'.$data.'.php')) {
			show_404();
			return;
		}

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
				
		$this->load->view("public/".$data,["careers"=>$career,"product"=>$pro,"cat"=>$all,"faqs"=>$faq,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"blogsall"=>$all_blog,"cate"=>$category,"counts"=>$count,"categ"=>$catt]);
	}
	
	public function newsletter()
	{
	    $this->load->library(['form_validation']);
	    $this->load->helper('url');

	    // Only allow POST
	    if ($this->input->method() !== 'post') {
	        redirect('home/index');
	        return;
	    }

	    $email = strtolower(trim($this->input->post('email', true)));

		// Check if email already exists
		$exists = $this->db
		    ->select('id')
		    ->from('newsletter')
		    ->where('email', $email)
		    ->limit(1)
		    ->get()
		    ->num_rows();

		if ($exists > 0) {
		    redirect("home/index?newsletter_msg=already");
		    return;
		}


	    // -------------------------
	    // 1. Form Validation
	    // -------------------------
	    $this->form_validation->set_rules(
	        'email',
	        'Email',
	        'trim|required|valid_email|max_length[150]'
	    );

	    if ($this->form_validation->run() === FALSE) {
	        // Send validation errors back (first error or all, as you like)
	       	$msg = strip_tags(validation_errors());
			redirect('home/index?newsletter_msg=validation_failed&msg=' . urlencode($msg));
	        return;
	    }

	    // -------------------------
	    // 2. Get reCAPTCHA response
	    // -------------------------
	    $recaptchaResponse = $this->input->post('g-recaptcha-response', true);

	    if (!$recaptchaResponse) {
	        redirect("home/index?newsletter_msg=captcha");
	        return;
	    }

	    // 3. Verify with Google (move secret to config/env in real code)
	    $secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
	    $verifyResponse = @file_get_contents(
	        'https://www.google.com/recaptcha/api/siteverify?secret='
	        . $secret
	        . '&response='
	        . $recaptchaResponse
	    );
	    $responseData = $verifyResponse ? json_decode($verifyResponse) : null;

	    if (!$responseData || empty($responseData->success)) {
	        redirect("home/index?newsletter_msg=captcha-failed");
	        return;
	    }

	    // -------------------------
	    // 4. Captcha verified, process newsletter
	    // -------------------------
	    date_default_timezone_set('Asia/Kolkata');

	    // safer email input (already validated above)
	    $email = $this->input->post('email', true);
	    $date  = date("d-m-Y h:i:s A");

	    // 5. Setup PHPMailer
	    $mail = $this->phpmailer_lib->load();

	    $mail->isSMTP();
	    $mail->Host       = 'smtp.gmail.com';
	    $mail->SMTPAuth   = true;
	    $mail->Username   = 'atlinfo@atlantasys.com';
	    $mail->Password   = 'bjhe zlxl mugx vgsl'; // move to config/env
	    $mail->SMTPSecure = 'tls';
	    $mail->Port       = 587;

	    $mail->setFrom('atlinfo@atlantasys.com', 'Atlanta');
	    $mail->addAddress('enquiry@atlantasys.com');

	    $mail->Subject = "New Newsletter Subscription Form Submission";
	    $mail->isHTML(true);

	    // Escape email before putting into HTML
	    $safe_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

	    $message  = '<html><body>';
	    $message .= "<p><strong>Hi Team,</strong></p>
	                 <p>We have received a new newsletter subscription from 
	                 <strong>{$safe_email}</strong>. Please add the subscriber to our newsletter mailing list.</p>";
	    $message .= "</body></html>";

	    $mail->Body = $message;

	    if ($mail->send()) {
	        // Save in database
	        $data = [
	            'email'    => $email,
	            'datetime' => $date
	        ];
	        $this->fetch->insert_data('newsletter', $data);

	        redirect("home/index?newsletter=success");
	    } else {
	        
	        redirect("home/index?newsletter=error");
	    }

	    redirect("home/index");
	}

	public function brochure()
	{
	    // Load libraries
	    $this->load->library(['form_validation']);

	    // Only allow POST
	    if ($this->input->method() !== 'post') {
	        redirect('home/index');
	        return;
	    }

	    // -------------------------
	    // 1. Form Validation
	    // -------------------------
	    $this->form_validation->set_rules(
	        'name',
	        'Name',
	        'trim|required|min_length[2]|max_length[100]'
	    );

	    $this->form_validation->set_rules(
	        'email',
	        'Email',
	        'trim|required|valid_email|max_length[150]'
	    );

	    if ($this->form_validation->run() === FALSE) {
	        // You can customize this message; here we show generic + first error set
	        $msg = strip_tags(validation_errors());
			redirect('home/index?newsletter_msg=' . urlencode($msg));
	        return;
	    }

	    // -------------------------
	    // 2. reCAPTCHA Validation
	    // -------------------------
	    $brochure_recaptchaResponse = $this->input->post('g-recaptcha-response');

	    if (!$brochure_recaptchaResponse) {
	        redirect("home/index?newsletter_msg=captcha");
	        return;
	    }

	    $brochure_secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
	    $brochure_verifyResponse = @file_get_contents(
	        'https://www.google.com/recaptcha/api/siteverify?secret='
	        . $brochure_secret
	        . '&response='
	        . $brochure_recaptchaResponse
	    );
	    $brochure_responseData = $brochure_verifyResponse ? json_decode($brochure_verifyResponse) : null;

	    if (!$brochure_responseData || empty($brochure_responseData->success)) {
	        redirect("home/index?newsletter_msg=captcha-failed");
	        return;
	    }

	    // -------------------------
	    // 3. Process Request (Email + DB)
	    // -------------------------
	    date_default_timezone_set('Asia/Kolkata');

	    // Safer input
	    $name  = $this->input->post('name', true);   // XSS filter
	    $email = $this->input->post('email', true);
	    $date  = date("d-m-Y h:i:s A");

	    // PHPMailer
	    $mail = $this->phpmailer_lib->load();
	    $mail->isSMTP();
	    $mail->Host       = 'smtp.gmail.com';
	    $mail->SMTPAuth   = true;
	    $mail->Username   = 'atlinfo@atlantasys.com';
	    $mail->Password   = 'bjhe zlxl mugx vgsl';
	    $mail->SMTPSecure = 'tls';
	    $mail->Port       = 587;

	    $mail->setFrom('atlinfo@atlantasys.com', 'Atlanta');
	    $mail->addAddress($email);
	    $mail->Subject = 'Download - Atlanta Product Catalogue';
	    $mail->isHTML(true);

	    // Basic escaping in message
	    $safe_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

	    $message = '<html><body>';
	    $message .= "<p><strong>Hey {$safe_name},</strong></p>
	        <p>Thank you for your interest in Atlanta Systems!<br><br>
	        As promised, we’ve sent a copy of our product catalogue for you to explore.
	        We hope you find the content insightful and valuable.<br>
	        <a href='https://www.atlantasys.com/brochure/Product Catalogue 2025.pdf' target='_blank'>
	            Download Product Catalogue
	        </a>
	        <br><br>Should you have any questions or need further information, feel free to reach out.
	        <br><br>Best regards,<br>Team Atlanta</p>";
	    $message .= '</body></html>';

	    $mail->Body = $message;

	    if ($mail->send()) {
	        $data = [
	            'name'     => $name,
	            'email'    => $email,
	            'datetime' => $date,
	        ];

	        $this->fetch->insert_data('brochure_download', $data);

	        redirect("home/index?newsletter_msg=brochure_success");
	    } else {
	        redirect("home/index?newsletter_msg=brochure_failed");
	    }
	}
	
	public function tracking($para)
	{			
		$this->output->set_header("Cache-Control: public, max-age=2592000");
		$data['para'] = $para;
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		
		//$val1 = ["-","+"];
		//$val2 = [" ","-"];
		$val1 = ["-","."];
		$val2 = [" ","-"];
		$catname = strtolower(str_replace($val1,$val2,$para));
		//echo $catname; exit;
		
		$cat = $this->fetch->fetch_details('product_categories','name',$catname);
		
		$id = $cat->id;
		
		$category = $this->fetch->fetch_all_cond_except("product_categories",$id,"1");
		
		$current_cat = $this->fetch->fetch_one("product_categories","id",$id,"status","1");
		
		$catt = $this->fetch->fetch_all_cond("product_categories","1");
		
		$pro = $this->fetch->fetch_multiple_detail("products","pro_cat",$id,"status","1");
		
		$count = $this->fetch->count_cond("products","pro_cat",$id,"status","1");
		
		$cache_version = $this->fetch->content_cache_version();
		
		$this->load->view("public/category",["pro_cat"=>$cat,"product"=>$pro,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"cate"=>$category,"curr_cat"=>$current_cat,"counts"=>$count,"categ"=>$catt,"active"=>$id,"para"=>$para,"cache_version"=>$cache_version]);
	}

	public function category_section_ajax($para)
{
    // SAME SLUG LOGIC
    $val1 = ["-","."];
    $val2 = [" ","-"];
    $catname = strtolower(str_replace($val1,$val2,$para));

    $cat = $this->fetch->fetch_details('product_categories','name',$catname);

    if (!$cat) {
        show_error('Category not found', 500);
        return;
    }

    $id = $cat->id;

    // SAME DATA AS tracking()
    $category    = $this->fetch->fetch_all_cond_except("product_categories",$id,"1");
    $current_cat = $this->fetch->fetch_one("product_categories","id",$id,"status","1");
    $catt        = $this->fetch->fetch_all_cond("product_categories","1");
    $pro         = $this->fetch->fetch_multiple_detail("products","pro_cat",$id,"status","1");
    $count       = $this->fetch->count_cond("products","pro_cat",$id,"status","1");

    // IMPORTANT: para + active MUST BE PASSED
    $data = [
        "para"     => $para,
        "pro_cat"  => $cat,
        "product"  => $pro,
        "cate"     => $category,
        "curr_cat" => $current_cat,
        "counts"   => $count,
        "categ"    => $catt,
        "active"   => $id
    ];

    // ONLY PARTIAL VIEW
    $this->load->view("public/category_section", $data);
}



	public function detail($data,$id)
	{
		if ( ! preg_match('/^[A-Za-z0-9_-]+$/', $data) OR ! file_exists(APPPATH.'views/public/'.$data.'.php')) {
			show_404();
			return;
		}

		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$career = $this->fetch->fetch_details('career','id',$id);
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$this->load->view("public/$data",['careers'=>$career,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des,'product_id'=>$id]);
	}

	

	public function products($name)
	{
		$actual_name = str_replace("--"," ",$name);
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$product = $this->fetch->fetch_details('products','pro_name',$actual_name);
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$this->load->view("public/product",["pro"=>$product,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}

	public function blogs($name)
	{
		//echo $name; exit;
		$v1 = ["-","ques","*"];
		$v2 = [" ","?","/"];
		$actual_name = str_replace($v1,$v2,$name);
		
		$v11 = ["+","%E2%80%99","@"];
		$v22 = ["-","'","?"];
		$actual_name2 = str_replace($v11,$v22,$actual_name);
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$blog = $this->fetch->fetch_details('blog','title',$actual_name2);
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");

		$this->load->view("public/blog",["blogs"=>$blog,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}
	
	public function fetch_data()
	{

		$connectivity = $this->input->post('connectivity');
		$interface = $this->input->post('hardwareconnectors');
		$power = $this->input->post('powersupply');
		$bluetooth = $this->input->post('bluetooth');
		//$connector = $this->input->post('sim');
		$sim = $this->input->post('sim');
		$ingress = $this->input->post('ingressprotection');
		$battery = $this->input->post('battery');
		$antenna = $this->input->post('antennas');
		$memory = $this->input->post('memory');
		$recording = $this->input->post('recording');
		$channel = $this->input->post('channel');
		$defaultt = $this->input->post('defaultt');
		$connector = $this->input->post('connector');

		$this->load->library("pagination");
		
		$config = array();
		$config["base_url"] = "#";
		$config["total_rows"] = $this->fetch->count_all($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory,$defaultt);
		$config["per_page"] = 50;
		$config["uri_segment"] = 3;
		$config["use_page_numbers"] = TRUE;
		$config["full_tag_open"] = '<ul class="pagination">';
		$config["full_tag_close"] = '</ul>';
		$config["first_tag_open"] = '<li>';
		$config["first_tag_close"] = '</li>';
		$config["last_tag_open"] = '<li>';
		$config["last_tag_close"] = '</li>';
		$config['next_link'] = '&gt;';
		$config["next_tag_open"] = '<li>';
		$config["next_tag_close"] = '</li>';
		$config["prev_link"] = "&lt;";
		$config["prev_tag_open"] = "<li>";
		$config["prev_tag_close"] = "</li>";
		$config["cur_tag_open"] = "<li class='active'><a href='#'>";
		$config["cur_tag_close"] = "</a></li>";
		$config["num_tag_open"] = "<li>";
		$config["num_tag_close"] = "</li>";
		$config["num_links"] = 3;
		$this->pagination->initialize($config);
		$page = $this->uri->segment('3');
		$start = ($page - 1) * $config["per_page"];
		
		$output = array(
			'pagination_link'		=>	$this->pagination->create_links(),
			'product_list'			=>	$this->fetch->fetch_data($config["per_page"], $start, $connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
		);


		echo json_encode($output);
	}
	
	
	public function set_cookie(){
				
				$ch=curl_init();
				curl_setopt($ch,CURLOPT_URL,"http://ip-api.com/json");
				curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
				$result=curl_exec($ch);
				$result=json_decode($result);

				if($result->status=='success'){
				
				$data = [
					'country'		=> $result->country,
					'regionName'	=> $result->regionName,
					'city'			=> $result->city,
					'ip'			=> $result->query,
					'row_created'	=> date("d/m/Y h:i:sa")
				];

				$this->fetch->insert_data('cookie_consent',$data);

				//return redirect("home/index");	

			}
	}
	
}



