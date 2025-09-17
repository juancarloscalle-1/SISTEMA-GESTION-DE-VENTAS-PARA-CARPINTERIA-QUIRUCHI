<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Sale_model");
        // Check if the user is logged in
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "login");
        }
        setlocale(LC_ALL, "es_ES@euro", "es_ES", "esp"); // Set locale for Spanish (Spain)
    }

    public function index() {       
        // Retrieve all sales from the database
        $data = array("data" => $this->Sale_model->getSales()); 

        // Load views
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('sale/main', $data); // Pass the sales data to the view
        $this->load->view('layout/footer');
        $this->load->view('layout/js/sale'); // Load necessary JavaScript for this page
    }
    
    public function getData() {
        $nombre = $this->input->post("name", true); // Get product name from POST data with XSS filtering
        $resp = $this->Sale_model->getProducts($nombre); // Retrieve products matching the name
        echo json_encode($resp); // Return response in JSON format
    }

    public function voucherData() {
        $nombre = $this->input->post("name", true); // Get voucher name from POST data with XSS filtering
        $resp = $this->Sale_model->getVoucher($nombre); // Retrieve voucher data
        echo json_encode($resp); // Return response in JSON format
    }

    public function ver() {
        $idSale = $this->Sale_model->getUltimo(); // Get the latest sale ID
        echo json_encode($idSale); // Return the ID in JSON format for consistent API behavior
    }
    public function delete($id) {
        // Verificar si el usuario actual es administrador
        if ($this->session->userdata('rol') !== 'Administrador') {
            // Configurar un mensaje de error en caso de que no sea administrador
            $this->session->set_flashdata('error', 'No tienes permiso para anular ventas.');
            redirect(base_url() . "ventas"); // Redirigir a la lista de ventas u otra página
            return;
        }
    
        // Si es administrador, proceder con la anulación de la venta
        $resp = $this->Sale_model->delete($id);
        $this->session->set_flashdata($resp[0], $resp[1]);
        redirect(base_url() . "ventas");
    }
    
}
