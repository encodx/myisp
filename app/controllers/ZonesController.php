<?php
class ZonesController extends Controller {
    public function __construct(){
        $this->zoneModel = $this->model('Zone');
    }

    public function index(){
        $zones = $this->zoneModel->getZones();
        $data = [
            'zones' => $zones
        ];
        $this->view('zones/index', $data);
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'name_err' => ''
            ];

            // Validate name
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter zone name';
            }

            // Make sure no errors
            if(empty($data['name_err'])){
                // Validated
                if($this->zoneModel->addZone($data)){
                    flash('zone_message', 'Zone Added');
                    redirect('zones');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('zones/add', $data);
            }

        } else {
            $data = [
                'name' => '',
            ];
    
            $this->view('zones/add', $data);
        }
    }

    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'name_err' => ''
            ];

            // Validate name
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter zone name';
            }

            // Make sure no errors
            if(empty($data['name_err'])){
                // Validated
                if($this->zoneModel->updateZone($data)){
                    flash('zone_message', 'Zone Updated');
                    redirect('zones');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('zones/edit', $data);
            }

        } else {
            // Get existing zone from model
            $zone = $this->zoneModel->getZoneById($id);

            // Check for owner
            // This is a basic check, you might want to add more advanced authorization
            if(!$zone){
                redirect('zones');
            }

            $data = [
                'id' => $id,
                'name' => $zone->name,
            ];
    
            $this->view('zones/edit', $data);
        }
    }

    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
             // Get existing zone from model
             $zone = $this->zoneModel->getZoneById($id);

             // Check for owner
             if(!$zone){
                 redirect('zones');
             }

            if($this->zoneModel->deleteZone($id)){
                flash('zone_message', 'Zone Removed');
                redirect('zones');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('zones');
        }
    }
}
