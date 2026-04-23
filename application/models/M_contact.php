<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class M_contact extends CI_Model {

    // Menyimpan pesan kontak
    public function save_message($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('contact_messages', $data);
    }

    // Mendapatkan semua pesan
    public function get_all_messages() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('contact_messages')->result();
    }

    // Mendapatkan pesan berdasarkan status
    public function get_messages_by_status($status) {
        $this->db->where('status', $status);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('contact_messages')->result();
    }

    // Mendapatkan jumlah pesan belum dibaca
    public function count_unread_messages() {
        $this->db->where('status', 'unread');
        return $this->db->count_all_results('contact_messages');
    }

    // Update status pesan
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        $this->db->update('contact_messages', [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        return $this->db->affected_rows() > 0;
    }

    // Mendapatkan pesan berdasarkan ID
    public function get_message_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('contact_messages')->row();
    }

    // Hapus pesan
    public function delete_message($id) {
        $this->db->where('id', $id);
        return $this->db->delete('contact_messages');
    }

    // Mendapatkan statistik pesan
    public function get_message_stats() {
        $stats = [];
        
        // Total pesan
        $stats['total'] = $this->db->count_all('contact_messages');
        
        // Belum dibaca
        $this->db->where('status', 'unread');
        $stats['unread'] = $this->db->count_all_results('contact_messages');
        
        // Sudah dibaca
        $this->db->where('status', 'read');
        $stats['read'] = $this->db->count_all_results('contact_messages');
        
        // Sudah dibalas
        $this->db->where('status', 'replied');
        $stats['replied'] = $this->db->count_all_results('contact_messages');
        
        return $stats;
    }
}
