<?php
class Ticket {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function getTickets(){
        $this->db->query('SELECT t.*, c.name as customer_name FROM tickets t JOIN customers c ON t.customer_id = c.id ORDER BY t.created_at DESC');
        return $this->db->resultSet();
    }

    public function addTicket($data){
        $this->db->query('INSERT INTO tickets (customer_id, subject, message, status) VALUES (:customer_id, :subject, :message, :status)');
        // Bind values
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':subject', $data['subject']);
        $this->db->bind(':message', $data['message']);
        $this->db->bind(':status', $data['status']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getTicketById($id){
        $this->db->query('SELECT * FROM tickets WHERE id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    public function updateTicket($data){
        $this->db->query('UPDATE tickets SET customer_id = :customer_id, subject = :subject, message = :message, status = :status WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':subject', $data['subject']);
        $this->db->bind(':message', $data['message']);
        $this->db->bind(':status', $data['status']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function deleteTicket($id){
        $this->db->query('DELETE FROM tickets WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $id);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
    
    public function updateTicketStatus($id, $status){
        $this->db->query('UPDATE tickets SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}
