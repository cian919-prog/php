<?php


declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\User;
use PDO;



class UserRepository
{

    public function __construct(private readonly PDO $pdo) {

    }


    public function findUsername(string $username): ?User {

    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    return $this->hydrate($row);
  }

  public function register(string $username, string $email, string $passwordHash):User
  {
    $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $passwordHash
    ]);
    $userId = (int) $this->pdo->lastInsertId();

    return new User($userId, $username, $email);

  }
      public function insert(user $user): user
    {
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, ) VALUES (:username, :email, )");
        $stmt->execute([
            'username' => $user->username,
            'email' => $user->email
             
        ]);
        $userId = (int) $this->pdo->lastInsertId();

        return new User($userId, $user->username, $user->email);
    }

  public function findByEmail(string $email): ?User
  {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    return $this->hydrate($row);
  }

  public function findById(int $id): ?User
  {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    return $this->hydrate($row);
  }



private function hydrate(array $row): User
    {
        return new User(
            id: (int) $row['id'],
            username: $row['username'],
            email: $row['email'],
        );
    }
}
