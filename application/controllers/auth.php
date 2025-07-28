<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends CI_Controller {
    
	public function index()
	{
		$data = array(
			'judul_halaman' => 'Login',
		);
		$this->load->view('login', $data);
	}
	public function login(){
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$this->db->from('user')->where('username',$username);
		$cek = $this->db->get()->row();
		if($cek==NULL){
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-info text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Astagfirullah -</strong> Username Tidak Ditemukan!!
		</div>');
		redirect('auth');
		}else if($cek->password==$password){
			$data = array(
				'id_user'    => $cek->id_user,
				'username'    => $cek->username,
				'level'    => $cek->level,
				'nama'    => $cek->nama,
			);
			$this->session->set_userdata($data);
			redirect('home');
		}else {
			$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Astagfirullah -</strong> Password Salah Besarrr!
		</div>');
		redirect('auth');
		}

	}
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth');
	}
}
