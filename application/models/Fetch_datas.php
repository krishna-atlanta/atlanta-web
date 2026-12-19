<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Fetch_datas extends CI_Model
{
	//login check function
	public function validate_user($table, $username, $password)
	{
	    // 1. Get user by username / email
	    $user = $this->db
	        ->where('username', $username)
	        ->get($table)
	        ->row();

	    if (!$user) {
	        return false; // no such user
	    }

	    // 2. If password in DB is a bcrypt hash (starts with $2y$)
	    if (strlen($user->password) > 40 && substr($user->password, 0, 4) === '$2y$') {
	        if (password_verify($password, $user->password)) {
	            return $user; // ✅ correct password
	        }
	        return false; // ❌ wrong password
	    }

	    // 3. Fallback for OLD PLAIN-TEXT passwords (like your 1@Asdf rows)
	    if ($user->password === $password) {
	        return $user; // still allow login for old accounts
	    }

	    return false;
	}
	
	//get username function
	public function get_username($id, $tab, $value)
	{
	    $query = $this->db
	                  ->where('id', $id)
	                  ->get($tab);

	    if ($query->num_rows() > 0) 
	    {
	        $row = $query->row();

	        return isset($row->$value) ? $row->$value : false;
	    }

	    return false;
	}
	
	// add function
	public function insert_data($tab,$post)
	{
		$query = $this->db->insert($tab,$post);
		return $query;
	}
	
	public function register($data) {
        $this->db->insert('users', $data);
    }

    public function get_user_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row_array();
    }

    public function verify_user($email) {
        $this->db->where('email', $email);
        $this->db->update('users', ['is_verified' => 1, 'otp' => null]);
    }

	public function increase_otp_attempt($email)
	{
		$this->db->set('otp_attempts', 'otp_attempts + 1', FALSE);

		$this->db->where('email', $email);

		return $this->db->update('users');
	}

    public function get_pending_users() {
	    return $this->db->where('status', 0)->get('users')->result_array();
	}

	public function update_user_status($email, $data) {
	    return $this->db->where('email', $email)->update('users', $data);
	}
	
	public function update_password($email, $new_password)
	{
	    $this->db->where('email', $email);
	    return $this->db->update('users', ['password' => $new_password]);
	}

	public function delete_password_token($token)
	{
	    $this->db->where('token', $token);
	    return $this->db->delete('password_resets');
	}

	public function save_password_reset_token($email, $token)
	{
	    // Delete existing tokens for this email
	    $this->db->where('email', $email);
	    $this->db->delete('password_resets');

	    // Insert new token
	    $data = [
	        'email'      => $email,
	        'token'      => $token,
	        'created_at' => date('Y-m-d H:i:s')
	    ];

	    return $this->db->insert('password_resets', $data);
	}

	public function get_user_by_token($token)
	{
	    // Look up the token in the password_resets table
	    $this->db->where('token', $token);
	    $query = $this->db->get('password_resets');
	    $reset = $query->row_array();

	    if ($reset) {
	        // Optional: Check token expiry (e.g., 1 hour)
	        $expiry = strtotime($reset['created_at']) + 3600; // 1 hour
	        if (time() > $expiry) {
	            // Token expired
	            return false;
	        }

	        // Fetch the user by email
	        $this->db->where('email', $reset['email']);
	        $user = $this->db->get('users')->row_array();

	        if ($user) {
	            return $user;
	        }
	    }

	    // Token not found or user not found
	    return false;
	}

public function get_single_row($table, $column, $value)
{
    return $this->db->where($column, $value)->get($table)->row();
}

