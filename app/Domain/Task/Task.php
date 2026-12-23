<?php

namespace App\Domain\Task;
use Illuminate\Database\Eloquent\Collection;
use DateTimeInterface;
class Task
{
    private ?string $id;

    private int $exp_number;

    private string $title;

    private string $description;

    private int $status;

    private string $source;

    private string $user_id;

    private DateTimeInterface  $created_at;

    private DateTimeInterface  $updated_at;

    private ?Collection $prints;

    public function __construct(?string $id, int $exp_number, string $title, string $description, int $status, string $source, string $user_id, DateTimeInterface  $created_at, ?DateTimeInterface  $updated_at = null, ?Collection $prints)
    {
        $this->id = $id;
        $this->exp_number = $exp_number;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
        $this->source = $source;
        $this->user_id = $user_id;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->prints = $prints;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getExpNumber()
    {
        return $this->exp_number;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getSource()
    {
        return $this->source;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getUpdatedAt()
    {
        return $this->updated_at;
    }

    public function getPrints()
    {
        return $this->prints;
    }

    public function toArray()
    {

        return [
            'id' => $this->id,
            'exp_number' => $this->exp_number,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'source' => $this->source,
            'user_id' => $this->user_id,
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt(),
            'prints' => $this->prints,

        ];
    }
}
