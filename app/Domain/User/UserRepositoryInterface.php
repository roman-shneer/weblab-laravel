<?php

namespace App\Domain\User;

interface UserRepositoryInterface
{
    public function getUsersWithRolesAndQuota(): array;

    public function getRoleIdByName(string $roleName): ?string;

    public function roleCreate(string $uid, string $id);

    public function roleDelete(string $uid, string $id);

    public function settingSave(string $key, string $uid, string $value): array;
}
