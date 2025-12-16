<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileUploader
{
    private $targetDirectory;

    public function __construct($targetDirectory)
    {
        $this->targetDirectory = $targetDirectory;
    }

    public function uploadDishImage(UploadedFile $file): string
    {
        $fileName = uniqid().'.'.$file->guessExtension();

        try {
            $file->move($this->getTargetDirectory('dishes'), $fileName);
        } catch (FileException $e) {
            throw new FileException('Ошибка загрузки изображения блюда.');
        }

        return $fileName;
    }

    public function uploadOrderDocument(UploadedFile $file): string
    {
        $fileName = uniqid().'.'.$file->guessExtension();

        try {
            $file->move($this->getTargetDirectory('orders'), $fileName);
        } catch (FileException $e) {
            throw new FileException('Ошибка загрузки документа заказа.');
        }

        return $fileName;
    }

    public function getTargetDirectory(string $subDir): string
    {
        return $this->targetDirectory.'/'.$subDir;
    }
}