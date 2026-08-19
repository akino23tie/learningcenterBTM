<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Hcd_model');
        $this->load->model('Direksi_model');
        $this->load->library('form_validation');
        $this->load->library('email');

    }

    public function login()
    {
        // Ambil data dari form
        $data = array();
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        // Validasi email dan password
        $user = $this->User_model->get_user_by_email($email);

        if ($user && password_verify($password, $user->password)) {
            // Jika email dan password cocok, set session atau tindakan lainnya
            $this->session->set_userdata('user_id', $user->id_pegawai);
            $this->session->set_userdata('nama_user', $user->nama);
            if ($user->role == 'Karyawan') {
                // $this->load->view("layout/karyawan_header");
                // $this->load->view('karyawan/dashboard_karyawan');
                redirect('/Karyawan/dashboard_k');
            }
            if ($user->role == 'HCD') {
                $idPegawai = $this->session->userdata('user_id');
                $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
                $data['pegawai'] = $query->row_array();
                $data['kelas_materi'] = $this->Hcd_model->get_all_kelas();
                // $this->load->view("layout/header", $data);
                // $this->load->view('hcd/kelas_materi', $data);
                redirect('/Hcd/kelas_materi');
            }
            if ($user->role == 'Teacher') {
                $idPegawai = $this->session->userdata('user_id');
                $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
                $data['pegawai'] = $query->row_array();
                $this->load->view("layout/teacher_header", $data);
                $this->load->view('teacher/dashboard_teacher');
            }
            if ($user->role == 'Direksi') {
                $idPegawai = $this->session->userdata('user_id');
                $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
                $data['pegawai'] = $query->row_array();
                $data['berita'] = $this->Direksi_model->get_all_berita();
                // $this->load->view("layout/direksi_header", $data);
                // $this->load->view('direksi/dashboard_direksi', $data);
                redirect('/Direksi/dashboard_direksi');
            }

        } else {
            $data['error'] = 'Email atau password salah';
            $this->load->view('auth/vw_login', $data);
        }

        $this->load->view("layout/auth_header");
        // $this->load->view('auth/vw_login');	
    }
    public function loginTeacherPost()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $user = $this->User_model->get_user_by_emailTeacher($email);
        if ($user) {
            $this->session->set_userdata('user_id', $user->id_teacher);
            $this->session->set_userdata('nama_user', $user->namaLengkap);
            $this->session->set_userdata('kategoriKelas', $user->kategoriKelas);

            // $this->load->view("layout/teacher_header");
            // $this->load->view('teacher/dashboard_teacher');
            redirect('/Teacher/dashboard_t');


        } else {
            // $data['error'] = 'Email atau password salah';
            // $this->load->view('auth/vw_login', $data);
            echo "error";
        }
    }
    public function loginTeacher()
    {

        $this->load->view("layout/auth_header");
        $this->load->view('auth/vw_loginTeacher');
    }


    public function regis()
    {
        $id = $this->input->post('id_pegawai');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('unit', 'Unit', 'required');
        $this->form_validation->set_rules('tipe', 'Tipe', 'required');
        $this->form_validation->set_rules('no_telp', 'No Telp', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('password2', 'Ulangi Password', 'required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view("layout/auth_header");
            $this->load->view('auth/vw_regis');
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'unit' => $this->input->post('unit'),
                'tipe' => $this->input->post('tipe'),
                'no_telp' => $this->input->post('no_telp'),
                'role' => 'karyawan',
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
            );

            $this->User_model->register($data);
            // $this->session->set_flashdata('user_registered', 'You are now registered and can log in');
            // redirect('auth');
            return redirect()->to('/auth/success');
        }
    }

    public function success()
    {
        return 'Registrasi berhasil!';
    }

    public function logout()
    {
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata('messeage', '<div class="alert alert-success" role="alert">Berhasil Logout!</div>');
        redirect('Auth/login');
    }

    public function lupapass()
    {
        $this->load->view("layout/auth_header");
        $this->load->view('auth/vw_lupapass');
    }

    public function lupa_password()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('ulangiPassword', 'Ulangi Password', 'required|matches[password]');

        if ($this->form_validation->run() == false) {
            $this->load->view('auth/vw_lupapass');
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->User_model->getUserByEmail($email);

            if ($user) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $this->User_model->updatePassword($email, $hashed_password);
                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Password berhasil diubah! Silakan login.</div>');
                redirect('Auth/login');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email tidak ditemukan!</div>');
                redirect('Auth/lupa_password');
            }
        }
    }
}
