<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $service
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->service->listStudents(), 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'faculty_number' => 'required|string|max:50',
            'class_name' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Невалидни данни.',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $student = $this->service->createStudent($validator->validated());
            return response()->json($student, 201);
        } catch (ConflictHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            return response()->json($this->service->getStudent($id), 200);
        } catch (NotFoundHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|required|string|max:100',
            'last_name' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|max:150',
            'faculty_number' => 'sometimes|required|string|max:50',
            'class_name' => 'sometimes|required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Невалидни данни.',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $student = $this->service->updateStudent($id, $validator->validated());
            return response()->json($student, 200);
        } catch (NotFoundHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (ConflictHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->deleteStudent($id);
            return response()->json(null, 204);
        } catch (NotFoundHttpException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }
}