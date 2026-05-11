<?php

class DocenteSchema {
    
    // Método para validar la creación de un docente nuevo
    public static function validateCreate(array $data): array {
        $errors = [];
        $requiredFields = [
            'nombre', 'apaterno', 'amaterno', 'direccion', 'telefono', 'ciudad', 'estado', 'usuario', 'password'
        ];

        // Validar que los campos obligatorios existan y no estén vacíos
        foreach($requiredFields as $field) {
            if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
                $errors[$field] = "El campo {$field} es obligatorio.";
            }
        }

        self::validateCommonFields($data, $errors);

        return $errors;
    }

    // Método para validar la actualización de un docente existente
    public static function validateUpdate(array $data): array {
        $errors = [];

        // En la actualización, los campos son opcionales, pero si se envían, validamos su formato
        self::validateCommonFields($data, $errors);

        return $errors;
    }

    // Validaciones compartidas entre Create y Update
    private static function validateCommonFields(array $data, array &$errors): void {
        if(isset($data['telefono']) && strlen(trim((string)$data['telefono'])) < 10) {
            $errors['telefono'] = "El telefono debe tener al menos 10 caracteres.";
        }

        if(isset($data['usuario']) && strlen(trim((string)$data['usuario'])) < 4) {
            $errors['usuario'] = "El usuario debe tener al menos 4 caracteres.";
        }

        if(isset($data['password']) && strlen((string)$data['password']) < 6) {
            $errors['password'] = "El password debe tener al menos 6 caracteres.";
        }

        if(isset($data['activo']) && !is_bool($data['activo'])) {
            $errors['activo'] = "El campo activo debe ser un valor booleano.";
        }
    }
}

?>