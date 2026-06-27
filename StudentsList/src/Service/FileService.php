<?php

namespace App\Service;

use App\Entity\File;
use App\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints\File as FileConstraint;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class FileService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private string $uploadsDirectory
    ) {}


    public function uploadStudentFile(Student $student, ?UploadedFile $uploadedFile, ?string $type): array
    {
        if (!$uploadedFile) {
            return ['errors' => ['file' => 'Файл не передан (ключ "file").']];
        }

        if (!$type || trim($type) === '') {
            return ['errors' => ['type' => 'Тип файла не указан (ключ "type").']];
        }

        $violations = $this->validator->validate($uploadedFile, [
            new FileConstraint(
                maxSize: '10M',
                mimeTypes: [
                    // Картинки и документы
                    'image/jpeg',
                    'image/png',
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'text/plain',
                    
                    // Аудиофайлы
                    'audio/mpeg',
                    'audio/ogg',
                    'audio/wav',
                    'audio/x-wav', 
                    'audio/mp4',
                    'audio/aac',

                    // Таблицы (Excel / CSV)
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'text/csv',
                    'application/csv',
                ],
                mimeTypesMessage: 'Разрешены только форматы JPEG, PNG, PDF, DOC/DOCX, MP3/WAV/M4A, а также таблицы XLS/XLSX/CSV.'
            )
        ]);

        if (count($violations) > 0) {
            return ['errors' => ['file' => $violations[0]->getMessage()]];
        }

        $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
        $slugger = new \Symfony\Component\String\Slugger\AsciiSlugger();
        $safeFilename = strtolower($slugger->slug($originalFilename));
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $uploadedFile->guessExtension();

        try {
            $uploadedFile->move($this->uploadsDirectory, $newFilename);
        } catch (FileException $e) {
            return ['errors' => ['system' => 'Не удалось сохранить файл на диск: ' . $e->getMessage()]];
        }

        $fileEntity = new File();
        $fileEntity->setPath('/uploads/' . $newFilename);
        $fileEntity->setType($type);
        $fileEntity->setStudent($student);

        $this->em->persist($fileEntity);
        $this->em->flush();

        return ['file' => $fileEntity];
    }

    /**
     * Удалить файл физически и из базы данных
     */
    public function deleteFile(File $file): void
    {
        $absolutePath = str_replace('/uploads/', $this->uploadsDirectory . '/', $file->getPath());
        
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }

        $this->em->remove($file);
        $this->em->flush();
    }
}