<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_peminjaman extends CI_Model {

    public function count_all_peminjaman() {
        return $this->db->count_all('peminjaman');
    }

    public function count_peminjaman_aktif() {
        $this->db->from('peminjaman');
        $this->db->where('status', 'dipinjam');
        return $this->db->count_all_results();
    }

    public function count_peminjaman_terlambat() {
        $this->db->from('peminjaman');
        $this->db->where('status', 'dipinjam');
        $this->db->where('tgl_kembali <', date('Y-m-d'));
        $this->db->where('tgl_kembali IS NOT NULL');
        return $this->db->count_all_results();
    }

    public function get_all_peminjaman() {
        $this->db->select('peminjaman.id_pinjam as id_peminjaman, peminjaman.tgl_pinjam as tanggal_pinjam, peminjaman.jam_pinjam as jam_pinjam, peminjaman.tgl_kembali as tanggal_kembali, peminjaman.jam_kembali as jam_kembali, peminjaman.status as status_pengembalian, peminjaman.denda as denda, users.nama as nama_anggota, buku.judul as judul_buku');
        $this->db->from('peminjaman');
        $this->db->join('users', 'users.id_user = peminjaman.id_user');
        $this->db->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $this->db->order_by('peminjaman.tgl_pinjam', 'DESC');
        return $this->db->get()->result();
    }

    public function get_peminjaman_by_id($id) {
        $this->db->where('id_pinjam', $id);
        return $this->db->get('peminjaman')->row();
    }

    public function get_peminjaman_by_user($id_user) {
        $this->db->select('peminjaman.id_pinjam as id_peminjaman, peminjaman.tgl_pinjam as tanggal_pinjam, peminjaman.jam_pinjam as jam_pinjam, peminjaman.tgl_kembali as tanggal_kembali, peminjaman.jam_kembali as jam_kembali, peminjaman.status as status_pengembalian, peminjaman.denda as denda, buku.judul as judul_buku, buku.pengarang, buku.penerbit');
        $this->db->from('peminjaman');
        $this->db->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $this->db->where('peminjaman.id_user', $id_user);
        $this->db->order_by('peminjaman.tgl_pinjam', 'DESC');
        return $this->db->get()->result();
    }

    public function top_books($limit = 5) {
        $this->db->select('buku.id_buku, buku.judul, COUNT(peminjaman.id_pinjam) as total');
        $this->db->from('peminjaman');
        $this->db->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $this->db->group_by('buku.id_buku, buku.judul');
        $this->db->order_by('total', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function top_users($limit = 5) {
        $this->db->select('users.id_user, users.nama, COUNT(peminjaman.id_pinjam) as total');
        $this->db->from('peminjaman');
        $this->db->join('users', 'users.id_user = peminjaman.id_user');
        $this->db->group_by('users.id_user, users.nama');
        $this->db->order_by('total', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function insert_peminjaman($data) {
        return $this->db->insert('peminjaman', $data);
    }

    public function update_peminjaman($id, $data) {
        $this->db->where('id_pinjam', $id);
        return $this->db->update('peminjaman', $data);
    }

    public function delete_peminjaman($id) {
        $this->db->where('id_pinjam', $id);
        return $this->db->delete('peminjaman');
    }
    
    // Hitung denda (Rp 5.000 per hari)
    public function hitung_denda_otomatis($tgl_batas_kembali, $tgl_actual_kembali = null) {
        if (empty($tgl_batas_kembali)) {
            return 0;
        }
        
        $tgl_actual_kembali = $tgl_actual_kembali ?: date('Y-m-d');
        
        $batas = strtotime($tgl_batas_kembali);
        $actual = strtotime($tgl_actual_kembali);
        
        if ($batas === false || $actual === false) {
            return 0;
        }
        
        $hari_terlambat = floor(($actual - $batas) / 86400);
        
        if ($hari_terlambat <= 0) {
            return 0;
        }
        
        return $hari_terlambat * 5000;
    }
    
    // Ambil peminjaman terlambat yang belum kena denda
    public function get_peminjaman_terlambat_belum_denda() {
        $today = date('Y-m-d');
        $this->db->where('status', 'dipinjam');
        $this->db->where('tgl_kembali IS NOT NULL');
        $this->db->where('tgl_kembali <', $today);
        $this->db->where('(denda = 0 OR denda IS NULL)');
        return $this->db->get('peminjaman')->result();
    }
    
    // Update denda otomatis (hanya untuk yang sudah lewat batas)
    public function update_denda_otomatis() {
        $today = date('Y-m-d');
        $peminjaman_terlambat = $this->get_peminjaman_terlambat_belum_denda();
        $updated = 0;
        
        foreach ($peminjaman_terlambat as $p) {
            $denda = $this->hitung_denda_otomatis($p->tgl_kembali, $today);
            
            if ($denda > 0) {
                $this->db->where('id_pinjam', $p->id_pinjam);
                $this->db->update('peminjaman', ['denda' => $denda]);
                $updated++;
            }
        }
        
        return $updated;
    }
    
    // Ambil semua peminjaman dengan denda (update denda dulu)
    public function get_all_peminjaman_with_denda() {
        $this->update_denda_otomatis();
        
        $this->db->select('peminjaman.id_pinjam as id_peminjaman, peminjaman.tgl_pinjam as tanggal_pinjam, peminjaman.jam_pinjam as jam_pinjam, peminjaman.tgl_kembali as tanggal_kembali, peminjaman.jam_kembali as jam_kembali, peminjaman.status as status_pengembalian, peminjaman.denda as denda, users.nama as nama_anggota, buku.judul as judul_buku');
        $this->db->from('peminjaman');
        $this->db->join('users', 'users.id_user = peminjaman.id_user');
        $this->db->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $this->db->order_by('peminjaman.tgl_pinjam', 'DESC');
        
        return $this->db->get()->result();
    }
}
