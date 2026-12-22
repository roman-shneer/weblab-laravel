<?php

namespace App\Domain\Task;

interface TaskRepositoryInterface
{
    public function aggregated(string $uid, ?int $exp_number, ?string $title, ?bool $status, ?string $source, ?string $date): array;

    public function nextExpNumber(string $uid): int;

    public function findById(string $uid, string $id): ?Task;

    public function findByExpNumber(string $uid, int $exp_number): array;

    public function findByTitle(string $uid, string $title): array;

    public function all(string $uid): array;

    public function allByIds(string $uid, array $ids): array;

    public function delete(string $uid, string $id): void;

    public function deleteAll(string $uid): void;

    public function save(Task $task): mixed;
}
