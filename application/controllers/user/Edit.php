<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Edit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("User_model");
        $this->load->library('form_validation');
        if (!$this->session->userdata("login")) {
            redirect('login');
        }
    }

    public function index($id) {   
        // Verificar si el usuario tiene el rol de "Administrador"
        if ($this->session->userdata("rol") !== "Administrador") {
            $this->session->set_flashdata('error', 'Solo un administrador puede editar usuarios.');
            redirect('usuarios');
            return;
        }

        // Obtener datos del usuario
        $data = $this->User_model->getUser($id); 
        if (!$data) {
            show_404(); // Mostrar una página 404 si el usuario no se encuentra
            return;
        }

        // Convertir el objeto a array antes de pasar a la vista
        $data = (array) $data;

        // Mensajes de depuración
        log_message('debug', 'Datos del usuario: ' . print_r($data, true));
        
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('user/edit', $data); // Pasar el array de datos a la vista
        $this->load->view('layout/footer');
        $this->load->view('layout/js/user');
    }

    public function update($id) {
        // Verificar si el usuario tiene el rol de "Administrador"
        if ($this->session->userdata("rol") !== "Administrador") {
            $this->session->set_flashdata('error', 'Solo un administrador puede editar usuarios.');
            redirect('usuarios');
            return;
        }

        // Cargar datos del formulario
        $name = $this->input->post("name");
        $firstSurname = $this->input->post("firstSurname");
        $secondSurname = $this->input->post("secondSurname");
        $email = $this->input->post("email");
        $phoneNumber = $this->input->post("phoneNumber");
        $rol = $this->input->post("rolId"); // Recibir el rol del formulario

        // Obtener datos actuales del usuario
        $current_user = $this->User_model->getUser($id);
        if (!$current_user) {
            show_404(); // Mostrar una página 404 si el usuario no se encuentra
        }

        // Validar si el email ha cambiado
        $validate_email = ($email != $current_user->email) ? "|is_unique[usuario.email]" : "";

        // Configurar reglas de validación 
        $this->form_validation->set_rules("name", "Nombre", "required|regex_match[/^[a-zA-Z\s]+$/]|min_length[3]");
        $this->form_validation->set_rules("firstSurname", "Primer Apellido", "required|regex_match[/^[a-zA-Z\s]+$/]|min_length[2]");
        $this->form_validation->set_rules("secondSurname", "Segundo Apellido", "required|regex_match[/^[a-zA-Z\s]+$/]|min_length[2]");
        $this->form_validation->set_rules("email", "Email", "required|valid_email" . $validate_email);
        $this->form_validation->set_rules("phoneNumber", "Número de celular", "required|numeric");
        $this->form_validation->set_rules("rolId", "Rol", "required"); // Validar que el rol esté seleccionado

        if ($this->form_validation->run() == TRUE) {
            // Datos a actualizar
            $update_data = array(
                'nombre' => $name,
                'primerApellido' => $firstSurname,
                'segundoApellido' => $secondSurname,
                'email' => $email,
                'telefono' => $phoneNumber,
                'rol' => $rol, // Actualizar el rol
                'fechaModificacion' => date("Y-m-d H:i:s")
            );

            // Actualizar usuario
            if ($this->User_model->update($update_data, $id)) {
                $this->session->set_flashdata("success", "Se modificó correctamente!");
            } else {
                $this->session->set_flashdata("error", "No se pudo modificar el usuario.");
            }
            redirect('usuarios');
        } else {
            // Si la validación falla, vuelve a mostrar la vista de edición con los errores
            $this->index($id); // Reenviar al método index para mostrar el formulario con errores
        }
    }
}
?>
