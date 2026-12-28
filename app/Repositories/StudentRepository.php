<?php

namespace App\Repositories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;

class StudentRepository
{
    public function getAll(): Collection
    {
        return Student::all();
    }

    public function findById(int $id): ?Student
    {
        return Student::find($id);
    }

    public function findByEmailOrFacultyNumber(string $email, string $facultyNumber, ?int $ignoreId = null): ?Student
    {
        $query = Student::where(function ($q) use ($email, $facultyNumber) {
            $q->where('email', $email)
              ->orWhere('faculty_number', $facultyNumber);
        });

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->first();
    }

    public function create(array $data): Student
    {
        return Student::create($data);
    }

    public function update(Student $student, array $data): Student
    {
        $student->update($data);
        return $student;
    }

    public function delete(Student $student): void
    {
        $student->delete();
    }
}