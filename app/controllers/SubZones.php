<?php
class SubZones extends Controller {
    public function __construct(){
        $this->subZoneModel = $this->model('SubZone');
        $this->zoneModel = $this->model('Zone');
    }

    public function index(){
        $subZones = $this->subZoneModel->getSubZones();
        $data = [
            'sub_zones' => $subZones
        ];
        $this->view('sub_zones/index', $data);
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'zone_id' => trim($_POST['zone_id']),
                'name' => trim($_POST['name']),
                'zone_id_err' => '',
                'name_err' => ''
            ];

            if(empty($data['zone_id'])){
                $data['zone_id_err'] = 'Please select a zone';
            }
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter sub zone name';
            }

            if(empty($data['zone_id_err']) && empty($data['name_err'])){
                if($this->subZoneModel->addSubZone($data)){
                    flash('sub_zone_message', 'Sub Zone Added');
                    redirect('sub_zones');
                } else {
                    die('Something went wrong');
                }
            } else {
                $zones = $this->zoneModel->getZones();
                $data['zones'] = $zones;
                $this->view('sub_zones/add', $data);
            }

        } else {
            $zones = $this->zoneModel->getZones();
            $data = [
                'zones' => $zones,
                'zone_id' => '',
                'name' => ''
            ];
    
            $this->view('sub_zones/add', $data);
        }
    }

    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'zone_id' => trim($_POST['zone_id']),
                'name' => trim($_POST['name']),
                'zone_id_err' => '',
                'name_err' => ''
            ];

            if(empty($data['zone_id'])){
                $data['zone_id_err'] = 'Please select a zone';
            }
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter sub zone name';
            }

            if(empty($data['zone_id_err']) && empty($data['name_err'])){
                if($this->subZoneModel->updateSubZone($data)){
                    flash('sub_zone_message', 'Sub Zone Updated');
                    redirect('sub_zones');
                } else {
                    die('Something went wrong');
                }
            } else {
                $zones = $this->zoneModel->getZones();
                $data['zones'] = $zones;
                $this->view('sub_zones/edit', $data);
            }

        } else {
            $subZone = $this->subZoneModel->getSubZoneById($id);

            if(!$subZone){
                redirect('sub_zones');
            }
            $zones = $this->zoneModel->getZones();

            $data = [
                'id' => $id,
                'zones' => $zones,
                'zone_id' => $subZone->zone_id,
                'name' => $subZone->name
            ];
    
            $this->view('sub_zones/edit', $data);
        }
    }

    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->subZoneModel->deleteSubZone($id)){
                flash('sub_zone_message', 'Sub Zone Removed');
                redirect('sub_zones');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('sub_zones');
        }
    }
}