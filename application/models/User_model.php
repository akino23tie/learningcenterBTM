<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function register($data) {
        return $this->db->insert('pegawai', $data);
    }

    // public function check_email($email) {
    //     $query = $this->db->get_where('pegawai', array('email' => $email));
    //     return $query->row_array();
    // }

    public function get_user_by_email($email) {
        $query = $this->db->get_where('pegawai', array('email' => $email));
        return $query->row();
    }
    public function get_user_by_emailTeacher($email) {
        $query = $this->db->get_where('teacher', array('emailPegawai' => $email));
        return $query->row();
    }

    public function getBy()
    {
        //$this->db->from($this->table);
        $this->db->where('pegawai', $this->session->userdata('email'));
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_user_by_id($id_pegawai) {
        $query = $this->db->get_where('pegawai', array('id_pegawai' => $id_pegawai));
        return $query->row_array();
    }

    // Mengupdate data profil pengguna
    public function update_user($id_pegawai, $data) {
        // Validasi jika $id_pegawai dan $data tidak kosong
        if (empty($id_pegawai) || !is_array($data) || empty($data)) {
            return false; // Jika data tidak valid, kembalikan false
        }

        // Update data pengguna berdasarkan id_pegawai
        $this->db->where('id_pegawai', $id_pegawai);
        $result = $this->db->update('pegawai', $data);

        // Kembalikan hasil update
        return $result;
    }

    public function email_exists($email)
    {
        return $this->db->where('email', $email)->count_all_results('pegawai') > 0;
    }

    // Metode untuk memperbarui kata sandi
    public function updatePassword($email, $password)
    {
        $this->db->set('password', $password);
        $this->db->where('email', $email);
        $this->db->update('pegawai');
    }

    // Metode untuk mendapatkan email berdasarkan token
    public function getUserByEmail($email)
    {
        return $this->db->get_where('pegawai', ['email' => $email])->row_array();
    }


}
?>
