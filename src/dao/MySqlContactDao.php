<?php

namespace App\Dao;

require_once __DIR__ . "/UserDao.php";
require_once dirname(__DIR__) . "/utils/Mapper.php";

use App\Dao\UserDao;
use App\Domain\Entities\Contact;
use Mapper;
use PDO;

class MySqlUserDao implements ContactDao
{

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @return Contact[]
     */
    public function getContactsByUserId(int $id): ?array
    {
        throw new \Exception('Not implemented');
    }
    
    public function getContactById(int $id): ?Contact
    {
        throw new \Exception('Not implemented');
    }
    public function insert(Contact $contact,int $userId):bool
    {
        $query = "INSERT INTO contacts(fullname,email,phone,user_id) 
        VALUES (:fullname,:email,:phone,:userId)";

        $stmt = $this->pdo->prepare($query);

        return $stmt->execute(
            [
                'fullname' => $contact->getFullName(),
                'email' => $contact->getEmail(),
                'phone' => $contact->getPhone(),
                'userId' => $userId
            ]
        );
    }

    public function update(Contact $contact):bool
    {
        $query = "UPDATE contacts SET fullname = :fullname,email = :email, phone = :phone
        WHERE id = :contactId";
        return $this->pdo->prepare($query)->execute([
            'fullname' => $contact->getFullName() ,
            'email' => $contact->getEmail() ,
            'phone' => $contact->getPhone()
        ]);
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM contacts
        WHERE id = :contactId";
        return $this->pdo->prepare($query)->execute(['contactId' => $id]);
    }
}
