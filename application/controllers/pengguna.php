<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pengguna extends CI_Controller {
	// public function __construct(){
    //     parent::__construct();
    //     if($this->session->userdata('level')!='Admin'){
    //         redirect('home');
    //     }
    // }
	public function index()
	{
		$this->db->select('*')->from('user');
		$this->db->order_by('nama', 'ASC');
		$user = $this->db->get()->result_array();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Data Pengguna',
			'user'          => $user,
		);
		$this->template->load('template','pengguna_index', $data);
	}
	public function simpan()
	{
		$this->db->from('user')->where('username',$this->input->post('username'));
		$cek = $this->db->get()->result_array();
		if($cek==NULL)
		{
			$data = array(
				'username'  => $this->input->post('username'),
				'password'  => $this->input->post('password'),
				'nama'  	=> $this->input->post('nama'),
				'level'  	=> $this->input->post('level'),
			);
		$this->db->insert('user', $data);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-warning alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Pengguna Berhasil Ditambahkan!
		</div>');
		} else{
			$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>AllahhuAkbar -</strong> Username Sudah Ada!
		</div>');
		}
		redirect('pengguna');
	}
	public function hapus($id_user)
	{
		$where = array('id_user' => $id_user);
		$this->db->delete('user', $where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-success alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Pengguna Berhasil Dihapus!
		</div>');
		
		redirect('pengguna');
	}
	public function edit($id_user)
	{
		$this->db->from('user')->where('id_user', $id_user);
		$user = $this->db->get()->row();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Data Pengguna',
			'user'          => $user,
		);
		$this->template->load('template','pengguna_edit', $data);
	}
	public function update()
	{
		$data = array(
			'nama'  	=> $this->input->post('nama'),
			'level'  	=> $this->input->post('level'),
		);
		$where = array('id_user' => $this->input->post('id_user'));
		$this->db->update('user', $data,$where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-primary alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Pengguna Berhasil Diperbarui!
		</div>');
		
		redirect('pengguna');
	}
	public function reset($id_user)
	{
		$data = array(
			'password'  	=> md5('1234'),
		);
		$where = array('id_user' => $id_user);
		$this->db->update('user', $data,$where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-Light alert-dismissible bg-warning text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Password diReset Menjadi 1234!
		</div>');
		
		redirect('pengguna');
	}
}
