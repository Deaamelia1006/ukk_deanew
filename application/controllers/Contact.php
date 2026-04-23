<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Contact extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_contact');
    }

    public function index()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('subject', 'Subjek', 'required');
        $this->form_validation->set_rules('message', 'Pesan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('contact/index');
            $this->load->view('templates/footer');
        } else {
            // Simpan pesan ke database
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'subject' => $this->input->post('subject'),
                'message' => $this->input->post('message')
            ];

            if ($this->M_contact->save_message($data)) {
                $this->session->set_flashdata('success', 'Pesan Anda telah terkirim! Administrator akan segera menghubungi Anda.');
            } else {
                $this->session->set_flashdata('error', 'Maaf, terjadi kesalahan saat mengirim pesan. Silakan coba lagi.');
            }
            redirect('contact');
        }
    }
}
