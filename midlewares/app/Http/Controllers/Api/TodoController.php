<?php

namespace App\Http\Controllers\Api;

use App\Models\Todo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $todos = $request->user()->todos; // asumsikan relasi sudah dibuat
        return response()->json($todos);
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string']);
        $todo = $request->user()->todos()->create($request->only(['title', 'description']));
        return response()->json($todo, 201);
    }

    public function update(Request $request, Todo $todo)
    {
        $this->authorize('update', $todo); // akan membuat policy nanti
        $todo->update($request->only(['title', 'description', 'is_completed']));
        return response()->json($todo);
    }

    public function destroy(Todo $todo)
    {
        $this->authorize('delete', $todo);
        $todo->delete();
        return response()->json(null, 204);
    }
}