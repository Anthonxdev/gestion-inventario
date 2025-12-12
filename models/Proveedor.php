<?php
/**
 * Modelo Proveedor
 * Gestión de proveedores
 */

require_once __DIR__ . '/Model.php';

class Proveedor extends Model {
    protected $table = 'proveedores';
    
    /**
     * Obtener proveedores activos
     * @return array
     */
    public function getActivos() {
        return $this->getAll(['activo' => 1], 'nombre ASC');
    }
}

