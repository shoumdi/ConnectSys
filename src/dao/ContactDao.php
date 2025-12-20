<?php
namespace App\Dao;
require_once dirname(__DIR__) . "/models/Contact.php";
use App\Domain\Entities\Contact;

interface ContactDao{
    public function getContactsByUserId(int $id): ?array;
    public function getContactById(int $id): ?Contact;
    public function insert(Contact $Contact,int $id):bool;
    public function update(Contact $contact):bool;
    public function delete(int $id): bool;
}