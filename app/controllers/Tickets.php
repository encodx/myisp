<?php
class Tickets extends Controller {
    public function __construct(){
        $this->ticketModel = $this->model('Ticket');
        $this->customerModel = $this->model('Customer');
    }

    public function index(){
        $tickets = $this->ticketModel->getTickets();
        $data = [
            'tickets' => $tickets
        ];
        $this->view('tickets/index', $data);
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'customer_id' => trim($_POST['customer_id']),
                'subject' => trim($_POST['subject']),
                'message' => trim($_POST['message']),
                'status' => trim($_POST['status']),
                'customer_id_err' => '',
                'subject_err' => '',
                'message_err' => '',
                'status_err' => ''
            ];

            if(empty($data['customer_id'])){
                $data['customer_id_err'] = 'Please select a customer';
            }
            if(empty($data['subject'])){
                $data['subject_err'] = 'Please enter subject';
            }
            if(empty($data['message'])){
                $data['message_err'] = 'Please enter message';
            }
            if(empty($data['status'])){
                $data['status_err'] = 'Please select a status';
            }

            if(empty($data['customer_id_err']) && empty($data['subject_err']) && empty($data['message_err']) && empty($data['status_err'])){
                if($this->ticketModel->addTicket($data)){
                    flash('ticket_message', 'Ticket Added');
                    redirect('tickets');
                } else {
                    die('Something went wrong');
                }
            } else {
                $customers = $this->customerModel->getCustomers();
                $data['customers'] = $customers;
                $this->view('tickets/add', $data);
            }

        } else {
            $customers = $this->customerModel->getCustomers();
            $data = [
                'customers' => $customers,
                'customer_id' => '',
                'subject' => '',
                'message' => '',
                'status' => 'Open'
            ];
    
            $this->view('tickets/add', $data);
        }
    }

    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'customer_id' => trim($_POST['customer_id']),
                'subject' => trim($_POST['subject']),
                'message' => trim($_POST['message']),
                'status' => trim($_POST['status']),
                'customer_id_err' => '',
                'subject_err' => '',
                'message_err' => '',
                'status_err' => ''
            ];

            if(empty($data['customer_id'])){
                $data['customer_id_err'] = 'Please select a customer';
            }
            if(empty($data['subject'])){
                $data['subject_err'] = 'Please enter subject';
            }
            if(empty($data['message'])){
                $data['message_err'] = 'Please enter message';
            }
            if(empty($data['status'])){
                $data['status_err'] = 'Please select a status';
            }

            if(empty($data['customer_id_err']) && empty($data['subject_err']) && empty($data['message_err']) && empty($data['status_err'])){
                if($this->ticketModel->updateTicket($data)){
                    flash('ticket_message', 'Ticket Updated');
                    redirect('tickets');
                } else {
                    die('Something went wrong');
                }
            } else {
                $customers = $this->customerModel->getCustomers();
                $data['customers'] = $customers;
                $this->view('tickets/edit', $data);
            }

        } else {
            $ticket = $this->ticketModel->getTicketById($id);

            if(!$ticket){
                redirect('tickets');
            }
            $customers = $this->customerModel->getCustomers();

            $data = [
                'id' => $id,
                'customers' => $customers,
                'customer_id' => $ticket->customer_id,
                'subject' => $ticket->subject,
                'message' => $ticket->message,
                'status' => $ticket->status
            ];
    
            $this->view('tickets/edit', $data);
        }
    }

    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->ticketModel->deleteTicket($id)){
                flash('ticket_message', 'Ticket Removed');
                redirect('tickets');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('tickets');
        }
    }

    public function changeStatus($id, $status){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->ticketModel->updateTicketStatus($id, $status)){
                flash('ticket_message', 'Ticket status updated');
                redirect('tickets');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('tickets');
        }
    }
}