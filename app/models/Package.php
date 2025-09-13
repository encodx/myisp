<?php
class Package {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    // Get all packages
    public function getPackages(){
        $this->db->query("SELECT * FROM packages ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // Add package
    public function addPackage($data){
        $this->db->query("INSERT INTO packages (name, price, speed) VALUES (:name, :price, :speed)");
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':speed', $data['speed']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get package by ID
    public function getPackageById($id){
        $this->db->query("SELECT * FROM packages WHERE id = :id");
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    // Update package
    public function updatePackage($data){
        $this->db->query("UPDATE packages SET name = :name, price = :price, speed = :speed WHERE id = :id");
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':speed', $data['speed']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Delete package
    public function deletePackage($id){
        $this->db->query("DELETE FROM packages WHERE id = :id");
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
