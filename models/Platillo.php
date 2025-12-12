<?php
/**
 * Modelo Platillo
 * Gestión de platillos y recetas
 */

require_once __DIR__ . '/Model.php';

class Platillo extends Model {
    protected $table = 'platillos';
    
    /**
     * Obtener platillos activos
     * @return array
     */
    public function getActivos() {
        return $this->getAll(['activo' => 1], 'nombre ASC');
    }
    
    /**
     * Obtener platillo con ingredientes
     * @param int $id
     * @return array|false
     */
    public function getWithIngredientes($id) {
        $platillo = $this->getById($id);
        
        if (!$platillo) {
            return false;
        }
        
        // Obtener ingredientes
        $sql = "SELECT 
                    rd.*,
                    p.nombre as producto_nombre,
                    p.unidad_medida,
                    sa.stock_disponible
                FROM receta_detalle rd
                INNER JOIN productos p ON rd.producto_id = p.id
                LEFT JOIN stock_actual sa ON p.id = sa.producto_id
                WHERE rd.platillo_id = :platillo_id
                ORDER BY p.nombre";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':platillo_id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $platillo['ingredientes'] = $stmt->fetchAll();
        
        return $platillo;
    }
    
    /**
     * Agregar ingrediente a receta
     * @param int $platilloId
     * @param int $productoId
     * @param float $cantidad
     * @param string $unidad
     * @return bool
     */
    public function agregarIngrediente($platilloId, $productoId, $cantidad, $unidad) {
        $sql = "INSERT INTO receta_detalle (platillo_id, producto_id, cantidad_necesaria, unidad)
                VALUES (:platillo_id, :producto_id, :cantidad, :unidad)
                ON DUPLICATE KEY UPDATE 
                    cantidad_necesaria = :cantidad,
                    unidad = :unidad";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':platillo_id', $platilloId, PDO::PARAM_INT);
        $stmt->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
        $stmt->bindValue(':cantidad', $cantidad);
        $stmt->bindValue(':unidad', $unidad);
        
        return $stmt->execute();
    }
    
    /**
     * Eliminar ingrediente de receta
     * @param int $platilloId
     * @param int $productoId
     * @return bool
     */
    public function eliminarIngrediente($platilloId, $productoId) {
        $sql = "DELETE FROM receta_detalle 
                WHERE platillo_id = :platillo_id AND producto_id = :producto_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':platillo_id', $platilloId, PDO::PARAM_INT);
        $stmt->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Verificar si hay stock suficiente para preparar el platillo
     * @param int $platilloId
     * @param int $porciones
     * @return array ['disponible' => bool, 'faltantes' => array]
     */
    public function verificarStock($platilloId, $porciones = 1) {
        $sql = "SELECT 
                    rd.producto_id,
                    p.nombre as producto_nombre,
                    rd.cantidad_necesaria,
                    rd.unidad,
                    COALESCE(sa.stock_disponible, 0) as stock_disponible,
                    (rd.cantidad_necesaria * :porciones) as cantidad_requerida
                FROM receta_detalle rd
                INNER JOIN productos p ON rd.producto_id = p.id
                LEFT JOIN stock_actual sa ON p.id = sa.producto_id
                WHERE rd.platillo_id = :platillo_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':platillo_id', $platilloId, PDO::PARAM_INT);
        $stmt->bindValue(':porciones', $porciones);
        $stmt->execute();
        
        $ingredientes = $stmt->fetchAll();
        $faltantes = [];
        $disponible = true;
        
        foreach ($ingredientes as $ing) {
            if ($ing['stock_disponible'] < $ing['cantidad_requerida']) {
                $disponible = false;
                $faltantes[] = [
                    'producto' => $ing['producto_nombre'],
                    'requerido' => $ing['cantidad_requerida'],
                    'disponible' => $ing['stock_disponible'],
                    'faltante' => $ing['cantidad_requerida'] - $ing['stock_disponible'],
                    'unidad' => $ing['unidad']
                ];
            }
        }
        
        return [
            'disponible' => $disponible,
            'faltantes' => $faltantes
        ];
    }
    
    /**
     * Vender platillo (descuenta ingredientes automáticamente)
     * @param int $platilloId
     * @param int $porciones
     * @param int $usuarioId
     * @return bool
     * @throws Exception
     */
    public function vender($platilloId, $porciones, $usuarioId) {
        try {
            // Llamar al procedimiento almacenado
            $sql = "CALL vender_platillo(:platillo_id, :porciones, :usuario_id)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':platillo_id', $platilloId, PDO::PARAM_INT);
            $stmt->bindValue(':porciones', $porciones, PDO::PARAM_INT);
            $stmt->bindValue(':usuario_id', $usuarioId, PDO::PARAM_INT);
            
            $stmt->execute();
            return true;
            
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Stock insuficiente') !== false) {
                throw new Exception('Stock insuficiente de: ' . 
                    substr($e->getMessage(), strpos($e->getMessage(), ':') + 2));
            }
            throw new Exception('Error al vender platillo: ' . $e->getMessage());
        }
    }
}

