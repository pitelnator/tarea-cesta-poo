<?php
declare(strict_types=1);

class Usuario {
    private string $email;
    // en este ejercicio la contraseña la comprobamos fuera o por AuthService
    public function __construct(string $email) {
        $this->email = $email;
    }
    public function getEmail(): string { 
        return $this->email; 
    }
}
