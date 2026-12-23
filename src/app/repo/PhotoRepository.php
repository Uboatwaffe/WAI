<?php

require_once __DIR__ . '/../config/Database.php';

class PhotoRepository
{
    private $collection;

    public function __construct(Database $database)
    {
        $this->collection = $database
            ->getDatabase()
            ->selectCollection('photos');
    }

    public function save(array $photoData): void
    {
        $this->collection->insertOne($photoData);
    }

    public function getAll(): array
    {
        return $this->collection->find()->toArray();
    }
}