<?php

namespace App\Domain\Task;

interface TaskRepositoryInterface
{
    public function aggregated(int $uid, int|null $exp_number, string|null $title, bool|null $status, string|null $source, string|null $date):array;
    public function nextExpNumber(int $uid):int;
    public function findById(int $uid, int $id):Task|null;
    public function findByExpNumber(int $uid, int $exp_number):array;
    public function findByTitle(int $uid, string $title):array;
    public function all(int $uid):array;
    public function allByIds(int $uid, array $ids): array;
    public function delete(int $uid, int $id):void;
    public function deleteAll(int $uid):void;
    public function save(Task $task) :mixed;
}