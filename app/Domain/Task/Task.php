<?php

namespace App\Domain\Task;


class Task
{
    private $id;
    private $exp_number;
    private $title;
    private $description;
    private $status;
    private $source;
    private $user_id;
    private $created_at;
    private $updated_at;
    private $prints;

    public function __construct($id, $exp_number, $title, $description, $status, $source, $user_id, $created_at, $updated_at=null, $prints=[])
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

    public function getId(){
        return $this->id;
    }

    public function getExpNumber(){
        return $this->exp_number;
    }

    public function getTitle(){
        return $this->title;
    }

    public function getDescription(){
        return $this->description;        
    }

    public function getStatus(){
        return $this->status;
    }

    public function getSource(){
        return $this->source;
    }

    public function getUserId(){
        return $this->user_id;
    }

    public function getCreatedAt(){
        return $this->created_at;
    }

    public function getUpdatedAt(){
        return $this->updated_at;
    }

    public function getPrints(){
        return $this->prints;
    }

    public function toArray(){
        
        return [
            'id'=>$this->id,
            'exp_number'=>$this->exp_number,
            'title'=>$this->title,
            'description'=>$this->description,
            'status'=>$this->status,
            'source'=>$this->source,
            'user_id'=>$this->user_id,
            'created_at'=>$this->getCreatedAt(),           
            'updated_at'=>$this->getUpdatedAt(),
            'prints'=>$this->prints

        ];
    }


    // Getters and other business methods...
}