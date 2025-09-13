<?php
class Customer {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function getCustomers(){
        $this->db->query('SELECT c.*, sz.name as sub_zone_name, z.name as zone_name, p.name as package_name FROM customers c JOIN sub_zones sz ON c.sub_zone_id = sz.id JOIN zones z ON sz.zone_id = z.id JOIN packages p ON c.package_id = p.id ORDER BY c.created_at DESC');
        return $this->db->resultSet();
    }

    public function addCustomer($data){
        $this->db->query('INSERT INTO customers (name, email, phone, address, sub_zone_id, package_id) VALUES (:name, :email, :phone, :address, :sub_zone_id, :package_id)');
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':sub_zone_id', $data['sub_zone_id']);
        $this->db->bind(':package_id', $data['package_id']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getCustomerById($id){
        $this->db->query('SELECT * FROM customers WHERE id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    public function updateCustomer($data){
        $this->db->query('UPDATE customers SET name = :name, email = :email, phone = :phone, address = :address, sub_zone_id = :sub_zone_id, package_id = :package_id WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':sub_zone_id', $data['sub_zone_id']);
        $this->db->bind(':package_id', $data['package_id']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function deleteCustomer($id){
        $this->db->query('DELETE FROM customers WHERE id = :id');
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
