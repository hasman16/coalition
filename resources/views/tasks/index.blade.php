<?php
// +------------------------------------------------------------------------+
// | @author Ahmadou Ndoung (hasman16)
// | @author_url 1: http://www.hasmandesign.com
// | @author_email: hasman16@gmail.com
// +------------------------------------------------------------------------+
// | Coalition Task Mgt- The Ultimate Task Management System for Laravel
// | Copyright (c) 2026 Hasman Design LLC. All rights reserved.
// +------------------------------------------------------------------------+
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Coalition Task Management </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .drag-handle {
            cursor: grab;
            user-select: none;
            font-size: 1.1rem;
        }

        .drag-handle:active {
            cursor: grabbing;
        }

        .task-item.sortable-ghost {
            opacity: 0.5;
            background: #f8f9fa;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-5" style="max-width: 960px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Coalition Task Management by <i>Ahmadou Ndoung</i></h1>
                <p class="text-muted mb-0">Laravel web application based task manager with drag & drop priority sorting.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('tasks.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="project_id" class="form-label"><b>Projects List</b></label>
                        <select class="form-select" id="project_id" name="project_id" onchange="this.form.submit()">
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected($project->id === $selectedProjectId)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tasks for the selected project are displayed below.</small>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header"><b>Create A New Task</b></div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.store') }}" class="row g-3">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                    <div class="col-md-9">
                        <label for="name" class="form-label"><b>Task Name</b></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Coalition Task Management"
                            required>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary" @disabled(!$selectedProjectId)><b>Add New Task</b></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><b>Tasks</b></span>
                <small class="text-muted">Drag rows to reorder priorities</small>
            </div>
            <div class="card-body p-0">
                @if ($tasks->isEmpty())
                    <p class="text-muted p-3 mb-0">No tasks yet for this project.</p>
                @else
                    <ul id="task-list" class="list-group list-group-flush">
                        @foreach ($tasks as $task)
                            <li class="list-group-item task-item" data-task-id="{{ $task->id }}">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="drag-handle" title="Drag to reorder">☰</span>
                                    <span class="badge text-bg-secondary priority-label">#{{ $task->priority }}</span>

                                    <form class="d-flex flex-grow-1 gap-2" method="POST"
                                        action="{{ route('tasks.update', $task) }}">
                                        @csrf
                                        @method('PUT')
                                        <input class="form-control" type="text" name="name"
                                            value="{{ $task->name }}" required>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Save</button>
                                    </form>

                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                        onsubmit="return confirm('Delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        <div style="margin: 0; font-size: 12px; color: #999; flex-shrink: 0;">
            <br><br>
				Powered by <a href="https://www.hasmandesign.com" target="_blank" style="color: #666; text-decoration: none;">Hasman Design LLC</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        const taskList = document.getElementById('task-list');

        if (taskList) {
            Sortable.create(taskList, {
                animation: 150,
                handle: '.drag-handle',
                onEnd: async () => {
                    const taskIds = [...taskList.querySelectorAll('.task-item')].map(item => Number(item.dataset.taskId));

                    const response = await fetch(@json(route('tasks.reorder')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            project_id: @json($selectedProjectId),
                            task_ids: taskIds,
                        }),
                    });

                    if (!response.ok) {
                        alert('Unable to reorder tasks. Please refresh and try again.');
                        return;
                    }

                    taskList.querySelectorAll('.task-item').forEach((item, index) => {
                        const label = item.querySelector('.priority-label');

                        if (label) {
                            label.textContent = `#${index + 1}`;
                        }
                    });
                },
            });
        }
    </script>
</body>

</html>
