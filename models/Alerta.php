<?php
/**
 * Modelo Alerta
 * Gestión de alertas del sistema
 */

require_once __DIR__ . '/Model.php';

class Alerta extends Model {
    protected $table = 'alertas';
    
    /**
     * Obtener alertas no leídas
     * @param int $limit
     * @return array
     */
    public function getNoLeidas($limit = 50) {
        $sql = "SELECT 
                    a.*,
                    p.nombre as producto_nombre
                FROM {$this->table} a
                INNER JOIN productos p ON a.producto_id = p.id
                WHERE a.leida = 0
                ORDER BY a.created_at DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Marcar alerta como leída
     * @param int $id
     * @return bool
     */
    public function marcarLeida($id) {
        return $this->update($id, ['leida' => 1]);
    }
    
    /**
     * Marcar todas las alertas como leídas
     * @return bool
     */
    public function marcarTodasLeidas() {
        $sql = "UPDATE {$this->table} SET leida = 1 WHERE leida = 0";
        return $this->db->exec($sql);
    }
    
    /**
     * Contar alertas no leídas
     * @return int
     */
    public function contarNoLeidas() {
        return $this->count(['leida' => 0]);
    }
    
    /**
     * Obtener alertas por tipo
     * @param string $tipo
     * @param bool $soloNoLeidas
     * @return array
     */
    public function getPorTipo($tipo, $soloNoLeidas = true) {
        $sql = "SELECT 
                    a.*,
                    p.nombre as producto_nombre
                FROM {$this->table} a
                INNER JOIN productos p ON a.producto_id = p.id
                WHERE a.tipo = :tipo";
        
        if ($soloNoLeidas) {
            $sql .= " AND a.leida = 0";
        }
        
        $sql .= " ORDER BY a.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':tipo', $tipo);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}

