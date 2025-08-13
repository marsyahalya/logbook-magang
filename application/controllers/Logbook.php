<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Logbook extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper(['url','form']);
        $this->load->library(['session','upload']);
        $this->load->model(['Activity_model','Activity_file_model']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index() {
        $data['activities'] = $this->Activity_model->get_all();

        // ambil semua file bukti per activity untuk ditampilkan di tabel
        $ids = array_map(function($a){ return $a->id; }, $data['activities'] ?: []);
        // $data['files_map'] = $this->Activity_file_model->get_grouped_by_activity($ids);
        $data['files_map'] = $this->Activity_file_model->get_grouped_by_activity($ids); // tetap gunakan map untuk view

        // Jika ingin data file + activity, bisa gunakan:
        // $data['files_with_activity'] = $this->Activity_file_model->get_files_with_activity($ids);

        $data['activity'] = null; // form create
        $this->load->view('logbook/index', $data);
    }

    public function store() {
        $post = $this->input->post();

        $data = [
            'activity_date'        => $post['activity_date'] ?? null,
            'start_time'           => $post['start_time'] ?? null,
            'end_time'             => $post['end_time'] ?? null,
            'jenis_kegiatan'       => $post['jenis_kegiatan'] ?? null,
            'tipe_penyelenggaraan' => $post['tipe_penyelenggaraan'] ?? null,
            'lokasi'               => $post['lokasi'] ?? null,
            'keterangan'           => $post['keterangan'] ?? null,
        ];

        foreach (['activity_date','start_time','end_time','jenis_kegiatan','tipe_penyelenggaraan'] as $req) {
            if (empty($data[$req])) {
                $this->session->set_flashdata('error', 'Field wajib belum lengkap.');
                return redirect('logbook');
            }
        }

        $activity_id = $this->Activity_model->insert($data);
        if (!$activity_id) {
            $this->session->set_flashdata('error', 'Insert gagal.');
            return redirect('logbook');
        }

        // === INI yang tadi error karena belum ada ===
        $this->_handle_uploads($activity_id);

        $this->session->set_flashdata('success', 'Kegiatan berhasil ditambahkan.');
        return redirect('logbook');
    }

    public function edit($id) {
        $data['activity']   = $this->Activity_model->find($id);
        if (!$data['activity']) { show_404(); }

        $data['activities'] = $this->Activity_model->get_all();

        // map file untuk semua baris (biar tabel tetap muncul saat edit)
        $ids = array_map(function($a){ return $a->id; }, $data['activities'] ?: []);
        // $data['files_map'] = $this->Activity_file_model->get_grouped_by_activity($ids);
        $data['files_map'] = $this->Activity_file_model->get_grouped_by_activity($ids);

        // Jika ingin data file + activity, bisa gunakan:
        // $data['files_with_activity'] = $this->Activity_file_model->get_files_with_activity($ids);

        $this->load->view('logbook/index', $data);
    }

    public function update($id) {
        $post = $this->input->post();
        $data = [
            'activity_date'        => $post['activity_date'] ?? null,
            'start_time'           => $post['start_time'] ?? null,
            'end_time'             => $post['end_time'] ?? null,
            'jenis_kegiatan'       => $post['jenis_kegiatan'] ?? null,
            'tipe_penyelenggaraan' => $post['tipe_penyelenggaraan'] ?? null,
            'lokasi'               => $post['lokasi'] ?? null,
            'keterangan'           => $post['keterangan'] ?? null,
        ];

        $this->Activity_model->update($id, $data);

        // tambahkan file baru jika diupload
        $this->_handle_uploads($id);

        $this->session->set_flashdata('success', 'Kegiatan berhasil diupdate.');
        return redirect('logbook');
    }

    public function delete($id) {
        // hapus file2 fisik + row activity_files (model akan hapus fisik)
        $this->Activity_file_model->delete_by_activity($id);
        $this->Activity_model->delete($id);
        $this->session->set_flashdata('success', 'Kegiatan berhasil dihapus.');
        return redirect('logbook');
    }

    private function _handle_uploads($activity_id) {
        if (empty($_FILES['bukti']['name'][0])) return; // tidak ada file

        // Ambil tanggal dari activity
        $activity = $this->Activity_model->find($activity_id);
        $tgl = isset($activity->activity_date) ? $activity->activity_date : date('Y-m-d');
        $tahun = date('Y', strtotime($tgl));
        $bulan = date('m', strtotime($tgl));

        $upload_path = FCPATH . 'uploads/' . $tahun . '/' . $bulan . '/';
        if (!is_dir($upload_path)) { 
            if (!@mkdir($upload_path, 0755, true)) {
                log_message('error', 'Gagal membuat folder upload: '.$upload_path);
                return;
            }
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size'      => 5120, // 5MB
            'encrypt_name'  => TRUE, // upload dengan nama acak dulu
        ];
        $this->upload->initialize($config);

        $rows = [];
        $count = count($_FILES['bukti']['name']);
        for ($i=0; $i<$count; $i++) {
            $_FILES['single']['name']     = $_FILES['bukti']['name'][$i];
            $_FILES['single']['type']     = $_FILES['bukti']['type'][$i];
            $_FILES['single']['tmp_name'] = $_FILES['bukti']['tmp_name'][$i];
            $_FILES['single']['error']    = $_FILES['bukti']['error'][$i];
            $_FILES['single']['size']     = $_FILES['bukti']['size'][$i];

            $original_name = $_FILES['single']['name'];
            $ext = pathinfo($original_name, PATHINFO_EXTENSION);
            $new_name = $tgl . '.' . $ext;

            if ($this->upload->do_upload('single')) {
                $d = $this->upload->data();
                $old_path = $d['full_path'];
                $new_path = $upload_path . $new_name;

                // Rename file setelah upload
                if (rename($old_path, $new_path)) {
                    $rel_path = 'uploads/' . $tahun . '/' . $bulan . '/' . $new_name;
                    $rows[] = [
                        'activity_id'   => $activity_id,
                        'file_path'     => $rel_path,
                        'original_name' => $new_name,
                        'mime_type'     => $d['file_type'],
                        'file_size'     => (int)$d['file_size'] * 1024, // kb -> bytes
                    ];
                } else {
                    log_message('error', 'Rename file gagal: '.$old_path.' -> '.$new_path);
                }
            } else {
                log_message('error', 'Upload gagal: '.$this->upload->display_errors('', ''));
            }
        }

        if (!empty($rows)) {
            $this->Activity_file_model->insert_batch($rows);
        }
    }
}
