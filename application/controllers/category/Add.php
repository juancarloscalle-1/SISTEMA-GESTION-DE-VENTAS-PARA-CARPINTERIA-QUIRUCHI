<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("Category_model");
        // Verificar si el usuario está autenticado
        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }
    }

    public function index()
    {   
        // Cargar vistas para el formulario de agregar categoría
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('category/add');
        $this->load->view('layout/footer');
        $this->load->view('layout/js/category');
    }
    
    public function save(){
        // Obtener datos del formulario
        $name = $this->input->post("name");
        $description = $this->input->post("description");

        // Configurar reglas de validación del formulario
        $this->form_validation->set_rules("name", "Nombre", "required|is_unique[categoria.nombre]|regex_match[/^[a-zA-Z0-9\s]+$/]");
        $this->form_validation->set_rules("description", "Descripción", "required|regex_match[/^[a-zA-Z0-9\s]+$/]");

        if ($this->form_validation->run() == TRUE) {
            // Preparar datos para guardar
            $data = array(
                'nombre' => $name,
                'descripcion' => $description,
                'idUsuario' => $this->session->userdata('id') // Capturar el ID del usuario que crea la categoría
            );

            // Llamar al modelo para guardar la categoría
            $this->Category_model->save($data);

            // Establecer mensaje de éxito y redirigir
            $this->session->set_flashdata("success", "Se guardó correctamente!");
            redirect(base_url()."categorias");
        } else {
            // Cargar vistas de nuevo si hay errores de validación
            $this->load->view('layout/head');
            $this->load->view('layout/sidenav');
            $this->load->view('layout/topnav');
            $this->load->view('category/add');
            $this->load->view('layout/footer');
            $this->load->view('layout/js/category');
        }
    }
}
?>
