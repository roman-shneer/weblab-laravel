<?php

namespace App\Domain\Imprint;
use App\Models\Prints as EloquentPrint;
interface ImprintRepositoryInterface
{
    public function getUserPrint(string $uid, string $id): Imprint|null;
    public function save(Imprint $print): EloquentPrint|null;
    public function getUserPrints(string $uid): array;
    public function getUserPrintsWithTasks(string $uid): array;
    public function delete(string $uid, string $id): void;
    public function deleteAll(string $uid): void;
}