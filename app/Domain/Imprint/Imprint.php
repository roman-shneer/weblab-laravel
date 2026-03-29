<?php

namespace App\Domain\Imprint;

class Imprint
{
    private $id;
    private $title;
    private $description;
    private $photo;

    private $date;
    private $parents;
    private $user_id;
    private $task_id;

    private $exp_number;


    public function __construct($id, $title, $description, $photo, $date, $parents, $user_id, $task_id = null, $exp_number)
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

    public function setPhoto($photo)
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
            'exp_number' => $this->exp_number
        ];
    }
}
