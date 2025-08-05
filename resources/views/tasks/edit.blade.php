@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Edit Task</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $task->description) }}</textarea>
        </div>
        
        {{-- Input baru untuk Deadline --}}
        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline) }}">
        </div>

        {{-- Select baru untuk Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="sangat penting" {{ (old('status', $task->status) == 'sangat penting') ? 'selected' : '' }}>Sangat Penting</option>
                <option value="standar" {{ (old('status', $task->status) == 'standar') ? 'selected' : '' }}>Standar</option>
                <option value="diabaikan" {{ (old('status', $task->status) == 'diabaikan') ? 'selected' : '' }}>Boleh Diabaikan</option>
            </select>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" name="is_completed" value="1" {{ $task->is_completed ? 'checked' : '' }}>
            <label class="form-check-label">Completed</label>
        </div>
        <button type="submit" class="btn btn-primary">Update Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
