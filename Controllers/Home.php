<?php
class Home extends Controller{
    public function __construct()
    {
        parent::__construct();
    }

    public function index(){
        //$data = $this->model->getUsuarios();
        //echo json_encode($data);
        $this->views->getView($this,"index");
    }

}