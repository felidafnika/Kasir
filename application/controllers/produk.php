<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class produk extends CI_Controller {
	// public function __construct(){
    //     parent::__construct();
    //     if($this->session->userdata('level')==NULL){
    //         redirect('auth');
    //     }
    // }
    public function index()
	{
		$this->db->select('*')->from('produk');
		$this->db->order_by('nama', 'ASC');
		$user = $this->db->get()->result_array();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Produk',
			'user'          => $user,
		);
		$this->template->load('template','produk_index', $data);
	}
    public function simpan()
	{
		$this->db->from('produk')->where('kode_produk',$this->input->post('kode_produk'));
		$cek = $this->db->get()->result_array();
		if($cek==NULL)
		{
			$data = array(
				'kode_produk'  => $this->input->post('kode_produk'),
				'nama'  => $this->input->post('nama'),
				'stok'  	=> $this->input->post('stok'),
                'harga_jual'  	=> $this->input->post('harga_jual'),
			);
		$this->db->insert('produk', $data);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Produk Berhasil Ditambahkan!
		</div>');
		} else{
			$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>AllahhuAkbar -</strong> Kode Produk Sudah DiGunakan!
		</div>');
		}
		redirect('produk');
	}
    public function hapus($id_produk)
	{
		$where = array('id_produk' => $id_produk);
		$this->db->delete('produk', $where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Produk Berhasil Dihapus!
		</div>');
		
		redirect('produk');
	}

    public function edit($id_produk)
	{
		$this->db->from('produk')->where('id_produk', $id_produk);
		$produk = $this->db->get()->row();
		$data = array(
			'judul_halaman' => 'Aplikasi Kasir | Data Produk',
			'user'          => $produk,
		);
		$this->template->load('template','produk_edit', $data);
	}
    public function update()
	{
		$data = array(
			'kode_produk'  => $this->input->post('kode_produk'),
            'nama'  => $this->input->post('nama'),
            'stok'  	=> $this->input->post('stok'),
            'harga_jual'  	=> $this->input->post('harga_jual'),
		);
		$where = array('id_produk' => $this->input->post('id_produk'));
		$this->db->update('produk', $data,$where);
		$this->session->set_flashdata('notifikasi','
			<div class="alert alert-danger alert-dismissible bg-success text-white border-0 fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				
			</button>
			<strong>Allhamdulilah -</strong> Produk Berhasil Diperbarui!
		</div>');
		
		redirect('produk');
	}
	public function print(){
		$this->db->select('*')->from('produk');
		$this->db->order_by('nama', 'ASC');
		$status = $this->input->get('status');
		if($status=='Ada'){
			$this->db->where('stok >', 0);
		} else if($status=='Habis'){
			$this->db->where('stok', 0);
		}
		$produk = $this->db->get()->result_array();
		$data = array(
			'status' => $status,
			'produk' => $produk,
		);
		$this->load->view('print_produk',$data); 
	}
}
