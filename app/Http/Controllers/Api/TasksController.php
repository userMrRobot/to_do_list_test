<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\StoreRequest;
use App\Http\Requests\Tasks\UpdateRequest;
use App\Http\Resources\Tasks\IndexResource;
use App\Http\Resources\Tasks\ShowResource;
use App\Models\Tasks\Tasks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response(IndexResource::collection(Tasks::all())->resolve());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $task = Tasks::query()->create($data);
        return response(IndexResource::make($task)->resolve(), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tasks $task): \Illuminate\Foundation\Application|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        return response(IndexResource::make($task)->resolve());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Tasks $task)
    {
        $data = $request->validated();

        $task->update($data);
        return response(IndexResource::make($task)->resolve(), 202);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tasks $task)
    {
        $task->delete();
        return response()->json(['Сообщение' => 'Задача удалена']);
    }
}
