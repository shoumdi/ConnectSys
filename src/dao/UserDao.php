<?php
namespace App\Dao;
use App\Models\User;
use App\Domain\Entities\Contact;

interface UserDao{
    public function getUserById(int $id): ?User;
    public function insert(User $user);
    public function update(Contact $contact);
    public function delete(int $id): void;
}