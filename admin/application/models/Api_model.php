<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_model extends CI_Model
{
    // --- FIX 1: ADD 'leadform' HERE ---
    private $allowedTables = [
        'company',
        'menu',
        'social',
        'about',
        'testimonials',
        'service',
        'banner',
        'package',
        'products',
        'renovation',
        'commercial',
        'recentwork',
        'calltoaction',
        'residentialcard',
        'brands',
        'residentialbrands',
        'blogs',
        'galleries',
        'pricing_1bhk',
        'leadform' // <-- ADD THIS LINE
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_data($table, $id = NULL)
    {
        if (!in_array($table, $this->allowedTables)) {
            return ['error' => 'Invalid table requested.'];
        }
        $this->db->select('*');
        $this->db->from($table);
        if ($id !== NULL) {
            $this->db->where('id', $id);
        }
        $query = $this->db->get();
        if ($id !== NULL) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    // --- FIX 2: ADD THIS ENTIRE FUNCTION ---
    public function insert_data($table, $data)
    {
        // 1. Security: Check if table is on our whitelist
        if (!in_array($table, $this->allowedTables)) {
            return ['error' => 'Invalid table requested.'];
        }

        // 2. Data Filtering: Get the actual columns from the database table
        $valid_fields = $this->db->list_fields($table);

        $insert_data = []; // This will hold our clean, safe data

        // 3. Loop through the data from Angular
        // We only keep fields that are in our $valid_fields array
        foreach ($data as $key => $value) {
            if (in_array($key, $valid_fields)) {
                $insert_data[$key] = $value;
            }
        }

        // 4. Check if we have any valid data to insert
        if (empty($insert_data)) {
            return ['error' => 'No valid data fields provided.'];
        }

        // 5. Execute the insert
        if ($this->db->insert($table, $insert_data)) {
            // Success!
            return [
                'success' => true,
                'id' => $this->db->insert_id()
            ];
        } else {
            // Something went wrong
            return ['error' => 'Database insert failed.'];
        }
    }
}