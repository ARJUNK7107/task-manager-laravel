@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Task</h2>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $task->title) }}">
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control">{{ old('description', $task->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                @foreach (['Pending', 'In Progress', 'Completed'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $task->status) === $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div> 
        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date"
                   name="due_date"
                   class="form-control"
                   value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}">
            @error('due_date')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-primary">Update Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
