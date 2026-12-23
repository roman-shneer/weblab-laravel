<?php

namespace App\Domain\Imprint;

class Imprint
{
    private ?string $id;

    private ?string $title;

    private ?string $description;

    private ?string $photo;

    private ?string $date;

    private ?string $parents;

    private ?string $user_id;

    private ?string $task_id;

    private ?int $exp_number;

    public function __construct(?string $id, string $title, string $description, string $photo, string $date, ?string $parents, string $user_id, ?string $task_id, int $exp_number)
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->photo = $photo;
        $this->date = $date;
        $this->parents = $parents;
        $this->user_id = $user_id;
        $this->task_id = $task_id;
        $this->exp_number = $exp_number;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getPhoto()
    {
        return $this->photo;
    }

    public function setPhoto(string $photo)
    {
        $this->photo = $photo;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getParents()
    {
        return $this->parents;
    }

    public function getTaskId()
    {
        return $this->task_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function toArray()
    {

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'photo' => (string) $this->photo,
            'date' => (string) $this->date,
            'parents' => (string) $this->parents,
            'task_id' => $this->task_id,
            'user_id' => $this->user_id,
            'exp_number' => $this->exp_number,
        ];
    }
}