public function fetch_ordered($ordered,$tab)
{
    return $this->db
        ->order_by($ordered, 'ASC')
        ->get($tab)
        ->result();
}

	// fetch the data
	public function fetch_all($tab)
	{
		$query = $this->db
					->select()
					->order_by('id','DESC')
					->get($tab);

		return $query->result();
	}
	
	public function fetch_all_cond($tab,$status)
	{
		$query = $this->db
					->select()
					->where("status",$status)
					->get($tab);

		return $query->result();
	}
	
	public function fetch_all_cond_except($tab,$ids,$status)
	{
		$query = $this->db
					->select()
					->where_not_in('id', $ids)
					->where("status",$status)
					->get($tab);

		return $query->result();
	}
	
	public function fetch_all_latest($tab)
	{
		$query = $this->db
					->select()
					->order_by('id','DESC')
					->get($tab);

		return $query->result();
	}
	public function fetch_all_latest2($tab,$status)
	{
		$query = $this->db
					->select()
					->order_by('id','DESC')
					->where("status",$status)
					->get($tab);

		return $query->result();
	}

	public function fetch_filter($tab,$filter_id,$cat_id,$group)
	{
		$query = $this->db
					->select()
					->distinct()
					->where("filter_id",$filter_id)
					->where("cat_id",$cat_id)
					->group_by($group)
					->get($tab);

		return $query->result();
	}

	public function fetch_distinct($tab,$id,$status)
	{
		$query = $this->db
					->distinct()
					->select($id)
					->where('status',$status)
					->get($tab);

		return $query->result();
	}

	public function fetch_all_distinct($tab)
	{
		$query = $this->db
					->distinct()
					->get($tab);

		return $query->result();
	}

	public function search_wiki($table, $conditions) {
	    $this->db->from($table);
	    foreach ($conditions as $column => $value) {
	        $this->db->like($column, $value);
	    }
	    $query = $this->db->get();
	    return $query->result_array();
	}

	public function wiki(){
		 $this->db->select('p.id as product_id, p.pro_name, p.pro_cat as category_id, pc.name as category_name, pc.short_description');
    $this->db->from('wiki_content wc');
    $this->db->join('products p', 'wc.pid = p.id');
    $this->db->join('product_categories pc', 'p.pro_cat = pc.id');
    $this->db->order_by('pc.id', 'ASC'); // optional, for neat display
    $query = $this->db->get();
    return $query->result(); // return flat list
	}

	public function save_trusted_device($email, $token)
	{
	    $hashed_token = hash('sha256', $token);

	    $this->db->insert('trusted_devices', [
	        'email' => $email,
	        'device_token' => $hashed_token,
	        'expires_at' => date('Y-m-d H:i:s', strtotime('+7 days'))
	    ]);
	}

	public function is_trusted_device($email, $token)
	{
	    if (!$token) return false;

	    $hashed_token = hash('sha256', $token);
	    $this->db->where('email', $email);
	    $this->db->where('device_token', $hashed_token);
	    $this->db->where('expires_at >=', date('Y-m-d H:i:s'));
	    $query = $this->db->get('trusted_devices');

	    return $query->num_rows() > 0;
	}

	
	//update function
	public function update_condition($tab,$update,$where,$value)
	{
		return	$this->db
							->where($where,$value)
							->update($tab,$update);
	}
	
	// delete function
	public function delete($val , $id, $tab)
	{
		return $this->db->where($val, $id)
						->delete($tab);
	}
	
	public function delete_multiple($id,$tblName){
        if(is_array($id)){
            $this->db->where_in('id', $id);
        }else{
            $this->db->where('id', $id);
        }
        $delete = $this->db->delete($tblName);
        return $delete?true:false;
    }
	
	// fetch one row 
	public function fetch_details($tab,$condition,$value)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->get();

		return $query->row();
	}
	
	// fetch all row with condition
	public function fetch_detail($tab,$condition,$value)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->get();

		return $query->result();
	}
	
	public function limit_offset($tab,$condition,$value,$record,$offset)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->limit($record,$offset)
							->get();

		return $query->result();
	}
	
	public function fetch_array($tab,$where,$value)
	{
		$query	=	$this->db
							->select("id")
							->where($where,$value)
							->get($tab);
		return $query->result();

	}
	
	// fetch multiple condition value
	public function fetch_multiple_detail($tab,$condition,$value,$condition2,$value2)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->order_by('id','ASC')
							->get();

		return $query->result();
	}
	
	public function fetch_multiple_detail2($tab,$condition,$value,$condition2,$value2,$condition3,$value3)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->where($condition3,$value3)
							->order_by('sort_order','ASC')
							->get();

		return $query->result();
	}

	public function fetch_multiple_pro($tab,$condition,$value,$condition2,$value2,$condition3,$value3)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->where($condition3,$value3)
							->order_by('id','ASC')
							->get();

		return $query->result();
	}
	
	public function fetch_multiple_groupby($tab,$condition,$value,$condition2,$value2,$group)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->group_by($group)
							->order_by('id','ASC')
							->get();

		return $query->result();
	}

	public function fetch_multiple_groupby2($tab,$condition,$value,$condition2,$value2,$condition3,$value3,$group,$order,$by)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->where($condition3,$value3)
							->group_by($group)
							->order_by($order,$by)
							->get();

		return $query->result();
	}

	public function fetch_filter_specification($tab,$condition2,$value2,$condition3,$value3,$group,$order,$by){
		$query = $this->db
        ->select()
        ->from($tab)
        ->where($condition2,$value2)
        ->where($condition3,$value3)
        ->where_not_in('filter_id', [0, 12])
        ->group_by($group)
        ->order_by($order,$by)
        ->get();

        return $query->result();
	}

	public function get_global_categories()
	{
	    $query = $this->db->select('pro_cat')
	                      ->from('products')
	                      ->where('globally', 1)
	                      ->group_by('pro_cat')   // ensures unique category IDs
	                      ->get();

	    return $query->result();
	}

	public function is_global_category($cat_id)
	{
	    $query = $this->db->select('id')
	                      ->from('products')
	                      ->where('pro_cat', $cat_id)
	                      ->where('globally', 1)
	                      ->limit(1)   // no need to fetch all, just check existence
	                      ->get();

	    return $query->num_rows() > 0 ? true : false;
	}
	
	public function fetch_one($tab,$condition,$value,$condition2,$value2)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->get();

		return $query->row();
	}
	
	// fetch last inserted value
	public function last_id($tab,$value)
	{
		$query	=	$this->db
							->order_by('id','DESC')
							->limit('1')
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->$value;
		}
		else
		{
			return FALSE;
		}
	}
	
	// fetch asc order value
	public function first_value($cond,$val,$tab,$value)
	{
		$query	=	$this->db
							->order_by('id','ASC')
							->where($cond,$val)
							->limit('1')
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->$value;
		}
		else
		{
			return FALSE;
		}
	}
	
	public function insert_separate($tab, array $data)
	{
	    return $this->db->insert($tab, $data);  // uses CI Query Builder → safe
	}

	public function insert_separate2($tab, $id, $name, $img)
	{
	    return $this->db->insert($tab, [
	        'some_id'   => $id,
	        'name'      => $name,
	        'image'     => $img,
	    ]);
	}
	
	public function latest_product($ascdesc,$cond,$val,$cond2,$val2,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->where($cond2,$val2)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function latest_product_mul($ascdesc,$cond,$val,$cond2,$val2,$cond3,$val3,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->where($cond2,$val2)
						->where($cond3,$val3)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function offset_condition($ascdesc,$cond,$val,$limit,$offset,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->limit($limit,$offset)
						->get($tab);
		return $query->result();
	}
	
	public function latest($cond,$val,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id','DESC')
						->where($cond,$val)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function latest_cond($ascdesc,$cond,$val,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function count_list($tab,$where,$value)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->where($where,$value)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}

	public function get_unique_count($val,$table)
	{
	    $this->db->distinct();
	    $this->db->select($val);
	    $query = $this->db->get($table);
	    return $query->num_rows(); // returns count of unique emails
	}
	
	public function count_cond($tab,$where,$value,$where2,$value2)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->where($where,$value)
							->where($where2,$value2)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}

	public function content_cache_version()
	{
		$tables = [
			'product_categories',
			'products',
			'product_specification',
			'product_feature',
			'filter_table'
		];
		$parts = [];

		foreach ($tables as $table) {
			if (!$this->db->table_exists($table)) {
				continue;
			}

			$select = ['COUNT(*) AS total'];

			if ($this->db->field_exists('id', $table)) {
				$select[] = 'MAX(id) AS max_id';
			}

			if ($this->db->field_exists('status', $table)) {
				$select[] = "SUM(CASE WHEN status = '1' THEN 1 ELSE 0 END) AS active_total";
			}

			if ($this->db->field_exists('row_created', $table)) {
				$select[] = 'MAX(row_created) AS max_row_created';
			}

			$row = $this->db
				->select(implode(', ', $select), false)
				->get($table)
				->row_array();

			$parts[$table] = $row;
		}

		return md5(json_encode($parts));
	}
	
	public function count_cond_groupby($tab,$where,$value,$where2,$value2,$group)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->where($where,$value)
							->where($where2,$value2)
							->group_by($group)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}
	
	public function counts($tab)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}
	
	public function search($tab, $columns, $keyword)
	{
	    // keyword ko words me tod do
	    $words = explode(' ', trim($keyword));

	    $this->db->select('*');
	    $this->db->from($tab);

	    // group start
	    $this->db->group_start();

	    foreach ($words as $word) {
	        $this->db->group_start();
	        foreach ($columns as $column) {
	            $this->db->or_like($column, $word);
	        }
	        $this->db->group_end();
	    }

	    // group end
	    $this->db->group_end();

	    $this->db->order_by('id', 'DESC');

	    $query = $this->db->get();
	    return $query->result();
	}

	public function search_multi($table, $columns, $keyword)
	{
	    $words = preg_split('/\s+/', trim($keyword));

	    $this->db->select('*');
	    $this->db->from($table);

	    $this->db->group_start();

	    foreach ($words as $word) {
	        $this->db->group_start();
	        foreach ($columns as $col) {
	            $this->db->or_like($col, $word);
	        }
	        $this->db->group_end();
	    }

	    $this->db->group_end();

	    $this->db->order_by('id', 'DESC');
	    return $this->db->get()->result();
	}

	public function search_priority($table, $columns, $keyword)
{
    $keyword = trim($keyword);

    $this->db->select("*, 
        CASE 
            WHEN {$columns[0]} = ".$this->db->escape($keyword)." THEN 1
            WHEN {$columns[0]} LIKE ".$this->db->escape($keyword.'%')." THEN 2
            ELSE 3
        END AS priority
    ", false);

    $this->db->from($table);

    $this->db->group_start();
    foreach ($columns as $col) {
        $this->db->or_like($col, $keyword);
    }
    $this->db->group_end();

    $this->db->order_by('priority', 'ASC');

    // 🔴 id column optional
    if ($this->db->field_exists('id', $table)) {
        $this->db->order_by('id', 'DESC');
    }

    return $this->db->get()->result();
}



	
	public function logout(){
		$this->session->sess_destroy();
		header("Location:index.php");
	}
	
	// filter option
	//function make_query($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
	// filter option
	// Inside your model

private function make_query($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
{
    // Force category ID to integer
    $defaultt = (int)$defaultt;

    $sql   = "SELECT * FROM product_specification WHERE cat_id = ? AND status = '1' GROUP BY product_id";
    $binds = [$defaultt];

    $havingParts = [];

    // Helper to safely add multiple SUM conditions
    // $field: 'name' or 'value'
    // $values: array of filter values
    $addSumConditions = function($field, $values) use (&$havingParts, &$binds) {
        if (!empty($values) && is_array($values)) {
            foreach ($values as $val) {
                $havingParts[] = "SUM({$field} = ?) > 0";
                $binds[] = $val;
            }
        }
    };

    // Match your original logic:
    // interface, connectivity, antenna -> name
    // power, bluetooth, connector, sim, ingress, battery, memory -> value

     // name-based
	    $addSumConditions('name', $interface);
	    $addSumConditions('name', $connectivity);
	    $addSumConditions('name', $antenna);

	    // value-based
	    $addSumConditions('value', $power);
	    $addSumConditions('value', $bluetooth);
	    $addSumConditions('value', $connector);
	    $addSumConditions('value', $sim);
	    $addSumConditions('value', $ingress);
	    $addSumConditions('value', $battery);
	    $addSumConditions('value', $memory);

    if (!empty($havingParts)) {
        $sql .= " HAVING " . implode(" AND ", $havingParts);
    }

    return [$sql, $binds];
}

function fetch_data($limit, $start, $connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
{
	list($sql, $binds) = $this->make_query(
        $connectivity,
        $interface,
        $power,
        $bluetooth,
        $connector,
        $sim,
        $ingress,
        $battery,
        $antenna,
        $memory,
        $defaultt
    );
    
    // $query = $this->make_query($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt);

    // Make sure pagination values are integers
    $start = (int)$start;
    $limit = (int)$limit;

    // Get country from IP
    $ip      = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $country = 'IN'; // default

    if (!empty($ip)) {
        $ipInfo = @file_get_contents("https://ipinfo.io/{$ip}?token=07a5649436c2a1");
        if ($ipInfo !== false) {
            $ipData = json_decode($ipInfo, true);
            if (is_array($ipData) && !empty($ipData['country'])) {
                $country = $ipData['country'];
            }
        }
    }

    if ($country != 'IN') {
        $sql .= " ORDER BY FIELD(globally,'1') DESC,
                          FIELD(ordering,'4G Band') DESC,
                          product_id
                  LIMIT ?, ?";
    } else {
        $sql .= " ORDER BY FIELD(globally,'0') DESC,
                          FIELD(ordering,'4G Band') DESC,
                          product_id
                  LIMIT ?, ?";
    }

     // Add start & limit as bound parameters
    $binds[] = $start;
    $binds[] = $limit;

    // FINAL QUERY EXECUTION (no array-to-string, no injection)
    $data = $this->db->query($sql, $binds);

    $output = '';
    if ($data->num_rows() > 0)
    {
        // Check if category is global (India + International)
        $fd = $this->is_global_category($defaultt);

        // ---- NEW: Calculate India & International counts ----
        $indiaCount = 0;
        $internationalCount = 0;

        if (!empty($fd)) {
            // Loop once for counts
            foreach ($data->result_array() as $row) {
                $pro_id = $row['product_id'];

                // International (globally = 1)
                $resInt = $this->fetch_multiple_pro("products", "id", $pro_id, "globally", "1", "status", "1");
                if (!empty($resInt)) {
                    $internationalCount++;
                }

                // India (globally = 0)
                $resInd = $this->fetch_multiple_pro("products", "id", $pro_id, "globally", "0", "status", "1");
                if (!empty($resInd)) {
                    $indiaCount++;
                }
            }
        } else {
            // Non-global: single combined tab
            $indiaCount = $data->num_rows();
            $internationalCount = $data->num_rows(); // not really used, but safe
        }

        // Decide which count is visible by default
        if (!empty($fd)) {
            if ($country == 'IN') {
                $defaultIndiaDisplay = '';
                $defaultIntDisplay   = 'display:none;';
            } else {
                $defaultIndiaDisplay = 'display:none;';
                $defaultIntDisplay   = '';
            }
        } else {
            // Single tab: show only "India & International" count (reuse India span)
            $defaultIndiaDisplay = '';
            $defaultIntDisplay   = 'display:none;';
        }

        $pn = $this->get_username($defaultt, "product_categories", "name");
        $sd = $this->get_username($defaultt, "product_categories", "short_description");

        // ---- MODIFIED HEADING WITH TWO COUNTERS ----
        $output .= '
        <div class="heading-title">
            <h2 style="text-align: left;">'.$pn.'
                <small id="product-count-india" style="font-size: 15px; '.$defaultIndiaDisplay.'">
                    ('.$indiaCount.' Products)
                </small>
                <small id="product-count-international" style="font-size: 15px; '.$defaultIntDisplay.'">
                    ('.$internationalCount.' Products)
                </small>
            </h2>
            <p>'.$sd.'</p>
        </div>';

        // ------------ cards / tabs logic starts here ------------

        // fd if loop start
        if (!empty($fd)){
            $output .= '<div class="custom-tabs mb-3">
                            <div class="d-flex">';
            if($country != 'IN'){
                $output .= '<button class="tab-button active" onclick="showTab(\'international\', this)">INTERNATIONAL</button>
                            <button class="tab-button" onclick="showTab(\'india\', this)"> INDIA </button>';
            }
            else{
                $output .= '<button class="tab-button active" onclick="showTab(\'india\', this)">INDIA</button>
                            <button class="tab-button" onclick="showTab(\'international\', this)"> INTERNATIONAL </button>';
            }
            
            $output .= '</div>
                        </div>
                    
                        <div class="tab-content-container">';
            if($country != 'IN'){
                $output .= '<div id="international" class="tab-content-panel active">';
            }
            else{
                $output .= '<div id="international" class="tab-content-panel">';
            }
                    
            $output .= '<div class="row gx-5" style="--bs-gutter-y: 1rem;">';
                foreach($data->result_array() as $row){
                    $pro_id = $row['product_id'];
                    $res = $this->fetch_multiple_pro("products","id",$pro_id,"globally","1","status","1");

                    if(isset($res)){
                        foreach($res as $rows){
                            $prodname = strtolower(str_replace(" ","--",$rows->pro_name));
                            if($defaultt=='9' || $defaultt=='18'){
                                $output .= '<div class="col-md-4 d-flex">';
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                    <div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
                                    <div class="col-md-7">
                                        <div class="product-details">
                                            <h4>'.$rows->pro_name.'</h4>
                                            <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                            <span>'.$rows->type.'</span>
                                            <ul>';
                                            $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                            if(isset($feat)){
                                                foreach($feat as $fea){
                                                    $an.="<li>$fea->feature_name</li>";
                                                }
                                            }
                                            $an .='</ul>
                                            <div class="product-bottom-details">
                                            <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                            $output .= anchor("product/{$prodname}",$an);
                            $output .= '</div>';
                            }
                            else{
                                $output.= '<div class="col-md-6 d-flex">';
                    
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                            <div class="col-md-5">
                                                <img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
                                            </div>
                                            <div class="col-md-7">
                                                <div class="product-details">
                                                    <h4>'.$rows->pro_name.'</h4>
                                                    <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                                    <span>'.$rows->type.'</span>
                                                    <ul>';
                                                $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                                if(isset($feat)){
                                                    foreach($feat as $fea){
                                                        $an.="<li>$fea->feature_name</li>";
                                                    }
                                                }
                                                    $an .='</ul><div class="product-bottom-details">
                                                        <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                                $output .= anchor("product/{$prodname}",$an);
                                $output .= '</div>';
                            }
                        }
                    }
                }
            $output.='</div></div>';
            
            if($country == 'IN'){
                $output .= '<div id="india" class="tab-content-panel active">';
            }
            else{
                $output .= '<div id="india" class="tab-content-panel">';
            }      
            $output .= '<div class="row gx-5"  style="--bs-gutter-y: 1rem;">';
                foreach($data->result_array() as $row){
                    $pro_id = $row['product_id'];
                    $res = $this->fetch_multiple_pro("products","id",$pro_id,"globally","0","status","1");

                    if(isset($res)){
                        foreach($res as $rows){
                            $prodname = strtolower(str_replace(" ","--",$rows->pro_name));
                            if($defaultt=='9' || $defaultt=='18'){
                                $output .= '<div class="col-md-4 d-flex">';
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                    <div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
                                    <div class="col-md-7">
                                        <div class="product-details">
                                            <h4>'.$rows->pro_name.'</h4>
                                            <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                            <span>'.$rows->type.'</span>
                                            <ul>';
                                            $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                            if(isset($feat)){
                                                foreach($feat as $fea){
                                                    $an.="<li>$fea->feature_name</li>";
                                                }
                                            }
                                            $an .='</ul>
                                            <div class="product-bottom-details">
                                            <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                            $output .= anchor("product/{$prodname}",$an);
                            $output .= '</div>';
                            }
                            else{
                                $output .= '<div class="col-md-6 d-flex">';
                    
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                            <div class="col-md-5">
                                                <img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
                                            </div>
                                            <div class="col-md-7">
                                                <div class="product-details">
                                                    <h4>'.$rows->pro_name.'</h4>
                                                    <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                                    <span>'.$rows->type.'</span>
                                                    <ul>';
                                                $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                                if(isset($feat)){
                                                    foreach($feat as $fea){
                                                        $an.="<li>$fea->feature_name</li>";
                                                    }
                                                }
                                                    $an .='</ul><div class="product-bottom-details">
                                                        <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                                $output .= anchor("product/{$prodname}",$an);
                                $output .= '</div>';
                            }
                        }
                    }
                }
            $output.='</div></div>';

            $output.='</div>';
        }
        // fd else loop start (single combined tab)
        else{
            $output .= '<div class="custom-tabs mb-3">
                            <div class="d-flex">';
            $output .= '<button class="tab-button active" onclick="showTab(\'india\', this)">INDIA & INTERNATIONAL</button>';
            $output .= '</div>
                        </div>
                    
                        <div class="tab-content-container">
                        <div id="india" class="tab-content-panel active">';
            $output .= '<div class="row gx-5 gy-5">';
                foreach($data->result_array() as $row){
                    $pro_id = $row['product_id'];
                    $res = $this->fetch_multiple_pro("products","id",$pro_id,"globally","0","status","1");

                    if(isset($res)){
                        foreach($res as $rows){
                            $prodname = strtolower(str_replace(" ","--",$rows->pro_name));
                            if($defaultt=='9' || $defaultt=='18'){
                                $output .= '<div class="col-md-4 d-flex">';
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                    <div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
                                    <div class="col-md-7">
                                        <div class="product-details">
                                            <h4>'.$rows->pro_name.'</h4>
                                            <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                            <span>'.$rows->type.'</span>
                                            <ul>';
                                            $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                            if(isset($feat)){
                                                foreach($feat as $fea){
                                                    $an.="<li>$fea->feature_name</li>";
                                                }
                                            }
                                            $an .='</ul>
                                            <div class="product-bottom-details">
                                            <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                            $output .= anchor("product/{$prodname}",$an);
                            $output .= '</div>';
                            }
                            else{
                                $output .= '<div class="col-md-6 d-flex">';
                    
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                            <div class="col-md-5">
                                                <img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
                                            </div>
                                            <div class="col-md-7">
                                                <div class="product-details">
                                                    <h4>'.$rows->pro_name.'</h4>
                                                    <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                                    <span>'.$rows->type.'</span>
                                                    <ul>';
                                                $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                                if(isset($feat)){
                                                    foreach($feat as $fea){
                                                        $an.="<li>$fea->feature_name</li>";
                                                    }
                                                }
                                                    $an .='</ul><div class="product-bottom-details">
                                                        <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                                $output .= anchor("product/{$prodname}",$an);
                                $output .= '</div>';
                            }
                        }
                    }
                }
            $output.='</div></div>
                          
                          <div id="international" class="tab-content-panel">
                          <div class="row gx-5 gy-5">';
                foreach($data->result_array() as $row){
                    $pro_id = $row['product_id'];
                    $res = $this->fetch_multiple_pro("products","id",$pro_id,"globally","0","status","1");

                    if(isset($res)){
                        foreach($res as $rows){
                            $prodname = strtolower(str_replace(" ","--",$rows->pro_name));
                            if($defaultt=='9' || $defaultt=='18'){
                                $output .= '<div class="col-md-4 d-flex">';
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                    <div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
                                    <div class="col-md-7">
                                        <div class="product-details">
                                            <h4>'.$rows->pro_name.'</h4>
                                            <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                            <span>'.$rows->type.'</span>
                                            <ul>';
                                            $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                            if(isset($feat)){
                                                foreach($feat as $fea){
                                                    $an.="<li>$fea->feature_name</li>";
                                                }
                                            }
                                            $an .='</ul>
                                            <div class="product-bottom-details">
                                            <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                            $output .= anchor("product/{$prodname}",$an);
                            $output .= '</div>';
                            }
                            else{
                                $output .= '<div class="col-md-6 d-flex">';
                    
                                $an = '<div class="row align-items-center justify-content-center pro-bx h-100">
                                            <div class="col-md-5">
                                                <img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
                                            </div>
                                            <div class="col-md-7">
                                                <div class="product-details">
                                                    <h4>'.$rows->pro_name.'</h4>
                                                    <!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
                                                    <span>'.$rows->type.'</span>
                                                    <ul>';
                                                $feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
                                                if(isset($feat)){
                                                    foreach($feat as $fea){
                                                        $an.="<li>$fea->feature_name</li>";
                                                    }
                                                }
                                                    $an .='</ul><div class="product-bottom-details">
                                                        <div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                                $output .= anchor("product/{$prodname}",$an);
                                $output .= '</div>';
                            }
                        }
                    }
                }
            $output.='</div></div>';

            $output.='</div>';
        }
        // fd else loop ends
    }
    else
    {
        $output = '<h3>No Product Found!!!</h3>';
    }
    return $output;
}



public function count_all($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
{
    list($sql, $binds) = $this->make_query(
        $connectivity,
        $interface,
        $power,
        $bluetooth,
        $connector,
        $sim,
        $ingress,
        $battery,
        $antenna,
        $memory,
        $defaultt
    );

    $data = $this->db->query($sql, $binds);
    return $data->num_rows();
}

	
}
?>
