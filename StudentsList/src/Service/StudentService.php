<?php

namespace App\Service;

use App\Entity\Student;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class StudentService
{
    public function __construct(
        private StudentRepository $studentRepository,
        private EntityManagerInterface $em,
        private ValidatorInterface $validator // Внедряем валидатор сюда!
    ) {}

    public function getAllStudents(?int $branchId = null): array
    {
        if ($branchId !== null) {
            $students = $this->studentRepository->findBy(['branch_id' => $branchId]);
        } else {
            $students = $this->studentRepository->findAll();
        }

        $data = [];
        foreach ($students as $student) {
            $data[] = $this->formatStudentData($student);
        }

        return $data;
    }

    public function getStudentData(Student $student): array
    {
        return $this->formatStudentData($student);
    }

    /**
     * Создать и провалидировать студента. 
     * Возвращает массив ['errors' => ...] или ['student' => Student]
     */
    public function createStudent(array $data): array
    {
        $student = new Student();
        $student->setName($data['name'] ?? '');
        $student->setBranchId(isset($data['branch_id']) ? (int)$data['branch_id'] : null);
        $student->setLevel($data['level'] ?? null);

        $errors = $this->validateEntity($student);
        if (!empty($errors)) {
            return ['errors' => $errors];
        }

        $this->em->persist($student);
        $this->em->flush();

        return ['student' => $student];
    }

    /**
     * Обновить и провалидировать студента.
     */
    public function updateStudent(Student $student, array $data): array
    {
        if (isset($data['name'])) {
            $student->setName($data['name']);
        }
        if (isset($data['branch_id'])) {
            $student->setBranchId((int)$data['branch_id']);
        }
        if (array_key_exists('level', $data)) {
            $student->setLevel($data['level']);
        }

        $errors = $this->validateEntity($student);
        if (!empty($errors)) {
            return ['errors' => $errors];
        }

        $this->em->flush();

        return ['student' => $student];
    }

    public function deleteStudent(Student $student): void
    {
        $this->em->remove($student);
        $this->em->flush();
    }

    /**
     * Внутренний метод валидации сущности
     */
    private function validateEntity(object $entity): array
    {
        $violations = $this->validator->validate($entity);
        $errors = [];

        if (count($violations) > 0) {
            foreach ($violations as $violation) {
                $errors[$violation->getPropertyPath()] = $violation->getMessage();
            }
        }

        return $errors;
    }

    private function formatStudentData(Student $student): array
    {
        $files = [];
        foreach ($student->getFiles() as $file) {
            $files[] = [
                'id' => $file->getId(),
                'path' => $file->getPath(),
                'type' => $file->getType(),
            ];
        }

        return [
            'id' => $student->getId(),
            'branch_id' => $student->getBranchId(),
            'name' => $student->getName(),
            'level' => $student->getLevel(),
            'files' => $files,
        ];
    }
}