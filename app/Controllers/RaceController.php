<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RaceModel;
class RaceController extends BaseController
{
    public function _construct(){
        parent::_construct();
        $this->load->model('RaceModel');
        $this->load->library('session');
    }
public function index(): string
    {
        $model = new RaceModel();
        $data['participants'] = $model->findAll();
        return view('race', $data);
    }

    public function save_times(){
        $userId = $this->input->post('user_id');
        $time = $this->input->post('time');

        if($userId && $time){
            $data=[
            'user_id'=>$userId,
            'time'=>$time,
            'create at'=>date('y-m-d h:i:s')
            ];
            $this->RaceModel->insert_time($data);
            echo json_encode(['status'=>'success']);  
        }
    }

/*public function logTime() {
        $model = new RaceModel();
        $data = $this->request->getJSON();
        
        // Logika menyimpan waktu start/end berdasarkan lane
        // ... simpan ke database ...
        
        return $this->respondCreated(['status' => 'success']);
    }
        */
}
