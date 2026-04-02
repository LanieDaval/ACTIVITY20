<?php
namespace App\Controllers;

use App\Database;

class SoftwareController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        $result = $this->db->query('SELECT * FROM software');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $id = (int)$id;
        $stmt = $this->db->prepare('SELECT * FROM software WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $software = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $software;
    }

    public function create($name, $description = '', $version = '', $category = '', $price = 0)
    {
        if (!$name) {
            return ['success' => false, 'message' => 'Name is required'];
        }

        $price = (float)$price;
        $stmt = $this->db->prepare(
            'INSERT INTO software (name, description, version, category, price) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssd', $name, $description, $version, $category, $price);
        
        if ($stmt->execute()) {
            $id = $this->db->insert_id;
            $stmt->close();
            return ['success' => true, 'message' => 'Software created successfully', 'id' => $id];
        } else {
            return ['success' => false, 'message' => 'Creation failed', 'error' => $this->db->error];
        }
    }

    public function update($id, $data)
    {
        $id = (int)$id;
        
        $stmt = $this->db->prepare('SELECT id FROM software WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $stmt->close();
            return ['success' => false, 'message' => 'Software not found'];
        }
        $stmt->close();

        $allowed = ['name', 'description', 'version', 'category', 'price'];
        $fields = [];
        $values = [];
        $types = '';

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
                $types .= ($field === 'price') ? 'd' : 's';
            }
        }

        if (empty($fields)) {
            return ['success' => false, 'message' => 'No fields to update'];
        }

        $values[] = $id;
        $types .= 'i';
        $query = 'UPDATE software SET ' . implode(', ', $fields) . ' WHERE id = ?';
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Software updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Update failed', 'error' => $this->db->error];
        }
    }

    public function delete($id)
    {
        $id = (int)$id;
        
        $stmt = $this->db->prepare('SELECT id FROM software WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $stmt->close();
            return ['success' => false, 'message' => 'Software not found'];
        }
        $stmt->close();

        $stmt = $this->db->prepare('DELETE FROM software WHERE id = ?');
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Software deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Delete failed', 'error' => $this->db->error];
        }
    }
}
