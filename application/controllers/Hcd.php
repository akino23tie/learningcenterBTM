<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hcd extends CI_Controller {
    public function __construct() {
		parent::__construct();
		$this->load->model('Hcd_model');
        $this->load->model('User_model');
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('form_validation');
	}

    public function kelas_materi()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $queryJumlahKelas = $this->db->query('SELECT COUNT(id_kelas) AS jumlah_kelas FROM  kelas');
        $queryJumlahMateri = $this->db->query('SELECT COUNT(id_materi) AS jumlah_materi FROM  materi');
        $queryJumlahKaryawan = $this->db->query('SELECT COUNT(id_pegawai) AS jumlah_pegawai FROM  pegawai');
        $queryJumlahLulus = $this->db->query('SELECT COUNT(*) AS jumlah_lulus FROM nilai Where status ="Lulus"');

        $data['jumlahKelas'] = $queryJumlahKelas->row_array();
        $data['jumlahMateri'] = $queryJumlahMateri->row_array();
        $data['pegawai'] = $query->row_array();
        $data['jumlahPegawai'] = $queryJumlahKaryawan->row_array();
        $data['jumlahLulus'] = $queryJumlahLulus->row_array();
        $data['kelas_materi'] = $this->Hcd_model->get_all_kelas();
        $this->load->view('layout/header', $data);
		$this->load->view('hcd/kelas_materi', $data);
        // var_dump($data);
	}

    // public function tambah_materi() {
    //     $namaKategori =$_GET['kategori_kelas']; 
    //     $data['materi'] = $this->Hcd_model->get_all_materi_kedisiplinan($namaKategori);
    //     $this->load->view('layout/header');
    //     $this->load->view('hcd/tambah_materi', $data);
    // }

    public function tambah_materi() {
        // Memeriksa apakah indeks 'kategori_kelas' ada di dalam array $_GET
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        
        $data['pegawai'] = $query->row_array();
        if (isset($_GET['kategori_kelas'])) {
            $namaKategori = $_GET['kategori_kelas'];
        } else {
            // Jika 'kategori_kelas' tidak ada, atur default atau tangani error
            $namaKategori = ''; // Atau bisa juga diatur ke nilai default yang sesuai
            // Atau tampilkan pesan error jika diperlukan
            show_error('Kategori kelas tidak ditemukan.');
            return;
        }
    
        // Mengambil data materi berdasarkan kategori kelas
        $data['materi'] = $this->Hcd_model->get_all_materi_kedisiplinan($namaKategori);
    
        // Memuat tampilan
        $this->load->view('layout/header', $data);
        $this->load->view('hcd/tambah_materi', $data);
    }
    

    public function hapus_materi() {
        // Gunakan $this->input->get untuk mengambil data input
        $materi_id = $this->input->get('materi_id');
        $kategori_kelas = $this->input->get('kategori_kelas');
        
        // Panggil fungsi model untuk menghapus materi berdasarkan id
        if ($this->Hcd_model->hapusMateri_byid($materi_id)) {
            // Set pesan sukses
            $this->session->set_flashdata('success', 'Materi berhasil dihapus.');
        } else {
            // Set pesan error
            $this->session->set_flashdata('error', 'Gagal menghapus materi.');
        }
        
        // Redirect ke halaman tambah materi dengan parameter kategori kelas
        redirect('hcd/tambah_materi?kategori_kelas=' . $kategori_kelas);
    }


public function ubah_materi($id = null) {
    $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
    $data['kelas'] = $this->Hcd_model->getKategoriKelas();
    if ($id) {
        $data['materi'] = $this->Hcd_model->getMateriById($id);
    }
    $this->load->view('layout/header', $data);
    $this->load->view('hcd/ubah_materi', $data);
}

