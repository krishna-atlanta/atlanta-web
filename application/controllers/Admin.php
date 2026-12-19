<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
	class Admin extends CI_Controller
	{
		//Constructor Declaration
		public function __construct(){
			parent::__construct();
			$this->load->model('Fetch_datas','fetch'); 
			$this->load->library(['session']);
			$this->load->helper('auth');

        	check_admin_session_timeout();
		}
		
		
		public function index()
		{

			$this->load->view('admin/index');
		}
		
		public function home()
		{
			if( ! $this->session->userdata('admin_logged_in') )
			{
				return redirect('login/index');
			}
			$cat_count = $this->fetch->count_list("product_categories","status","1");
			$pro_count = $this->fetch->count_list("products","status","1");
			$faq_count = $this->fetch->count_list("faq","status","1");
			$job_count = $this->fetch->count_list("career","status","1");
			$career_count = $this->fetch->counts("career_form");
			$quotation_count = $this->fetch->counts("quotation");
//			$support_count = $this->fetch->counts("support");
//			$partner_count = $this->fetch->counts("partner");
			$contact_count = $this->fetch->counts("contact");

			$wiki_count = $this->fetch->get_unique_count('pid','wiki_content');

			$cookie_count = $this->fetch->counts("cookie_consents");
			
			/*$this->load->view('admin/home',["category"=>$cat_count,"product"=>$pro_count,"faq"=>$faq_count,"job"=>$job_count,"career"=>$career_count,"support"=>$support_count,"partner"=>$partner_count,"contact"=>$contact_count]);*/
			$this->load->view('admin/home',["category"=>$cat_count,"product"=>$pro_count,"faq"=>$faq_count,"job"=>$job_count,"career"=>$career_count,"contact"=>$contact_count,"wiki"=>$wiki_count,"cookie"=>$cookie_count,"quotation"=>$quotation_count]);
		}
		
		// redirect page function
		public function page($para)
		{
			// not logged in
			if(!$this->session->userdata('admin_logged_in')){
				// save current url
				$this->session->set_userdata(

					'redirect_after_login',
					current_url()
				);
				return redirect('login/index','refresh');
				exit;
			}

			// load data
			$data['spec_cat'] = $this->fetch->fetch_all('specification_category');

			$data['filter_cat'] = $this->fetch->fetch_all('filter_table');

			// load page
			$this->load->view('admin/'.$para,$data);
		}
		
		// =========================
		// APPROVE USERS LIST
		// =========================

		public function approve_users()
		{
			// not logged in
			if(
				!$this->session
				->userdata('admin_logged_in')
			){

				// save current url
				$this->session->set_userdata(

					'redirect_after_login',

					current_url()

				);

				return redirect('login/index');
			}

			// get pending users
			$data['pending_users'] = $this->fetch->get_pending_users();

			// load view
			$this->load->view('admin/users',$data);
		}



		// =========================
		// APPROVE SINGLE USER
		// =========================

		public function approve_user_account($email = null)
		{
			// login check
			if(
				!$this->session
				->userdata('admin_logged_in')
			){

				$this->session->set_userdata(

					'redirect_after_login',

					current_url()

				);

				return redirect('login/index');
			}

			// empty email
			if(empty($email)){

				$this->session->set_flashdata(

					'approve_msg',

					'Invalid user'
				);

				return redirect(
					'admin/approve_users'
				);
			}

			// decode email
			$email =
			urldecode($email);

			// update status
			$update =

			$this->fetch
			->update_user_status(

				$email,

				['status'=>1]

			);

			// success
			if($update){

				$this->session->set_flashdata(

					'approve_msg',

					'User approved successfully.'

				);

			}else{

				$this->session->set_flashdata(

					'approve_msg',

					'User not approved.'

				);
			}

			return redirect(
				'admin/approve_users'
			);
		}
		
		// =========================
		// APPROVE USER AJAX
		// =========================

		public function approve_user_ajax()
		{
			header('Content-Type: application/json');

			$id =
			$this->input->post('id');

			if(empty($id)){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid user'

				]);

				exit;
			}

			$update =

			$this->fetch
			->update_condition(

				'users',

				['status'=>1],

				'id',

				$id
			);

			if($update){

				echo json_encode([

					'status'=>'success'

				]);

			}else{

				echo json_encode([

					'status'=>'error',

					'message'=>'User not approved'

				]);
			}

			exit;
		}



		// =========================
		// REJECT USER AJAX
		// =========================

		public function reject_user_ajax()
		{
			header('Content-Type: application/json');

			$id =
			$this->input->post('id');

			if(empty($id)){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid user'

				]);

				exit;
			}

			$update =

			$this->fetch
			->update_condition(

				'users',

				['status'=>2],

				'id',

				$id
			);

			if($update){

				echo json_encode([

					'status'=>'success'

				]);

			}else{

				echo json_encode([

					'status'=>'error',

					'message'=>'User not rejected'

				]);
			}

			exit;
		}

	}
?>