<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Edit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Product_model");
        $this->load->model("Category_model");

        // Redireccionar al login si no está logueado
        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }

        // Comprobar rol de usuario para permisos
        if ($this->session->userdata("rol") == 2) { 
            $this->session->set_flashdata("error", "No tiene permisos para editar productos");
            redirect(base_url()."productos");
        }
    }

    public function index($id) {   
        // Obtener los datos del producto
        $product = $this->Product_model->getProduct($id);
        
        // Comprobar si el producto existe
        if (!$product) {
            $this->session->set_flashdata("error", "Producto no encontrado");
            redirect(base_url()."productos");
        }

        // Guardar el ID del producto en la sesión
        $this->session->set_userdata('idProduct', $id);

        // Obtener datos adicionales para categorías y marcas
// En el controlador, asegúrate de pasar el ID de la categoría y la marca seleccionada:
$data = [
    'product' => $product,
    'categories' => $this->Category_model->getCategorys(),
    'selectedCategoryId' => $product->idCategoria, // ID de la categoría seleccionada
    'selectedBrandId' => $product->idMarca, // ID de la marca seleccionada
];


        // Cargar las vistas
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('product/edit', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/product');
    }
    
    public function update($id) {
        
        date_default_timezone_set('America/La_Paz'); // Establecer zona horaria  
        // Recuperar datos de entrada
        $barcode = $this->input->post("barcode");
        $name = $this->input->post("name");
        $description = $this->input->post("description");
        $price = $this->input->post("price");
        $stock = $this->input->post("stock");
        $categoryId = $this->input->post("categoryId");
        $brandId = $this->input->post("brandId"); 

        $existingProduct = $this->Product_model->getProduct($id); 
        
        if (!$existingProduct) {
            $this->session->set_flashdata("error", "Producto no encontrado");
            redirect(base_url()."productos");
        }

        $validateBarcode = $barcode !== $existingProduct->imei ? "|is_unique[producto.imei]" : ""; 
        
    
        $this->form_validation->set_rules("name", "Nombre", "required");
        $this->form_validation->set_rules("description", "Descripción", "required");
        $this->form_validation->set_rules("price", "Precio", "required|numeric"); 
        $this->form_validation->set_rules("stock", "Stock", "required|numeric");
        $this->form_validation->set_rules("categoryId", "Categoría", "required");

        if ($this->form_validation->run() === TRUE) {

            $data = [
                'nombre' => $name,
                'descripcion' => $description,
                'precio' => $price,
                'stock' => $stock,
                'idCategoria' => $categoryId,
                'fechaModificacion' => date("Y-m-d H:i:s"),
                'idUsuario' => $this->session->userdata('idUsuario') // Asigna el idUsuario actual
            ];

            // Actualizar datos del producto en la base de datos
            $this->Product_model->update($data, $id);
            $this->session->set_flashdata("success", "Se modificó correctamente!");
            redirect(base_url()."productos");
        } else {
            // Cargar el formulario nuevamente con mensajes de error
            $this->index($id);
        }
    }
}
?>
