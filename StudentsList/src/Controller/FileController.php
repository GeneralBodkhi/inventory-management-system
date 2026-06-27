<?php

namespace App\Controller;

use App\Entity\File;
use App\Entity\Student;
use App\Service\FileService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_')]
class FileController extends AbstractController
{
    public function __construct(
        private FileService $fileService
    ) {}

    // POST /api/students/{id}/files
    #[Route('/students/{id}/files', name: 'student_upload_file', methods: ['POST'])]
    public function uploadFile(Student $student, Request $request): JsonResponse
    {
        $uploadedFile = $request->files->get('file');
        $type = $request->request->get('type');

        $result = $this->fileService->uploadStudentFile($student, $uploadedFile, $type);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->json([
            'message' => 'Файл успешно загружен',
            'file' => [
                'id' => $result['file']->getId(),
                'path' => $result['file']->getPath(),
                'type' => $result['file']->getType()
            ]
        ], Response::HTTP_CREATED);
    }

    // DELETE /api/files/{id}
    #[Route('/files/{id}', name: 'delete_file', methods: ['DELETE'])]
    public function deleteFile(File $file): JsonResponse
    {
        $this->fileService->deleteFile($file);

        return $this->json(['message' => 'Файл успешно удален']);
    }
}