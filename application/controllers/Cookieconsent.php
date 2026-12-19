<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Cookieconsent extends CI_Controller 
{
    public function __construct() 
    { 
        parent::__construct(); 
        $this->load->database(); 
        $this->load->library('user_agent'); // ✅ For browser & platform detection
    }

    public function save() 
    { 
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization"); 

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['consentId'])) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode(['error' => 'Invalid input']));
        }

        $ip = $this->input->ip_address(); 
        $country = null;

        // 🌍 Get country from IP
        $api_url = "https://ipapi.co/{$ip}/json/";
        $response = @file_get_contents($api_url);
        if ($response) { 
            $geo = json_decode($response, true);
            if (!empty($geo['country_name'])) { 
                $country = $geo['country_name']; 
            }
        }

        // 🧭 Extract permissions and location
        $permissions = $data['permissions'] ?? [];
        $location = $data['location'] ?? [];

        // 🧩 Parse browser & OS
        $browser = $this->agent->browser();
        $browser_version = $this->agent->version();
        $platform = $this->agent->platform();

        $insert = [
            'consent_id'    => $data['consentId'],
            'necessary'     => 1,
            'analytics'     => !empty($data['analytics']) ? 1 : 0,
            'marketing'     => !empty($data['marketing']) ? 1 : 0,
            'functional'    => !empty($data['functional']) ? 1 : 0,
            'version'       => $data['version'] ?? '1.0',
            'url'           => $data['url'] ?? null,
            'referrer'      => $data['referrer'] ?? null,
            'user_ip'       => $ip,
            'user_agent'    => $this->input->user_agent(),
            'country'       => $country,
            'notifications' => $permissions['notifications'] ?? null,
            'geolocation'   => $permissions['geolocation'] ?? null,
            'latitude'      => $location['latitude'] ?? null,
            'longitude'     => $location['longitude'] ?? null,
            'address'       => $location['address'] ?? null,
            'accepted_at'   => date('Y-m-d H:i:s'),
        ];

        // Optional browser analytics (no extra DB columns needed)
        log_message('info', "Cookie Consent saved for {$browser} ({$platform}) - IP: {$ip}");

        $this->db->insert('cookie_consents', $insert);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['ok' => true]));
    }
}
?>