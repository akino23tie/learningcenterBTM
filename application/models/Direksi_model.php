<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Direksi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_berita()
    {
        $query = $this->db->get('berita');
        return $query->result();
    }
}
?>
