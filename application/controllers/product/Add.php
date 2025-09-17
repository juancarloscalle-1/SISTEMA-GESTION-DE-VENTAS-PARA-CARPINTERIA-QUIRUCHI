<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("Product_model");
        $this->load->model("Category_model");

        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }
    }

    public function index(){
        $id = $this->Product_model->getId();
        $this->session->set_userdata('idProduct', $id);

        $data['categories'] = $this->Category_model->getCategorys(); // Obtener categorías
        $data['marcas'] = $this->Marca_model->getMarcas(); // Obtener marcas

        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('product/add', $data); // Pasar datos a la vista
        $this->load->view('layout/footer');
        $this->load->view('layout/js/product');
    }

    public function save(){
        $barcode = $this->input->post("barcode");
        $name = $this->input->post("name");
        $description = $this->input->post("description");
        $price = $this->input->post("price");
        $stock = $this->input->post("stock");
        $categoryId = $this->input->post("categoryId");
        $brandId = $this->input->post("brandId"); // Obtener id de marca
        $id = $this->session->userdata("idProduct");
        $picture = "img" . $id . ".png";

        // Validaciones del formulario
        $this->form_validation->set_rules("barcode", "Código de IMEI", "trim|regex_match[/^[A-Z0-9_-]*$/]|max_length[25]|is_unique[producto.imei]");
        $this->form_validation->set_rules("description", "Descripción", "required");
        $this->form_validation->set_rules("price", "Precio", "required|numeric");
        $this->form_validation->set_rules("stock", "Stock", "required|numeric");
        $this->form_validation->set_rules("categoryId", "Categoria", "required");
        $this->form_validation->set_rules("brandId", "Marca", "required");


        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nombre' => $name,
                'descripcion' => $description,
                'precio' => $price,
                'stock' => $stock,
                'imagen' => $picture,
                'idCategoria' => $categoryId,
                'idMarca' => $brandId,
                'idUsuario' => $this->session->userdata('id') // Capturar el ID del usuario que crea la categoría
            );

            $this->Product_model->save($data);

            $this->session->set_flashdata("success", "Se guardó correctamente!");
            redirect(base_url() . "productos");
        } else {
            $data['categories'] = $this->Category_model->getCategorys();
            
            $this->load->view('layout/head');
            $this->load->view('layout/sidenav');
            $this->load->view('layout/topnav');
            $this->load->view('product/add', $data);
            $this->load->view('layout/footer');
            $this->load->view('layout/js/product');
        }
    }

	public function upload(){
        
        $id    = $this->session->userdata("idProduct");
		$picture ="img".$id.".png";

		$config['upload_path'] 		 = './assets/img/product';
		$config['allowed_types'] = 'jpg|png';
		$config['overwrite']   = true;
		$config['file_name']  = $picture;

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('picture')) {

			$resp= array('type' => "error", 'message' => substr($this->upload->display_errors(), 3, -4));

		} else {
            $this->upload->data();
			$resp= array('type' => "success", 'message' => "La imagen se subió correctamente");
		}

		echo json_encode($resp);
	}
}
