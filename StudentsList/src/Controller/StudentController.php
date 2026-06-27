<?php

namespace App\Controller;

use App\Entity\Student;
use App\Service\StudentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/students', name: 'api_students_')]
class StudentController extends AbstractController
{
    public function __construct(
        private StudentService $studentService
    ) {}

    // GET /api/students или /api/students?branch_id=12
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $branchId = $request->query->get('branch_id');

        if ($branchId !== null) {
            $branchId = (int)$branchId;
        }

        return $this->json($this->studentService->getAllStudents($branchId));
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Student $student): JsonResponse
    {
        return $this->json($this->studentService->getStudentData($student));
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $result = $this->studentService->createStudent($data ?? []);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->json([
            'message' => 'Student created successfully',
            'id' => $result['student']->getId()
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'update', methods: ['PUT', 'PATCH'])]
    public function update(Student $student, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        $result = $this->studentService->updateStudent($student, $data ?? []);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->json(['message' => 'Student updated successfully']);
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(Student $student): JsonResponse
    {
        $this->studentService->deleteStudent($student);

        return $this->json(['message' => 'Student deleted successfully']);
    }
}