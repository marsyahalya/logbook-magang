<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_file_model extends CI_Model {
    private $table = 'activity_files';

    public function get_by_activity($activity_id) {
        return $this->db->get_where($this->table, ['activity_id' => $activity_id])->result();
    }

    public function get_grouped_by_activity($activity_ids = []) {
        $result = [];
        if (empty($activity_ids)) return $result;

        $this->db->where_in('activity_id', $activity_ids);
        $this->db->order_by('uploaded_at', 'ASC');
        $rows = $this->db->get($this->table)->result();

        foreach ($rows as $r) {
            if (!isset($result[$r->activity_id])) $result[$r->activity_id] = [];
            $result[$r->activity_id][] = $r;
        }
        return $result; // map: activity_id => [file,file,...]
    }

    public function insert_batch($rows) {
        if (!empty($rows)) $this->db->insert_batch($this->table, $rows);
    }

    public function delete_by_activity($activity_id) {
        $files = $this->get_by_activity($activity_id);
        foreach ($files as $f) {
            $abs = FCPATH . $f->file_path;
            if (is_file($abs)) { @unlink($abs); }
        }
        $this->db->delete($this->table, ['activity_id' => $activity_id]);
    }

    public function get_files_with_activity($activity_ids = []) {
        if (empty($activity_ids)) return [];
        $this->db->select('activity_files.*, activities.activity_date, activities.jenis_kegiatan');
        $this->db->from($this->table);
        $this->db->join('activities', 'activities.id = activity_files.activity_id');
        $this->db->where_in('activity_files.activity_id', $activity_ids);
        $this->db->order_by('activity_files.uploaded_at', 'ASC');
        return $this->db->get()->result();
    }
}
