<?php
/**
 * Modelo Categoria
 * Gestión de categorías de productos
 */

require_once __DIR__ . '/Model.php';

class Categoria extends Model {
    protected $table = 'categorias';
    
    /**
     * Obtener categorías activas
     * @return array
     */
    public function getActivas() {
        return $this->getAll(['activo' => 1], 'nombre ASC');
    }
    
    /**
     * Obtener categoría con conteo de productos
     * @param int $id
     * @return array|false
     */
    public function getWithProductCount($id) {
        $sql = "SELECT 
                    c.*,
                    COUNT(p.id) as total_productos
                FROM {$this->table} c
                LEFT JOIN productos p ON c.id = p.categoria_id AND p.activo = 1
                WHERE c.id = :id
                GROUP BY c.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}

