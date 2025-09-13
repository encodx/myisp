<?php
class Billing {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function getBills(){
        $this->db->query('SELECT b.*, c.name as customer_name FROM billing b JOIN customers c ON b.customer_id = c.id ORDER BY b.created_at DESC');
        return $this->db->resultSet();
    }

    public function addBill($data){
        $this->db->query('INSERT INTO billing (customer_id, billing_month, billing_year, amount, due_date, status) VALUES (:customer_id, :billing_month, :billing_year, :amount, :due_date, :status)');
        // Bind values
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':billing_month', $data['billing_month']);
        $this->db->bind(':billing_year', $data['billing_year']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':due_date', $data['due_date']);
        $this->db->bind(':status', $data['status']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getBillById($id){
        $this->db->query('SELECT * FROM billing WHERE id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    public function updateBill($data){
        $this->db->query('UPDATE billing SET customer_id = :customer_id, billing_month = :billing_month, billing_year = :billing_year, amount = :amount, due_date = :due_date, status = :status WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':billing_month', $data['billing_month']);
        $this->db->bind(':billing_year', $data['billing_year']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':due_date', $data['due_date']);
        $this->db->bind(':status', $data['status']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function deleteBill($id){
        $this->db->query('DELETE FROM billing WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $id);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
    
    public function markAsPaid($id){
        $this->db->query('UPDATE billing SET status = \'Paid\', paid_at = NOW() WHERE id = :id');
        $this->db->bind(':id', $id);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

}
