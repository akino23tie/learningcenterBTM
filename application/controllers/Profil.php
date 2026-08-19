<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model', 'userrole');
        $this->load->model('User_model');
    }

    public function profil_karyawan()
    {
        $idPegawai = $this->session->userdata('user_id');
		$notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view("layout/karyawan_header",$data);
        $this->load->view("profil/vw_profil",$data);
    }

    public function profil_hcd()
    {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view("layout/header",$data);
        $this->load->view("profil/vw_profil",$data);
    }

    public function profil_direksi()
    {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view("layout/direksi_header",$data);
        $this->load->view("profil/vw_profil",$data);
    }

    public function profil_teacher()
    {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM teacher WHERE id_teacher  = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view("layout/teacher_header",$data);
        $this->load->view("profil/vw_profilTeacher",$data);
    }

    
    public function update_profil() {
        $this->load->model('User_model'); // Load model di sini
    
        $user_id = $this->session->userdata('user_id');
        
        // Konfigurasi upload
        $config['upload_path'] = './assets/images/profil/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['file_name'] = 'foto_' . $user_id; // Nama file tanpa ekstensi
        
        $this->load->library('upload', $config);
    
        if ($this->upload->do_upload('foto')) {
            // Jika upload berhasil, ambil data upload
            $upload_data = $this->upload->data();
            $file_name = $upload_data['file_name']; // Nama file lengkap dengan ekstensi
            $data['foto'] = $file_name;
        } else {
            // Jika upload gagal, gunakan foto yang ada sebelumnya
            $data['foto'] = $this->input->post('existing_foto');
        }
    
        // Ambil input untuk nama dan email
        $data['email'] = $this->input->post('email');
        $data['nama'] = $this->input->post('nama');
    
        // Update user
        $this->User_model->update_user($user_id, $data);
    
        // Redirect ke halaman profil setelah update
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit(); // Pastikan script berhenti setelah redirect
    }
    public function update_profil_teacher() {
        $this->load->model('Teacher_model'); // Load model di sini
    
        $user_id = $this->session->userdata('user_id');
    
    
        // Ambil input untuk nama dan email
        $data['emailPegawai'] = $this->input->post('email');
        $data['namaLengkap'] = $this->input->post('nama');
    
        // Update user
        $this->Teacher_model->update_teacher($user_id, $data);
    
        // Redirect ke halaman profil setelah update
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit(); // Pastikan script berhenti setelah redirect
    }
    

}
