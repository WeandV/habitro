<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Output $output
 * @property Api_model $api_model
 */
class Api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('api_model');

        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    
        if (strtoupper($_SERVER['REQUEST_METHOD']) == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }
    public function data()
    {
        // Get 'table' and 'id' from the URL query string (e.g., ?table=...&id=...)
        $table = $this->input->get('table');
        $id = $this->input->get('id'); // Will be NULL if not provided

        if (!$table) {
            $this->output
                ->set_status_header(400) // Bad Request
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'No "table" parameter provided.']));
            return;
        }

        // Fetch data from the model
        $data = $this->api_model->get_data($table, $id);

        // Handle errors from the model (e.g., invalid table)
        if (isset($data['error'])) {
            $this->output
                ->set_status_header(403) // Forbidden
                ->set_content_type('application/json')
                ->set_output(json_encode($data));
            return;
        }

        // All good! Output the data as JSON
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function insert()
    {
        // 1. Get the table from the URL query string (e.g., ?table=...)
        $table = $this->input->get('table');

        // 2. Get the raw JSON data from the POST body
        // We decode it to an associative array (the 'true')
        $data = json_decode($this->input->raw_input_stream, true);

        // 3. Validation
        if (!$table) {
            $this->output
                ->set_status_header(400) // Bad Request
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'No "table" parameter provided.']));
            return;
        }
        if (empty($data)) {
            $this->output
                ->set_status_header(400) // Bad Request
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'No data sent in request body.']));
            return;
        }

        // 4. Call the model to insert the data
        $result = $this->api_model->insert_data($table, $data);

        // 5. Handle the response from the model
        if (isset($result['error'])) {
            $this->output
                ->set_status_header(403) // Forbidden (or 500)
                ->set_content_type('application/json')
                ->set_output(json_encode($result));
            return;
        }

        // 6. All good! Send a "201 Created" status and the new ID
        $this->output
            ->set_status_header(201) // 201 Created is the standard for new resources
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    public function index()
    {
        // By default, call the data() method
        $this->data();
    }
}
