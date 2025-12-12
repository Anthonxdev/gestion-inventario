<?php
/**
 * Modelo Producto
 * Gestión de productos e insumos
 */

require_once __DIR__ . '/Model.php';

class Producto extends Model {
    protected $table = 'productos';
    
    /**
     * Obtener productos con información relacionada
     * @param bool $soloActivos
     * @return array
     */
    public function getAllWithRelations($soloActivos = true) {
        $sql = "SELECT 
                    p.*,
                    c.nombre as categoria_nombre,
                    pr.nombre as proveedor_nombre,
                    sa.stock_disponible
                FROM {$this->table} p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN proveedores pr ON p.proveedor_id = pr.id
                LEFT JOIN stock_actual sa ON p.id = sa.producto_id";
        
        if ($soloActivos) {
            $sql .= " WHERE p.activo = 1";
        }
        
        $sql .= " ORDER BY p.nombre ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener producto con stock actual
     * @param int $id
     * @return array|false
     */
    public function getWithStock($id) {
        $sql = "SELECT 
                    p.*,
                    c.nombre as categoria_nombre,
                    pr.nombre as proveedor_nombre,
                    sa.stock_disponible
                FROM {$this->table} p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN proveedores pr ON p.proveedor_id = pr.id
                LEFT JOIN stock_actual sa ON p.id = sa.producto_id
                WHERE p.id = :id
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Obtener stock actual de un producto
     * @param int $productoId
     * @return float
     */
    public function getStockActual($productoId) {
        $sql = "SELECT COALESCE(SUM(cantidad), 0) as stock 
                FROM movimientos 
                WHERE producto_id = :producto_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return (float)$result['stock'];
    }
    
    /**
     * Obtener productos con stock bajo
     * @return array
     */
    public function getStockBajo() {
        $sql = "SELECT 
                    p.*,
                    sa.stock_disponible,
                    c.nombre as categoria_nombre
                FROM {$this->table} p
                INNER JOIN stock_actual sa ON p.id = sa.producto_id
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.activo = 1 
                  AND sa.stock_disponible <= p.stock_minimo
                ORDER BY sa.stock_disponible ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener productos por caducar
     * @param int $dias Días de anticipación
     * @return array
     */
    public function getPorCaducar($dias = 7) {
        $sql = "SELECT 
                    p.*,
                    sa.stock_disponible,
                    DATEDIFF(p.fecha_caducidad, CURDATE()) as dias_restantes
                FROM {$this->table} p
                INNER JOIN stock_actual sa ON p.id = sa.producto_id
                WHERE p.activo = 1
                  AND p.fecha_caducidad IS NOT NULL
                  AND p.fecha_caducidad BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :dias DAY)
                  AND sa.stock_disponible > 0
                ORDER BY p.fecha_caducidad ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':dias', $dias, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar productos
     * @param string $termino
     * @return array
     */
    public function buscar($termino) {
        $sql = "SELECT 
                    p.*,
                    c.nombre as categoria_nombre,
                    sa.stock_disponible
                FROM {$this->table} p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN stock_actual sa ON p.id = sa.producto_id
                WHERE p.activo = 1 
                  AND (p.nombre LIKE :termino OR c.nombre LIKE :termino)
                ORDER BY p.nombre ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':termino', "%$termino%");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener valor total del inventario
     * @return float
     */
    public function getValorTotal() {
        $sql = "SELECT SUM(sa.stock_disponible * p.costo_unitario) as valor_total
                FROM {$this->table} p
                INNER JOIN stock_actual sa ON p.id = sa.producto_id
                WHERE p.activo = 1";
        
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return (float)$result['valor_total'];
    }
}