public function ubah_materi_hcd2() {
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('kategori_kelas', 'Kategori Kelas', 'required');

    $id = $this->input->post('id');
    if ($this->form_validation->run() == FALSE) {
        $this->ubah_materi($id);
    } else {
        $data = array(
            'judul' => $this->input->post('judul'),
            'kategori_kelas' => $this->input->post('kategori_kelas'),
            'kkm' => $this->input->post('kkm')
        );

        if (!empty($_FILES['file_pdf']['name'])) {
            $config['upload_path'] = './assets/materi/pdf/';
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = $_FILES['file_pdf']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file_pdf')) {
                $data['file_pdf'] = $this->upload->data('file_name');
            }
        }

        if (!empty($_FILES['file_video']['name'])) {
            $config['upload_path'] = './assets/materi/video/';
            $config['allowed_types'] = 'mp4|avi|mov|flv';
            $config['file_name'] = $_FILES['file_video']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file_video')) {
                $data['file_video'] = $this->upload->data('file_name');
            }
        }

        $this->Hcd_model->updateMateri($id, $data);
        redirect('hcd/ubah_materi/'.$id);
    }
}

    
    public function upload_materi_hcd()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $data['kelas'] = $this->Hcd_model->getKategoriKelas();
        $this->load->view('layout/header', $data);
		$this->load->view('hcd/materi_hcd', $data);

	}
    
    public function upload_materi_hcd2(){
        $id_pegawai = $this->session->userdata('user_id');
        $judul = $this->input->post('judul');
        $kategori_kelas = $this->input->post('kategori_Kelas');
        $kkm = $this->input->post('kkm');
    
        // Get file names and generate unique names
        $file_pdf = $_FILES['file_pdf']['name'];
        $file_video = $_FILES['file_video']['name'];
    
        $unique_pdf_name = time() . '_' . uniqid() . '_' . $file_pdf;
        $unique_video_name = time() . '_' . uniqid() . '_' . $file_video;
    
        // Configuration for PDF upload
        $configPdf['upload_path'] = './assets/materi/pdf/';
        $configPdf['allowed_types'] = 'pdf';
        $configPdf['max_size'] = 1000000000; // Set maximum file size (in KB)
        $configPdf['file_name'] = $unique_pdf_name;
    
        // Configuration for Video upload
        $configVideo['upload_path'] = './assets/materi/Video/';
        $configVideo['allowed_types'] = 'mp4';
        $configVideo['max_size'] = 1000000000; // Set maximum file size (in KB)
        $configVideo['file_name'] = $unique_video_name;
    
        $this->load->library('upload');
    
        // Handle PDF upload
        $this->upload->initialize($configPdf);
        if (!$this->upload->do_upload('file_pdf')) {
            // If upload fails, display error
            $error = $this->upload->display_errors();
            echo "PDF upload error: " . $error;
            return;
        } else {
            // If upload succeeds, get the uploaded file data
            $file_pdf_data = $this->upload->data();
        }
    
        // Handle Video upload
        $this->upload->initialize($configVideo);
        if (!$this->upload->do_upload('file_video')) {
            // If upload fails, display error
            $error = $this->upload->display_errors();
            echo "Video upload error: " . $error;
            return;
        } else {
            // If upload succeeds, get the uploaded file data
            $file_video_data = $this->upload->data();
        }
    
        // Save the data if both uploads were successful
        if (isset($file_pdf_data) && isset($file_video_data)) {
            $this->Hcd_model->simpan_materi($id_pegawai, $judul, $kategori_kelas, $file_pdf_data['file_name'], $file_video_data['file_name'], $kkm);
            redirect('/hcd/tambah_materi?kategori_kelas='.$kategori_kelas);
        }
    }

    // public function sukses_materi() {
    //     $this->load->view('layout/header');
    //     $this->load->view('hcd/materi_sukses');
    //     // $this->load->view('layout/footer');
    // }
    public function sukses_materi() {
        // Mengambil kategori kelas dari query string, jika ada
        $kategori_kelas = $this->input->get('kategori_kelas', true);
    
        // Mengirim data ke view
        $data['kategori_kelas'] = $kategori_kelas;
    
        $this->load->view('layout/header');
        $this->load->view('hcd/materi_sukses', $data);
        // $this->load->view('layout/footer');
    }
    

    // public function pencapaian_hcd()
	// {
    //     $this->load->view('layout/header');
	// 	$this->load->view('hcd/pencapaian_hcd');
	// }

    public function kelas_posttest()
	{
        $this->load->view('layout/header');
		$this->load->view('hcd/kelas_posttest');
	}

    public function posttest_hcd()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $id_materi = $_GET['materi_id'];
        $kategori_kelas  = $_GET['kategori_kelas'];
        $data['data_soal'] = $this->Hcd_model->lihat_soal_by_materi_id($id_materi);
        $data['id_materi'] = $id_materi;
        $data['kategori_kelas'] = $kategori_kelas;

        $this->load->view('layout/header',$data);
		$this->load->view('hcd/posttest_hcd',$data);
	}

    public function simpan_soal() {
        // Mengambil ID Pegawai dari sesi
        $idPegawai = $this->session->userdata('user_id');
    
        // Mengambil data input dari form
        $soal = $this->input->post('soal');
        $option_a = $this->input->post('option_a');
        $option_b = $this->input->post('option_b');
        $option_c = $this->input->post('option_c');
        $option_d = $this->input->post('option_d');
        $kuncijawab = $this->input->post('kuncijawab');
        $id_materi = $this->input->post('id_materi');
        $kategori_kelas = $this->input->post('kategori_kelas');
    
        // Pastikan variabel adalah array dan memiliki panjang yang sama
        
        $data = array(
            'id_pegawai' => $idPegawai, // Menyimpan idPegawai bersama data soal
            'materi_id' =>  $id_materi,
                    'tgl_input' => date('Y-m-d H:i:s'),
                    'soal' => $soal,
                    'option_a' => $option_a,
                    'option_b' => $option_b,
                    'option_c' => $option_c,
                    'option_d' => $option_d,
                    'kuncijawab' => $kuncijawab,
                    'kategori_kelas' => $kategori_kelas
            );
                $this->Hcd_model->input_soal($data);
            
            redirect('hcd/posttest_hcd?materi_id=' . $id_materi.'&kategori_kelas='.$kategori_kelas);
       
    }
    
    public function hapus_soal($id) {
        $materi_id =$_GET['materi_id'];
        // Call model function to delete teacher by id
        if ($this->Hcd_model->hapusSoal_byid($id)) {
            // Set success message
            $this->session->set_flashdata('success', 'Materi deleted successfully.');
        } else {
            // Set error message
            $this->session->set_flashdata('error', 'Failed to delete materi.');
        }
    
        // Redirect to the teacher list page
        redirect('hcd/posttest_hcd?materi_id=' . $materi_id.'&kategori_kelas='.$kategori_kelas);
    }

    // public function update_soal() {
    //     $this->load->view('layout/header');
    //     $this->load->view('hcd/posttest_hcd');
    // }

    public function update_soal() {
    
        $id_posttest = $this->input->post('id_posttest');
        $soal = $this->input->post('soal');
        $option_a = $this->input->post('option_a');
        $option_b = $this->input->post('option_b');
        $option_c = $this->input->post('option_c');
        $option_d = $this->input->post('option_d');
        $kuncijawab = $this->input->post('kuncijawab');
    
        // Update data in the model
        $data = array(
            'soal' => $soal,
            'option_a' => $option_a,
            'option_b' => $option_b,
            'option_c' => $option_c,
            'option_d' => $option_d,
            'kuncijawab' => $kuncijawab
        );
    
        $this->Hcd_model->update_soal($id_posttest, $data);
        $materi_id =$this->input->post('materi_id');
        // Redirect back to the list of questions
        redirect('hcd/posttest_hcd?materi_id=' . $materi_id);
    }
    
    public function sukses_soal() {
        $this->load->view('layout/header');
        $this->load->view('hcd/soal_sukses');
        // $this->load->view('layout/footer');
    }

    // public function rekap_hcd()
	// {
    //     $this->load->view('layout/header');
	// 	$this->load->view('hcd/vw_rekap');
	// }

    public function rekap_hcd()
    {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        // Mengambil data nilai dengan join ke tabel materi dan pegawai
        $data['nilai'] = $this->db->select('nilai.*, materi.*, pegawai.nama as nama_pegawai')
            ->from('nilai')
            ->join('materi', 'nilai.id_materi = materi.id_materi')
            ->join('pegawai', 'nilai.id_pegawai = pegawai.id_pegawai')
            
            ->get()
            ->result_array();

        $this->load->view('layout/header',$data);
        $this->load->view('hcd/vw_rekap', $data);
    }

    public function pencapaian_hcd()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();

        $queryKelas = $this->db->query('SELECT * FROM kelas');
        $data['dataKelas'] = $queryKelas->result_array();

        $queryMateri = $this->db->query('SELECT * FROM materi');
        $data['dataMateri'] = $queryMateri->result_array();

        $nilai = $this->db->query('SELECT * FROM nilai');
        $data['dataNilai'] = $nilai->result_array();

        $queryNilaiRataRataKelas = $this->db->query('SELECT m.kategori_kelas, AVG(n.nilai) AS rata_rata_nilai FROM materi m JOIN nilai n ON m.id_materi = n.id_materi GROUP BY m.kategori_kelas' );
		$dataNilaiRataRataKelas = $queryNilaiRataRataKelas->result_array();
		$data['dataNilaiRataRataKelas'] = $dataNilaiRataRataKelas;


        //revisi
        $this->load->view('layout/header', $data);
		$this->load->view('hcd/pencapaian_hcd', $data);
	}

    public function daftar_teacher()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data2['pegawai'] = $query->row_array();
        $data['teachers'] = $this->Hcd_model->get_teacher();
        $this->load->view('layout/header',$data2);
		$this->load->view('hcd/daftar_teacher', $data);
	}

    public function daftar_akun()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data2['pegawai'] = $query->row_array();
        $data['pegawai'] = $this->Hcd_model->get_akun();
        $this->load->view('layout/header',$data2);
		$this->load->view('hcd/daftar_akun', $data);
	}
    
    public function tambah_teacher()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $data['kelas'] = $this->Hcd_model->getKategoriKelas();
        $this->load->view('layout/header', $data);
		$this->load->view('hcd/tambah_teacher', $data);
	}

    public function tambah_akun()
	{
        // $data['pegawai'] = $this->Hcd_model->get_akun($email);
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/header',$data);
		$this->load->view('hcd/tambah_akun',$data);
	}

    public function deleteAkun($id) {

        // Call model function to delete teacher by id
        if ($this->Hcd_model->deleteAkunById($id)) {
            // Set success message
            $this->session->set_flashdata('success', 'Teacher deleted successfully.');
        } else {
            // Set error message
            $this->session->set_flashdata('error', 'Failed to delete teacher.');
        }
    
        // Redirect to the teacher list page
        redirect('hcd/daftar_akun');
    }

    public function editAkun($id_pegawai) {
        // Load the teacher data
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $pegawai = $this->Hcd_model->get_akun();
        $data['pegawai'] = array_filter($pegawai, function($item) use ($id_pegawai) {
            return $item['id_pegawai'] == $id_pegawai;
        });
        $data['pegawai'] = reset($data['pegawai']);

        // Set form validation rules
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('no_telp', 'Nomor Telepon', 'required|regex_match[/^[0-9]{10,13}$/]');
        // $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        // $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('role', 'Kategori Jabatan', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Load the edit view with form validation errors
            $this->load->view('layout/header', $data);
            $this->load->view('hcd/ubah_data_akun', $data);
        } else {
            // Get form input data
            $akun_data = array(
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'no_telp' => $this->input->post('no_telp'),
                // 'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                // 'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'role' => $this->input->post('role')
            );

            // Update teacher data in the database
            $this->Hcd_model->update_akun($id_pegawai, $akun_data);

            // Redirect to a success or teacher list page
            redirect('/hcd/daftar_akun/');
        }
    }

    public function deleteTeacher($id) {

        // Call model function to delete teacher by id
        if ($this->Hcd_model->deleteTeacherById($id)) {
            // Set success message
            $this->session->set_flashdata('success', 'Teacher deleted successfully.');
        } else {
            // Set error message
            $this->session->set_flashdata('error', 'Failed to delete teacher.');
        }
    
        // Redirect to the teacher list page
        redirect('hcd/daftar_teacher');
    }

    public function editTeacher($id_teacher) {
        // Load the teacher data
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $teachers = $this->Hcd_model->get_teacher();
        $data['teacher'] = array_filter($teachers, function($teacher) use ($id_teacher) {
            return $teacher['id_teacher'] == $id_teacher;
        });
        $data['teacher'] = reset($data['teacher']);

        // Set form validation rules
        $this->form_validation->set_rules('namaLengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('emailPegawai', 'Email Pegawai', 'required|valid_email');
        $this->form_validation->set_rules('kategoriKelas', 'Kategori Kelas', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Load the edit view with form validation errors
            $this->load->view('layout/header', $data);
            $this->load->view('hcd/ubah_data_teacher', $data);
        } else {
            // Get form input data
            $teacher_data = array(
                'namaLengkap' => $this->input->post('namaLengkap'),
                'emailPegawai' => $this->input->post('emailPegawai'),
                'kategoriKelas' => $this->input->post('kategoriKelas')
            );

            // Update teacher data in the database
            $this->Hcd_model->update_teacher($id_teacher, $teacher_data);

            // Redirect to a success or teacher list page
            redirect('/hcd/daftar_teacher/');
        }
    }
    
    public function simpanAkun() {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('no_telp', 'Nomor Telepon', 'required|regex_match[/^[0-9]{10,13}$/]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('role', 'Kategori Jabatan', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            // Menampilkan kembali formulir jika validasi gagal
            $this->load->view('hcd/tambah_akun');
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'no_telp' => $this->input->post('no_telp'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'role' => $this->input->post('role')
            );
    
            if ($this->Hcd_model->simpan_akun($data)) {
                $this->session->set_flashdata('success', 'Data berhasil disimpan');
            } else {
                $this->session->set_flashdata('error', 'Data gagal disimpan');
            }
    
            redirect('hcd/tambah_akun');
        }
    }
    
    

    public function simpanAkunTeacher() {
        $this->form_validation->set_rules('namaLengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('emailPegawai', 'Email Pegawai', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('jenisKelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('kategoriKelas', 'Kategori Kelas', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('hcd/tambah_teacher');
        } else {
            $data = array(
                'namaLengkap' => $this->input->post('namaLengkap'),
                'emailPegawai' => $this->input->post('emailPegawai'),
                'password' => $this->input->post('password'),
                'jenisKelamin' => $this->input->post('jenisKelamin'),
                'kategoriKelas' => $this->input->post('kategoriKelas')
            );

            if ($this->Hcd_model->simpan_teacher($data)) {
                $this->session->set_flashdata('success', 'Data berhasil disimpan');
            } else {
                $this->session->set_flashdata('error', 'Data gagal disimpan');
            }

            redirect('hcd/daftar_teacher');
        }
    }

    // public function sukses_tambah_teacher() {
    //     $idPegawai = $this->session->userdata('user_id');
    //     $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
    //     $data['pegawai'] = $query->row_array();
    //     $this->load->view('layout/header', $data);
    //     $this->load->view('hcd/tambah_sukses');
    //     // $this->load->view('layout/footer');
    // }

    public function deleteKelas($id) {

        // Call model function to delete teacher by id
        if ($this->Hcd_model->deleteKelasById($id)) {
            // Set success message
            $this->session->set_flashdata('success', 'Teacher deleted successfully.');
        } else {
            // Set error message
            $this->session->set_flashdata('error', 'Failed to delete teacher.');
        }
    
        // Redirect to the teacher list page
        //redirect('hcd/posttest_hcd?materi_id=' . $materi_id);
        redirect('hcd/kelas_materi');
    }

    public function tambah_kelas() {

        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/header', $data);
        $this->load->view('hcd/tambah_kelas');
        // $this->load->view('layout/footer');
    }

    public function tambah_kelas2()
    {
        // $id_pegawai = $this->session->userdata('user_id');
        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        // $this->form_validation->set_rules('gambar', 'Gambar', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('hcd/tambah_kelas');
        } else {
            $config['upload_path'] = './assets/gambar_kelas/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['gambar']['name'];

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('hcd/tambah_kelas');
            } else {
                $uploadData = $this->upload->data();
                $gambar = $uploadData['file_name'];
    
                $data = array(
                    'id_pegawai' => $this->session->userdata('user_id'),
                    'nama_kelas' => $this->input->post('nama_kelas'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'gambar' => $gambar
                );
    
                if ($this->Hcd_model->insert_kelas($data)) {
                    $this->session->set_flashdata('success', 'Kelas berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan kelas');
                }
    
                redirect('hcd/kelas_materi');
            }

            // $data = array(
            //     'id_pegawai' => $this->session->userdata('user_id'),
            //     'nama_kelas' => $this->input->post('nama_kelas'),
            //     'deskripsi' => $this->input->post('deskripsi'),
            //     'gambar' => $this->input->post('gambar')
            // );

            // if ($this->Hcd_model->insert_kelas($data)) {
            //     $this->session->set_flashdata('success', 'Kelas berhasil ditambahkan');
            // } else {
            //     $this->session->set_flashdata('error', 'Gagal menambahkan kelas');
            // }

            // redirect('hcd/kelas_materi');
        }
    }

    public function tampil_materi_kelas() {
        $gambar = $this->input->post('gambar'); // Assuming 'gambar' is the name of the form field
        // $id_kelas = $this->input->post('id_kelas');
        // // Example data for $kelas_materi, you should replace this with your actual data fetching logic
        // $kelas_materi = $this->Hcd_model->get_kelas_by_id($id_kelas); // Fetch data from the model or other source
        $id_kelas = $this->input->get('id_kelas');
    // $this->session->set_userdata('id_kelas', $id_kelas);
    
    
        $data['kelas_materi'] = $this->Hcd_model->get_kelas_by_id($id_kelas);
    
        $this->load->view('layout/header');
        $this->load->view('hcd/view_materi', $data);
        // $this->load->view('layout/footer');
        // var_dump($data);
    }
    
    public function berita_hcd()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $data['berita'] = $this->Hcd_model->get_all_berita();
        $this->load->view('layout/header',$data);
		$this->load->view('hcd/berita_hcd', $data);
	}

    public function hapus_berita_hcd()
	{
        // Gunakan $this->input->get untuk mengambil data input
        $id_berita = $this->input->get('id_berita');
        
        // Panggil fungsi model untuk menghapus materi berdasarkan id
        if ($this->Hcd_model->hapusBerita_byid($id_berita)) {
            // Set pesan sukses
            $this->session->set_flashdata('success', 'Berita berhasil dihapus.');
        } else {
            // Set pesan error
            $this->session->set_flashdata('error', 'Gagal menghapus materi.');
        }
        
        // Redirect ke halaman tambah materi dengan parameter kategori kelas
        redirect('hcd/berita_hcd');
	}

    public function edit_berita() {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $id_berita = $this->input->get('id_berita');
        // echo  $id_berita;
        $data['berita'] = $this->Hcd_model->get_berita_by_id($id_berita);
        // print_r($data);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
           
            $judul_berita = $this->input->post('judul_berita');
            $deskripsi_berita = $this->input->post('deskripsi_berita');
            $link_berita = $this->input->post('link_berita');

            $config['upload_path'] = './assets/gambar_berita/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar_berita')) {
                $upload_data = $this->upload->data();
                $gambar_berita = $upload_data['file_name'];
            } else {
                $gambar_berita = $data['berita']['gambar_berita'];
            }

            $update_data = array(
                'id_berita' => $id_berita,
                'judul_berita' => $judul_berita,
                'deskripsi_berita' => $deskripsi_berita,
                'link_berita' => $link_berita,
                'gambar_berita' => $gambar_berita
            );

            $this->Hcd_model->update_berita($id_berita, $update_data);

            redirect('/hcd/berita_hcd');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('hcd/ubah_berita', $data);
    }
    public function updete_berita(){
        echo "test masuk";
    }

    public function tambah_berita() {

        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/header', $data);
        $this->load->view('hcd/tambah_berita');
    }

    public function tambah_berita2() {
        $id_pegawai = $this->session->userdata('user_id');
    
        if (empty($id_pegawai)) {
            $this->session->set_flashdata('error', 'User ID tidak ditemukan. Silakan login kembali.');
            redirect('hcd/tambah_berita');
            return;
        }
    
        $this->form_validation->set_rules('judul_berita', 'Judul Berita', 'required');
        $this->form_validation->set_rules('deskripsi_berita', 'Deskripsi Berita', 'required');
        // $this->form_validation->set_rules('gambar', 'Gambar', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('hcd/tambah_berita');
        } else {
            $config['upload_path'] = './assets/gambar_berita/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['gambar_berita']['name'];
    
            $this->load->library('upload', $config);
    
            if (!$this->upload->do_upload('gambar_berita')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                $this->load->view('hcd/tambah_berita');
            } else {
                $uploadData = $this->upload->data();
                $gambar_berita = $uploadData['file_name'];
    
                $data = array(
                    'id_pegawai' => $id_pegawai,
                    'judul_berita' => $this->input->post('judul_berita'),
                    'deskripsi_berita' => $this->input->post('deskripsi_berita'),
                    'link_berita' => $this->input->post('link_berita'),
                    'tgl_input' => date('Y-m-d H:i:s'),
                    'gambar_berita' => $gambar_berita
                );
    
                if ($this->Hcd_model->insert_berita($data)) {
                    $this->session->set_flashdata('success', 'Berita berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan berita');
                }
    
                redirect('hcd/berita_hcd');
            }
        }
    }

    // public function sertifikat_hcd()
	// {
    //     $this->load->view('layout/header');
	// 	$this->load->view('hcd/sertif_hcd');
	// }

    // public function simpan_sertifikat() {
    //     // Mengambil data judul materi dari form
    //     $judul_materi = $this->input->post('judul_materi');
    //     $id_pegawai = $this->session->userdata('user_id');
    //     $file_name = $_FILES['file_sertifikat']['name']; // Mengambil nama file dari input 'file_sertifikat'
        
    //     // Konfigurasi upload file
    //     $config['upload_path'] = './assets/sertifikat/'; // Direktori untuk menyimpan file
    //     $config['allowed_types'] = 'pdf'; // Hanya file dengan ekstensi pdf yang diizinkan
    //     $config['max_size'] = 10000; // Ukuran maksimum file dalam kilobytes (KB)
        
    //     // Load library upload dengan konfigurasi yang sudah ditentukan
    //     $this->load->library('upload', $config);
    
    //     if (!$this->upload->do_upload('file_sertifikat')) {
    //         // Jika upload gagal, tampilkan pesan error
    //         $error = array('error' => $this->upload->display_errors());
    //         // Tampilkan halaman dengan pesan error
    //         $this->load->view('hcd/sertif_hcd', $error);
    //     } else {
    //         // Jika upload berhasil, ambil data file yang diupload
    //         $file_pdf_data = $this->upload->data();
    //         $file_name = $file_pdf_data['file_name'];
            
    //         // Panggil method dari model untuk menyimpan data sertifikat ke database
    //         $this->Hcd_model->simpan_sertifikat($id_pegawai, $judul_materi, $file_name);
            
    //         // Redirect ke halaman sukses atau halaman lain
    //         redirect('/hcd/sertifikat_hcd');
    //     }
    // }
    
}
