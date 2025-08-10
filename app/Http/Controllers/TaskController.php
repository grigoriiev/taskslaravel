<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;
use Throwable;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $tasks = Task::all();
            return response()->json([
                'success' => true,
                'message' => $tasks
            ], 200);

        } catch (Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => "Users has been false."
            ], 500);
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTaskRequest  $request
     * @return JsonResponse
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        try {
            $task = Task::create([
                'status' => (int)$request->input('status'),
                'title' => $request->input('title'),
                'description' => $request->input('description'),
            ]);
            return response()->json([
                "success" => true,
                "message" => "Task has been store successfully id " . $task->id . "."
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                "success" => false,
                "message" => "Task has been store false "
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     * @param int $task
     * @return JsonResponse
     */
    public function show(int $task): JsonResponse
    {

        try {
            $task = Task::findOrFail($task);

            return response()->json([
                'success' => true,
                'message' => $task
            ], 200);
        } catch (Throwable $th) {

            return response()->json([
                "success" => false,
                "message" => "Task has been show false."
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \App\Http\Requests\UpdateTaskRequest $request
     * @param int $task
     * @return JsonResponse
     */
    public function update(UpdateTaskRequest $request, int $task): JsonResponse
    {
        try {
            $task = Task::findOrFail($task);
            $task->update([
                'status' => (int)$request->input('status'),
                'title' => $request->input('title'),
                'description' => $request->input('description'),
            ]);
            return response()->json([
                "success" => true,
                "message" => "Task has been update successfully."
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => "Task updated false!"
            ], 404);
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $task
     * @return JsonResponse
     */
    public function destroy(int $task): JsonResponse
    {
        try {
            $task = Task::findOrFail($task);
            $task->delete();

            return response()->json([
                'success' => true,
                'message' => "Task deleted successfully!",
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => "Task deleted false!",
            ], 404);
        }
    }
}
