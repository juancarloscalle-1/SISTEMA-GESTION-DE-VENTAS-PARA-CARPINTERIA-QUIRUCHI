<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    // Método para guardar una nueva categoría
    public function save($data) {
        $data['idUsuario'] = $this->session->userdata('id'); // Captura el ID del usuario que crea la categoría
        return $this->db->insert("categoria", $data);
    }

    // Método para actualizar una categoría existente
    public function update($data, $id) {
        // Asegúrate de que el campo idUsuario se actualice con el ID del usuario actual
        $data['idUsuario'] = $this->session->userdata('id'); // Captura el ID del usuario que actualiza
        $this->db->where("id", $id);
        return $this->db->update("categoria", $data);
    }

    // Método para obtener una categoría por su ID
    public function getCategory($id) {
        $this->db->select("c.*");
        $this->db->from("categoria c");
        $this->db->where("c.id", $id);
        $result = $this->db->get();
        return $result->row();
    }

    // Método para obtener todas las categorías activas
    public function getCategorys() {
        $this->db->select("c.*");
        $this->db->from("categoria c");
        $this->db->where("c.estado", 1); // Solo categorías activas
        $results = $this->db->get();
        return $results->result();
    }
    // Método para eliminar una categoría lógicamente
    public function delete($id) {
        // Actualiza el estado a 0 para realizar la eliminación lógica
        $data = array(
            'estado' => 0,
            'idUsuario' => $this->session->userdata('id') // Captura el ID del usuario que elimina
        );

        // Ejecuta la actualización de estado
        $this->db->where("id", $id);
        
        if ($this->db->update("categoria", $data)) {
            return array("success", "Se eliminó correctamente!");
        } else {
            return array("error", "No se pudo eliminar . Inténtelo de nuevo.");
        }
    } 
}
?>
