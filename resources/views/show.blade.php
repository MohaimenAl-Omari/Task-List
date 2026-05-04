@extends('layouts.app')


@section('title', $task->title)
@section('content')
    <div class="mb-4">
        <a href="{{ route('tasks.index') }}" class="link">Back to Task
            page!</a>
    </div>
    <p class="mb-4 test-slate-700"> description : {{$task->description}} </p>
    @if($task->long_description)
        <p class="mb-4 test-slate-700"> long description : {{$task->long_description}} </p>
    @endif
    <p class="mb-4 text-sm text-slate-500">Created {{ $task->created_at->diffForHumans() }} • Updated
        {{ $task->updated_at->diffForHumans() }}
    </p>
    <p class="mb-4">
        @if($task->comleted)
            <span class="font-medium text-green-500">Completed</span>
        @else
            <span class="font-medium text-red-700">Not Completed</span>
        @endif
    </p>
    <div class="flex gap-2">
        <a href="{{ route('tasks.edit', ['task' => $task]) }} " class="btn">Edit</a>
        <form method="POST" action="{{  route("tasks.toggle", ['task' => $task])}}">
            @csrf
            @method('PUT')
            <button type="submit" class="btn">
                Mark as {{ $task->comleted ? 'Not-Completed' : 'Completed'}}
            </button>
        </form>

        <form action="{{ route('tasks.destroy', ['task' => $task->id])}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn">Delete</button>
    </div>
@endsection