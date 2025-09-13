<?php
class PackagesController extends Controller {
    public function __construct(){
        $this->packageModel = $this->model('Package');
    }

    public function index(){
        $packages = $this->packageModel->getPackages();
        $data = [
            'packages' => $packages
        ];
        $this->view('packages/index', $data);
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'price' => trim($_POST['price']),
                'speed' => trim($_POST['speed']),
                'name_err' => '',
                'price_err' => '',
                'speed_err' => ''
            ];

            // Validate data
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter name';
            }
            if(empty($data['price'])){
                $data['price_err'] = 'Please enter price';
            }
            if(empty($data['speed'])){
                $data['speed_err'] = 'Please enter speed';
            }

            // Make sure no errors
            if(empty($data['name_err']) && empty($data['price_err']) && empty($data['speed_err'])){
                // Validated
                if($this->packageModel->addPackage($data)){
                    flash('package_message', 'Package Added');
                    redirect('packages');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('packages/add', $data);
            }

        } else {
            $data = [
                'name' => '',
                'price' => '',
                'speed' => ''
            ];
    
            $this->view('packages/add', $data);
        }
    }

    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'price' => trim($_POST['price']),
                'speed' => trim($_POST['speed']),
                'name_err' => '',
                'price_err' => '',
                'speed_err' => ''
            ];

            // Validate data
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter name';
            }
            if(empty($data['price'])){
                $data['price_err'] = 'Please enter price';
            }
            if(empty($data['speed'])){
                $data['speed_err'] = 'Please enter speed';
            }

            // Make sure no errors
            if(empty($data['name_err']) && empty($data['price_err']) && empty($data['speed_err'])){
                // Validated
                if($this->packageModel->updatePackage($data)){
                    flash('package_message', 'Package Updated');
                    redirect('packages');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('packages/edit', $data);
            }

        } else {
            // Get existing package from model
            $package = $this->packageModel->getPackageById($id);

            // Check for owner
            if(!$package){
                redirect('packages');
            }

            $data = [
                'id' => $id,
                'name' => $package->name,
                'price' => $package->price,
                'speed' => $package->speed
            ];
    
            $this->view('packages/edit', $data);
        }
    }

    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
             // Get existing package from model
             $package = $this->packageModel->getPackageById($id);

             // Check for owner
             if(!$package){
                 redirect('packages');
             }

            if($this->packageModel->deletePackage($id)){
                flash('package_message', 'Package Removed');
                redirect('packages');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('packages');
        }
    }
}
