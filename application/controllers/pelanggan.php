<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pelanggan extends CI_Controller {
	// public function __construct(){
    //     parent::__construct();
    //     if($this->session->userdata('level')==NULL){
    //         redirect('auth');
    //     }
    // }
	public function index()
	{
		$this->db->from('pelanggan');
		$this->db->order_by('nama', 'ASC');
		$pelanggan = $this->db->get()->result_array();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Data pelanggan',
			'pelanggan'          => $pelanggan,
		);
		$this->template->load('template','pelanggan_index', $data);
	}
    public function simpan()
    {
        // Mengecek apakah username sudah ada di tabel 'pelanggan'
        $this->db->from('pelanggan')->where('nama', $this->input->post('nama'));
        $cek = $this->db->get()->row_array(); // Mengambil satu baris data (jika ada)
    
        if ($cek == NULL) { // Jika username belum ada
            // Data pelanggan baru yang akan disimpan
            $data = array(
                'nama'     => $this->input->post('nama'),      // Mengambil input nama
                'no_hp'    => $this->input->post('no_hp'),    // Mengambil input no_hp
            );
    
            // Menyimpan data pelanggan baru ke tabel 'pelanggan'
            $this->db->insert('pelanggan', $data);
    
            // Menampilkan notifikasi sukses
            $this->session->set_flashdata('notifikasi', '
                <div class="alert alert-success alert-dismissible bg-success text-white border-0 fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                    <strong>Alhamdulillah -</strong> Pelanggan berhasil ditambahkan!
                </div>
            ');
        } else {
            // Menampilkan notifikasi error jika username sudah ada
            $this->session->set_flashdata('notifikasi', '
                <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                    <strong>Allahu Akbar -</strong> Username sudah ada!
                </div>
            ');
        }
    
        // Mengarahkan kembali ke halaman pelanggan
        redirect('pelanggan');
    }
    
	public function hapus($id_pelanggan)
	{
		$where = array('id_pelanggan' => $id_pelanggan);
		$this->db->delete('pelanggan', $where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> pelanggan Berhasil Dihapus!
		</div>');
		
		redirect('pelanggan');
	}
	public function edit($id_pelanggan)
	{
		$this->db->from('pelanggan')->where('id_pelanggan', $id_pelanggan);
		$pelanggan = $this->db->get()->row();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Data pelanggan',
			'pelanggan'          => $pelanggan,
		);
		$this->template->load('template','pelanggan_edit', $data);
	}
	public function update()
	{
		$data = array(
			'no_hp'  	=> $this->input->post('no_hp'),
			
		);
		$where = array('id_pelanggan' => $this->input->post('id_pelanggan'));
		$this->db->update('pelanggan', $data,$where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> pelanggan Berhasil Diperbarui!
		</div>');
		
		redirect('pelanggan');
	}
	public function reset($id_pelanggan)
	{
		$data = array(
			'password'  	=> md5('1234'),
		);
		$where = array('id_pelanggan' => $id_pelanggan);
		$this->db->update('pelanggan', $data,$where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-warning text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Password diReset Menjadi 1234!
		</div>');
		
		redirect('pelanggan');
	}
}
	
