<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/CoreDB.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/User.php';

class UserDAO {
    private mysqli $conn;

    public function __construct() {
        $this->conn = CoreDB::getConnection();
    }

    // Guardar un usuario (insertar si es nuevo, actualizar si existe)
    public function save(User $user): bool {
        if ($user->getId() === 0) {
            // Insertar nuevo usuario
            $stmt = $this->conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $username = $user->getUsername();
            $email = $user->getEmail();
            $passwordHash = password_hash($user->getPassword(), PASSWORD_DEFAULT); // Hashear la contraseña
            $stmt->bind_param("sss", $username, $email, $passwordHash);
        } else {
            // Actualizar usuario existente
            $stmt = $this->conn->prepare("UPDATE users SET username = ?, email = ?, password_hash = ? WHERE id = ?");
            $username = $user->getUsername();
            $email = $user->getEmail();
            $passwordHash = password_hash($user->getPassword(), PASSWORD_DEFAULT); // Hashear la contraseña
            $id = $user->getId();
            $stmt->bind_param("sssi", $username, $email, $passwordHash, $id);
        }
        $result = $stmt->execute();
        if ($result && $user->getId() === 0) {
            $user->setId($this->conn->insert_id);
        }
        $stmt->close();
        return $result;
    }

    // Leer usuario por ID
    public function findById(int $id): ?User {
        $stmt = $this->conn->prepare("SELECT id, username, email, password_hash FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $user = new User($row['id'], $row['username'], $row['email'], $row['password_hash']);
            $stmt->close();
            return $user;
        }
        $stmt->close();
        return null;
    }

    // Leer usuario por username
    public function findByUsername(string $username): ?User {
        $stmt = $this->conn->prepare("SELECT id, username, email, password_hash FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $user = new User($row['id'], $row['username'], $row['email'], $row['password_hash']);
            $stmt->close();
            return $user;
        }
        $stmt->close();
        return null;
    }

    // Leer usuario por email
    public function findByEmail(string $email): ?User {
        $stmt = $this->conn->prepare("SELECT id, username, email, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $user = new User($row['id'], $row['username'], $row['email'], $row['password_hash']);
            $stmt->close();
            return $user;
        }
        $stmt->close();
        return null;
    }

    // Leer usuario por identifier (username o email)
    public function findByIdentifier(string $identifier): ?User {
        $stmt = $this->conn->prepare("SELECT id, username, email, password_hash FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $user = new User($row['id'], $row['username'], $row['email'], $row['password_hash']);
            $stmt->close();
            return $user;
        }
        $stmt->close();
        return null;
    }

    // Actualizar usuario
    public function update(User $user): bool {
        return $this->save($user); // Reutilizar save
    }

    // Eliminar usuario por ID
    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Obtener todos los usuarios
    public function findAll(): array {
        $result = $this->conn->query("SELECT id, username, email, password_hash FROM users");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = new User($row['id'], $row['username'], $row['email'], $row['password_hash']);
        }
        return $users;
    }

    public function __destruct() {
        $this->conn->close();
    }
}
?>
