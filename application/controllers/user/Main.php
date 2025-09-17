 <?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("User_model");

        // Check if the user is authenticated
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "login");
        }
    }

    public function index() {       
        // Get all users
        $data = array("data" => $this->User_model->getUsers()); 

        // Load views
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('user/main', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/user');
    }
    
    public function delete($id) {
        // Verificar si el usuario tiene el rol de "Administrador"
        if ($this->session->userdata('rol') !== 'Administrador') {
            // Establecer un mensaje flash para acceso no autorizado
            $this->session->set_flashdata('error', 'Solo un administrador puede eliminar usuarios.');
            redirect(base_url() . "usuarios");
            return; // Detener la ejecución si no está autorizado
        }

        // Proceder con la eliminación si está autorizado
        $resp = $this->User_model->delete($id);
        
        // Establecer un mensaje flash basado en la respuesta de la eliminación
        $this->session->set_flashdata($resp[0], $resp[1]);
        
        // Redirigir al listado de usuarios
        redirect(base_url() . "usuarios");
    }

    public function getData() {
        // Implementar cualquier lógica necesaria aquí, o eliminar si no es requerido
        echo json_encode([]); // Respuesta de ejemplo
    }

}
