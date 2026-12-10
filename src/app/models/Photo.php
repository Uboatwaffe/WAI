<?php

class Photo
{
    private string $fileName;
    private string $thumbnailName;
    private string $mimeType;
    private string $uploadDate;
    private string $title;
    private string $author;

    public function __construct(
        string $fileName,
        string $thumbnailName,
        string $mimeType,
        string $title,
        string $author
    ) {
        $this->fileName = $fileName;
        $this->thumbnailName = $thumbnailName;
        $this->mimeType = $mimeType;
        $this->title = $title;
        $this->author = $author;
        $this->uploadDate = date('Y-m-d H:i:s');
    }

    public function toArray(): array
    {
        return [
            'fileName' => $this->fileName,
            'thumbnailName' => $this->thumbnailName,
            'mimeType' => $this->mimeType,
            'uploadDate' => $this->uploadDate,
            'title' => $this->title,
            'author' => $this->author
        ];
    }
}