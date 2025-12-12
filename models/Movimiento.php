<?php
/**
 * Modelo Movimiento
 * Gestión de movimientos de inventario (entradas y salidas)
 * CRÍTICO: El stock se calcula ÚNICAMENTE desde esta tabla
 */

require_once __DIR__ . '/Model.php';

class Movimiento extends Model {
    protected $table = 'movimientos';
    
    /**
     * Registrar un movimiento de inventario
     * Usa procedimiento almacenado para validar stock
     * @param array $data
     * @return bool
     * @throws Exception
     */
    public function registrar($data) {
        try {
            $this->db->beginTransaction();
            
            // Validar datos requeridos
            $required = ['producto_id', 'tipo', 'cantidad', 'motivo', 'usuario_id'];
            foreach ($required as $field) {
                if (!isset($data[$field])) {
                    throw new Exception("Campo requerido: $field");
                }
            }
            
            // Llamar al procedimiento almacenado
            $sql = "CALL registrar_movimiento(
                :producto_id,
                :tipo,
                :cantidad,
                :costo_unitario,
                :motivo,
                :usuario_id,
                :platillo_id
            )";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':producto_id', $data['producto_id'], PDO::PARAM_INT);
            $stmt->bindValue(':tipo', $data['tipo']);
            $stmt->bindValue(':cantidad', $data['cantidad']);
            $stmt->bindValue(':costo_unitario', $data['costo_unitario'] ?? 0);
            $stmt->bindValue(':motivo', $data['motivo']);
            $stmt->bindValue(':usuario_id', $data['usuario_id'], PDO::PARAM_INT);
            $stmt->bindValue(':platillo_id', $data['platillo_id'] ?? null, PDO::PARAM_INT);
            
            $stmt->execute();
            $this->db->commit();
            
            return true;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            
            // Capturar error de stock insuficiente
            if (strpos($e->getMessage(), 'Stock insuficiente') !== false) {
                throw new Exception('Stock insuficiente para realizar esta operación');
            }
            
            throw new Exception('Error al registrar movimiento: ' . $e->getMessage());
        }
    }
    
    /**
     * Obtener movimientos con información relacionada
     * @param array $filtros
     * @param int $limit
     * @return array
     */
    public function getAllWithRelations($filtros = [], $limit = 100) {
        $sql = "SELECT 
                    m.*,
                    p.nombre as producto_nombre,
                    p.unidad_medida,
                    u.nombre as usuario_nombre,
                    pl.nombre as platillo_nombre
                FROM {$this->table} m
                INNER JOIN productos p ON m.producto_id = p.id
                INNER JOIN usuarios u ON m.usuario_id = u.id
                LEFT JOIN platillos pl ON m.platillo_id = pl.id
                WHERE 1=1";
        
        $params = [];
        
        // Filtros opcionales
        if (!empty($filtros['producto_id'])) {
            $sql .= " AND m.producto_id = :producto_id";
            $params[':producto_id'] = $filtros['producto_id'];
        }
        
        if (!empty($filtros['tipo'])) {
            $sql .= " AND m.tipo = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }
        
        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND DATE(m.fecha) >= :fecha_desde";
            $params[':fecha_desde'] = $filtros['fecha_desde'];
        }
        
        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND DATE(m.fecha) <= :fecha_hasta";
            $params[':fecha_hasta'] = $filtros['fecha_hasta'];
        }
        
        $sql .= " ORDER BY m.fecha DESC, m.id DESC LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener resumen de movimientos por tipo
     * @param string $fechaDesde
     * @param string $fechaHasta
     * @return array
     */
    public function getResumenPorTipo($fechaDesde, $fechaHasta) {
        $sql = "SELECT 
                    tipo,
                    COUNT(*) as total_movimientos,
                    SUM(ABS(cantidad)) as cantidad_total
                FROM {$this->table}
                WHERE DATE(fecha) BETWEEN :fecha_desde AND :fecha_hasta
                GROUP BY tipo
                ORDER BY tipo";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':fecha_desde', $fechaDesde);
        $stmt->bindValue(':fecha_hasta', $fechaHasta);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener productos más consumidos
     * @param string $fechaDesde
     * @param string $fechaHasta
     * @param int $limit
     * @return array
     */
    public function getProductosMasConsumidos($fechaDesde, $fechaHasta, $limit = 10) {
        $sql = "SELECT 
                    p.id,
                    p.nombre,
                    p.unidad_medida,
                    SUM(ABS(m.cantidad)) as cantidad_consumida,
                    COUNT(*) as num_movimientos
                FROM {$this->table} m
                INNER JOIN productos p ON m.producto_id = p.id
                WHERE DATE(m.fecha) BETWEEN :fecha_desde AND :fecha_hasta
                  AND m.tipo IN ('salida_consumo', 'salida_venta')
                GROUP BY p.id, p.nombre, p.unidad_medida
                ORDER BY cantidad_consumida DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':fecha_desde', $fechaDesde);
        $stmt->bindValue(':fecha_hasta', $fechaHasta);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}

