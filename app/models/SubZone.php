<?php
class SubZone {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function getSubZones(){
        $this->db->query('SELECT sz.*, z.name as zone_name FROM sub_zones sz JOIN zones z ON sz.zone_id = z.id ORDER BY sz.created_at DESC');
        return $this->db->resultSet();
    }

    public function addSubZone($data){
        $this->db->query('INSERT INTO sub_zones (zone_id, name) VALUES (:zone_id, :name)');
        // Bind values
        $this->db->bind(':zone_id', $data['zone_id']);
        $this->db->bind(':name', $data['name']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getSubZoneById($id){
        $this->db->query('SELECT * FROM sub_zones WHERE id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    public function updateSubZone($data){
        $this->db->query('UPDATE sub_zones SET zone_id = :zone_id, name = :name WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':zone_id', $data['zone_id']);
        $this->db->bind(':name', $data['name']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function deleteSubZone($id){
        $this->db->query('DELETE FROM sub_zones WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $id);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}
