<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_model extends CI_Model {
    private $table = 'activities';

    public function get_all($limit = 1000, $offset = 0) {
        $this->db->order_by('activity_date', 'DESC');
        $this->db->order_by('start_time', 'DESC');
        return $this->db->get($this->table, $limit, $offset)->result();
    }

    public function find($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id)->update($this->table, $data);
        return $this->db->affected_rows();
    }

    public function delete($id) {
        $this->db->delete($this->table, ['id' => $id]);
        return $this->db->affected_rows();
    }
}