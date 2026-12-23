<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Auth::user()->todos()->orderBy('completed', 'asc')->orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTodoRequest $request)
    {
        Auth::user()->todos()->create($request->validated());
        return redirect()->route('todos.index')->with('success', __('Todo created successfully.'))->withInput($request->validated());
    }
    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return view('todos.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        $todo->update($request->validated());
        return redirect()->route('todos.index')->with('success', __('Todo updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', __('Todo deleted successfully.'));
    }


    public function toggleCompleted(Todo $todo)
    {
        Auth::user()->todos()->where('id', $todo->id)->update(['completed' => !$todo->completed]);
        return back()->with('success', __('Todo status updated successfully.'));
    }
}
