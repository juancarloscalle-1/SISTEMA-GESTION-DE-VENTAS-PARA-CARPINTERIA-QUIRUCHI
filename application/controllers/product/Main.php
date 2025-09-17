<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("Product_model");
        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }
    }

    public function index()
    {       
        $data = array("data" => $this->Product_model->getProducts()); 

        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('product/main', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/product');
    }

    public function delete($id){
        // Verificar si el usuario tiene el rol de "Administrador"
        if ($this->session->userdata('rol') !== 'Administrador') {
            // Establecer un mensaje flash para acceso no autorizado
            $this->session->set_flashdata('error', 'Solo un Administrador puede eliminar productos.');
            redirect(base_url()."productos");
            return; // Detener la ejecución si no está autorizado
        }

        // Proceder con la eliminación si está autorizado
        $resp = $this->Product_model->delete($id);
        $this->session->set_flashdata($resp[0], $resp[1]);
        redirect(base_url()."productos");
    }

    public function getData() {
        $data = array(
            'categorys' => $this->Product_model->getCategorys(),
        );

        echo json_encode($data);
    }
}
?>
