<?php
/**
 * Modelo Usuario
 * Gestión de usuarios y autenticación
 */

require_once __DIR__ . '/Model.php';

class Usuario extends Model {
    protected $table = 'usuarios';
    
    /**
     * Autenticar usuario
     * @param string $email
     * @param string $password
     * @return array|false Datos del usuario o false
     */
    public function authenticate($email, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email AND activo = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($password, $usuario['password'])) {
            // No retornar el password
            unset($usuario['password']);
            return $usuario;
        }
        
        return false;
    }
    
    /**
     * Crear usuario con password hasheado
     * @param array $data
     * @return int
     */
    public function create($data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        return parent::create($data);
    }
    
    /**
     * Actualizar usuario
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        // Si se actualiza el password, hashearlo
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            // Si el password está vacío, no actualizarlo
            unset($data['password']);
        }
        
        return parent::update($id, $data);
    }
    
    /**
     * Verificar si el email ya existe
     * @param string $email
     * @param int $excludeId ID a excluir (para edición)
     * @return bool
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE email = :email";
        
        if ($excludeId) {
            $sql .= " AND id != :id";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $email);
        
        if ($excludeId) {
            $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result['total'] > 0;
    }
    
    /**
     * Obtener usuarios activos por rol
     * @param string $rol
     * @return array
     */
    public function getByRol($rol) {
        return $this->getAll(['rol' => $rol, 'activo' => 1], 'nombre ASC');
    }
}

