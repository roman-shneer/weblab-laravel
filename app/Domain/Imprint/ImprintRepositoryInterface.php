<?php

namespace App\Domain\Imprint;
use App\Models\Prints as EloquentPrint;
interface ImprintRepositoryInterface
{
    public function getUserPrint(int $uid, int $id): Imprint;
    public function save(Imprint $print): EloquentPrint;
    public function getUserPrints(int $uid): array;
    public function getUserPrintsWithTasks(int $uid): array;
    public function delete(int $uid, int $id): void;
    public function deleteAll(int $uid): void;
}