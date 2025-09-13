<?php
class Zone {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    // Get all zones
    public function getZones(){
        $this->db->query("SELECT * FROM zones ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // Add zone
    public function addZone($data){
        $this->db->query("INSERT INTO zones (name) VALUES (:name)");
        // Bind values
        $this->db->bind(':name', $data['name']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get zone by ID
    public function getZoneById($id){
        $this->db->query("SELECT * FROM zones WHERE id = :id");
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    // Update zone
    public function updateZone($data){
        $this->db->query("UPDATE zones SET name = :name WHERE id = :id");
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Delete zone
    public function deleteZone($id){
        $this->db->query("DELETE FROM zones WHERE id = :id");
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
