<?php
class BillingController extends Controller {
    public function __construct(){
        $this->billingModel = $this->model('Billing');
        $this->customerModel = $this->model('Customer');
    }

    public function index(){
        $bills = $this->billingModel->getBills();
        $data = [
            'bills' => $bills
        ];
        $this->view('billing/index', $data);
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'customer_id' => trim($_POST['customer_id']),
                'billing_month' => trim($_POST['billing_month']),
                'billing_year' => trim($_POST['billing_year']),
                'amount' => trim($_POST['amount']),
                'due_date' => trim($_POST['due_date']),
                'status' => trim($_POST['status']),
                'customer_id_err' => '',
                'billing_month_err' => '',
                'billing_year_err' => '',
                'amount_err' => '',
                'due_date_err' => '',
                'status_err' => ''
            ];

            if(empty($data['customer_id'])){
                $data['customer_id_err'] = 'Please select a customer';
            }
            if(empty($data['billing_month'])){
                $data['billing_month_err'] = 'Please enter billing month';
            }
            if(empty($data['billing_year'])){
                $data['billing_year_err'] = 'Please enter billing year';
            }
            if(empty($data['amount'])){
                $data['amount_err'] = 'Please enter amount';
            }
            if(empty($data['due_date'])){
                $data['due_date_err'] = 'Please enter due date';
            }
            if(empty($data['status'])){
                $data['status_err'] = 'Please select a status';
            }

            if(empty($data['customer_id_err']) && empty($data['billing_month_err']) && empty($data['billing_year_err']) && empty($data['amount_err']) && empty($data['due_date_err']) && empty($data['status_err'])){
                if($this->billingModel->addBill($data)){
                    flash('billing_message', 'Bill Added');
                    redirect('billing');
                } else {
                    die('Something went wrong');
                }
            } else {
                $customers = $this->customerModel->getCustomers();
                $data['customers'] = $customers;
                $this->view('billing/add', $data);
            }

        } else {
            $customers = $this->customerModel->getCustomers();
            $data = [
                'customers' => $customers,
                'customer_id' => '',
                'billing_month' => '',
                'billing_year' => '',
                'amount' => '',
                'due_date' => '',
                'status' => 'Unpaid'
            ];
    
            $this->view('billing/add', $data);
        }
    }

    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'customer_id' => trim($_POST['customer_id']),
                'billing_month' => trim($_POST['billing_month']),
                'billing_year' => trim($_POST['billing_year']),
                'amount' => trim($_POST['amount']),
                'due_date' => trim($_POST['due_date']),
                'status' => trim($_POST['status']),
                'customer_id_err' => '',
                'billing_month_err' => '',
                'billing_year_err' => '',
                'amount_err' => '',
                'due_date_err' => '',
                'status_err' => ''
            ];

            if(empty($data['customer_id'])){
                $data['customer_id_err'] = 'Please select a customer';
            }
            if(empty($data['billing_month'])){
                $data['billing_month_err'] = 'Please enter billing month';
            }
            if(empty($data['billing_year'])){
                $data['billing_year_err'] = 'Please enter billing year';
            }
            if(empty($data['amount'])){
                $data['amount_err'] = 'Please enter amount';
            }
            if(empty($data['due_date'])){
                $data['due_date_err'] = 'Please enter due date';
            }
            if(empty($data['status'])){
                $data['status_err'] = 'Please select a status';
            }

            if(empty($data['customer_id_err']) && empty($data['billing_month_err']) && empty($data['billing_year_err']) && empty($data['amount_err']) && empty($data['due_date_err']) && empty($data['status_err'])){
                if($this->billingModel->updateBill($data)){
                    flash('billing_message', 'Bill Updated');
                    redirect('billing');
                } else {
                    die('Something went wrong');
                }
            } else {
                $customers = $this->customerModel->getCustomers();
                $data['customers'] = $customers;
                $this->view('billing/edit', $data);
            }

        } else {
            $bill = $this->billingModel->getBillById($id);

            if(!$bill){
                redirect('billing');
            }
            $customers = $this->customerModel->getCustomers();

            $data = [
                'id' => $id,
                'customers' => $customers,
                'customer_id' => $bill->customer_id,
                'billing_month' => $bill->billing_month,
                'billing_year' => $bill->billing_year,
                'amount' => $bill->amount,
                'due_date' => $bill->due_date,
                'status' => $bill->status
            ];
    
            $this->view('billing/edit', $data);
        }
    }

    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->billingModel->deleteBill($id)){
                flash('billing_message', 'Bill Removed');
                redirect('billing');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('billing');
        }
    }

    public function markAsPaid($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->billingModel->markAsPaid($id)){
                flash('billing_message', 'Bill marked as paid');
                redirect('billing');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('billing');
        }
    }
}