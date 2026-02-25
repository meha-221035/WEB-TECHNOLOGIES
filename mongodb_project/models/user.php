<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $collection;

    public function __construct() {
        $db = Database::connect();
        $this->collection = $db->users;
    }

    // CREATE (Signup)
    public function createUser($data) {
        return $this->collection->insertOne($data);
    }

    // READ (Login)
    public function findByEmail($email) {
        return $this->collection->findOne(['email' => $email]);
    }

    // UPDATE
    public function updateUser($email, $newData) {
        return $this->collection->updateOne(
            ['email' => $email],
            ['$set' => $newData]
        );
    }

    // DELETE
    public function deleteUser($email) {
        return $this->collection->deleteOne(['email' => $email]);
    }
}