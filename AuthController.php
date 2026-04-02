<?php
namespace App\Controllers;

use App\Database;
use App\JWT;

class AuthController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function register($username, $email, $password)
    {
        if (!$username || !$email || !$password) {
            return ['success' => false, 'message' => 'Username, email, and password are required'];
        }

        $stmt = $this->db->prepare('SELECT id FROM user WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $stmt->close();
            return ['success' => false, 'message' => 'User already exists'];
        }
        $stmt->close();

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare('INSERT INTO user (username, email, password) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $email, $hashed);
        
        if ($stmt->execute()) {
            $userId = $this->db->insert_id;
            $stmt->close();
            return ['success' => true, 'message' => 'User registered successfully', 'userId' => $userId];
        } else {
            return ['success' => false, 'message' => 'Registration failed', 'error' => $this->db->error];
        }
    }

    public function login($email, $password)
    {
        if (!$email || !$password) {
            return ['success' => false, 'message' => 'Email and password are required'];
        }

        $stmt = $this->db->prepare('SELECT id, username, email, password FROM user WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        $payload = [
            'iat' => time(),
            'exp' => time() + 86400,
            'userId' => $user['id'],
            'email' => $user['email'],
            'username' => $user['username']
        ];

        $token = JWT::encode($payload);
        return [
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => ['id' => $user['id'], 'username' => $user['username'], 'email' => $user['email']]
        ];
    }
}
