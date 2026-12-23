<?php

namespace App\Domain\Imprint;

use App\Domain\Imprint\Infrastructure\ImprintRepository;

class ImprintService
{
    private ImprintRepository $imprintRepository;

    public function __construct(ImprintRepository $imprintRepository)
    {
        $this->imprintRepository = $imprintRepository;

    }

    public function getNextPrintId(string $uid)
    {
        $maxId = $this->imprintRepository->getLastPrintId($uid);
        if ($maxId == null) {
            $maxId = 0;
        }

        return $maxId + 1;
    }

    public function getUserPrint(string $uid, string $id)
    {
        return $this->imprintRepository->getUserPrint($uid, $id);
    }

    public function save(string $uid, array $all)
    {
        $print = new Imprint(
            $all['id']??null,
            $all['title']??null,
            $all['description'] ?? '',
            $all['photo']??"",
            $all['date'],
            $all['parents'],
            $uid,
            $all['task_id'],
            $all['exp_number']
        );

        $savedPrint = $this->imprintRepository->save($print);

        return new Imprint(
            $savedPrint['id']??null,
            $savedPrint['title']??"",
            $savedPrint['description'] ?? '',
            $savedPrint['photo']??"",
            $savedPrint['date']??"",
            $savedPrint['parents']??null,
            $savedPrint['user_id']??"",
            $savedPrint['task_id']??"",
            $savedPrint['exp_number']??0,
        );
    }

    public function getUserPrints(string $uid)
    {
        return $this->imprintRepository->getUserPrints($uid);
    }

    public function getUserPrintsWithTasks(string $uid): array
    {
        return $this->imprintRepository->getUserPrintsWithTasks($uid);
    }

    public function delete(Imprint $imprint)
    {
        $id=$imprint->getId();
        $uid=$imprint->getUserId();
        if($id==null || $uid==null){
            return null;
        }
        return $this->imprintRepository->delete(uid: $imprint->getUserId(), id: $id);
    }

    public function deleteAll(string $uid)
    {
        return $this->imprintRepository->deleteAll($uid);
    }
}
