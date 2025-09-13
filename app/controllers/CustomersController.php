<?php
class CustomersController extends Controller {
    public function __construct(){
        $this->customerModel = $this->model('Customer');
        $this->subZoneModel = $this->model('SubZone');
        $this->packageModel = $this->model('Package');
    }

    public function index(){
        $customers = $this->customerModel->getCustomers();
        $data = [
            'customers' => $customers
        ];
        $this->view('customers/index', $data);
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'sub_zone_id' => trim($_POST['sub_zone_id']),
                'package_id' => trim($_POST['package_id']),
                'name_err' => '',
                'email_err' => '',
                'phone_err' => '',
                'address_err' => '',
                'sub_zone_id_err' => '',
                'package_id_err' => ''
            ];

            if(empty($data['name'])){
                $data['name_err'] = 'Please enter name';
            }
            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            }
            if(empty($data['phone'])){
                $data['phone_err'] = 'Please enter phone';
            }
            if(empty($data['address'])){
                $data['address_err'] = 'Please enter address';
            }
            if(empty($data['sub_zone_id'])){
                $data['sub_zone_id_err'] = 'Please select a sub zone';
            }
            if(empty($data['package_id'])){
                $data['package_id_err'] = 'Please select a package';
            }

            if(empty($data['name_err']) && empty($data['email_err']) && empty($data['phone_err']) && empty($data['address_err']) && empty($data['sub_zone_id_err']) && empty($data['package_id_err'])){
                if($this->customerModel->addCustomer($data)){
                    flash('customer_message', 'Customer Added');
                    redirect('customers');
                } else {
                    die('Something went wrong');
                }
            } else {
                $subZones = $this->subZoneModel->getSubZones();
                $packages = $this->packageModel->getPackages();
                $data['sub_zones'] = $subZones;
                $data['packages'] = $packages;
                $this->view('customers/add', $data);
            }

        } else {
            $subZones = $this->subZoneModel->getSubZones();
            $packages = $this->packageModel->getPackages();

            $data = [
                'name' => '',
                'email' => '',
                'phone' => '',
                'address' => '',
                'sub_zone_id' => '',
                'package_id' => '',
                'sub_zones' => $subZones,
                'packages' => $packages
            ];
    
            $this->view('customers/add', $data);
        }
    }

    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'sub_zone_id' => trim($_POST['sub_zone_id']),
                'package_id' => trim($_POST['package_id']),
                'name_err' => '',
                'email_err' => '',
                'phone_err' => '',
                'address_err' => '',
                'sub_zone_id_err' => '',
                'package_id_err' => ''
            ];

            if(empty($data['name'])){
                $data['name_err'] = 'Please enter name';
            }
            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            }
            if(empty($data['phone'])){
                $data['phone_err'] = 'Please enter phone';
            }
            if(empty($data['address'])){
                $data['address_err'] = 'Please enter address';
            }
            if(empty($data['sub_zone_id'])){
                $data['sub_zone_id_err'] = 'Please select a sub zone';
            }
            if(empty($data['package_id'])){
                $data['package_id_err'] = 'Please select a package';
            }

            if(empty($data['name_err']) && empty($data['email_err']) && empty($data['phone_err']) && empty($data['address_err']) && empty($data['sub_zone_id_err']) && empty($data['package_id_err'])){
                if($this->customerModel->updateCustomer($data)){
                    flash('customer_message', 'Customer Updated');
                    redirect('customers');
                } else {
                    die('Something went wrong');
                }
            } else {
                $subZones = $this->subZoneModel->getSubZones();
                $packages = $this->packageModel->getPackages();
                $data['sub_zones'] = $subZones;
                $data['packages'] = $packages;
                $this->view('customers/edit', $data);
            }

        } else {
            $customer = $this->customerModel->getCustomerById($id);

            if(!$customer){
                redirect('customers');
            }

            $subZones = $this->subZoneModel->getSubZones();
            $packages = $this->packageModel->getPackages();

            $data = [
                'id' => $id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'address' => $customer->address,
                'sub_zone_id' => $customer->sub_zone_id,
                'package_id' => $customer->package_id,
                'sub_zones' => $subZones,
                'packages' => $packages
            ];
    
            $this->view('customers/edit', $data);
        }
    }

    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->customerModel->deleteCustomer($id)){
                flash('customer_message', 'Customer Removed');
                redirect('customers');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('customers');
        }
    }
}