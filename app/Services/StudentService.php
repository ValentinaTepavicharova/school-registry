<?php

namespace App\Services;

use App\Models\Student;
use App\Repositories\StudentRepository;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class StudentService
{
    public function __construct(
        private StudentRepository $repository
    ) {}

    public function listStudents(): Collection
    {
        return $this->repository->getAll();
    }

    public function getStudent(int $id): Student
    {
        $student = $this->repository->findById($id);

        if (!$student) {
            throw new NotFoundHttpException("Ученик с ID {$id} не е намерен.");
        }

        return $student;
    }

    public function createStudent(array $data): Student
    {
        $existing = $this->repository->findByEmailOrFacultyNumber(
            $data['email'],
            $data['faculty_number']
        );

        if ($existing) {
            throw new ConflictHttpException('Вече съществува ученик с този имейл или факултетен номер.');
        }

        return $this->repository->create($data);
    }

    public function updateStudent(int $id, array $data): Student
    {
        $student = $this->getStudent($id);

        $email = $data['email'] ?? $student->email;
        $facultyNumber = $data['faculty_number'] ?? $student->faculty_number;

        $existing = $this->repository->findByEmailOrFacultyNumber($email, $facultyNumber, $id);

        if ($existing) {
            throw new ConflictHttpException('Друг ученик вече използва този имейл или факултетен номер.');
        }

        return $this->repository->update($student, $data);
    }

    public function deleteStudent(int $id): void
    {
        $student = $this->getStudent($id);
        $this->repository->delete($student);
    }
}