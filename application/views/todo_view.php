<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple TODO Application</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .content {
            padding: 30px;
        }

        .add-task {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .add-task input {
            flex: 1;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .add-task input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            padding: 15px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 14px;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #e1e5e9;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .filter-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .filter-btn.active:hover {
            color: white;
        }

        .task-list {
            space-y: 15px;
        }

        .task-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
            position: relative;
        }

        .task-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .task-item.completed {
            background: #e8f5e8;
            border-left-color: #28a745;
            opacity: 0.8;
        }

        .task-item.completed .task-description {
            text-decoration: line-through;
            color: #6c757d;
        }

        .task-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 10px;
        }

        .task-description {
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 10px;
            word-wrap: break-word;
        }

        .task-meta {
            font-size: 12px;
            color: #6c757d;
            display: flex;
            gap: 15px;
        }

        .task-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .no-tasks {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }

        .no-tasks i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .edit-form {
            display: none;
            margin-top: 15px;
        }

        .edit-form input {
            width: 100%;
            padding: 10px;
            border: 2px solid #e1e5e9;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .edit-actions {
            display: flex;
            gap: 10px;
        }

        @media (max-width: 600px) {
            .add-task {
                flex-direction: column;
            }

            .filters {
                justify-content: center;
            }

            .task-actions {
                flex-wrap: wrap;
            }

            .container {
                margin: 10px;
                border-radius: 10px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Simple TODO</h1>
            <p>Manage your tasks efficiently</p>
        </div>

        <div class="content">
            <div id="alert" class="alert"></div>

            <!-- Add Task Form -->
            <div class="add-task">
                <input type="text" id="taskInput" placeholder="Enter a new task..." maxlength="255">
                <button class="btn btn-primary" onclick="addTask()">Add Task</button>
            </div>

            <!-- Filter Buttons -->
            <div class="filters">
                <button class="filter-btn active" onclick="filterTasks('all')">All Tasks</button>
                <button class="filter-btn" onclick="filterTasks('pending')">Pending</button>
                <button class="filter-btn" onclick="filterTasks('completed')">Completed</button>
            </div>

            <!-- Task List -->
            <div id="taskList" class="task-list">
                <!-- Tasks will be loaded here -->
            </div>

            <div id="noTasks" class="no-tasks" style="display: none;">
                <div style="font-size: 48px; margin-bottom: 20px;">📋</div>
                <h3>No tasks found</h3>
                <p>Add a new task to get started!</p>
            </div>
        </div>
    </div>

    <script>
        let currentFilter = 'all';
        let tasks = [];

        // Load tasks on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTasks();
        });

        // Add task
        function addTask() {
            const input = document.getElementById('taskInput');
            const description = input.value.trim();
            
            if (!description) {
                showAlert('Please enter a task description', 'danger');
                return;
            }

            fetch('<?php echo base_url('todo/add'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'description=' + encodeURIComponent(description)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    loadTasks();
                    showAlert('Task added successfully!', 'success');
                } else {
                    showAlert(data.message, 'danger');
                }
            })
            .catch(error => {
                showAlert('Error adding task', 'danger');
            });
        }

        // Load all tasks
        function loadTasks() {
            fetch('<?php echo base_url('todo/get_all'); ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    tasks = data.tasks;
                    displayTasks();
                }
            })
            .catch(error => {
                showAlert('Error loading tasks', 'danger');
            });
        }

        // Display tasks based on current filter
        function displayTasks() {
            const taskList = document.getElementById('taskList');
            const noTasks = document.getElementById('noTasks');
            
            let filteredTasks = tasks;
            if (currentFilter !== 'all') {
                filteredTasks = tasks.filter(task => 
                    task.status.toLowerCase() === currentFilter
                );
            }

            if (filteredTasks.length === 0) {
                taskList.innerHTML = '';
                noTasks.style.display = 'block';
                return;
            }

            noTasks.style.display = 'none';
            taskList.innerHTML = filteredTasks.map(task => `
                <div class="task-item ${task.status.toLowerCase() === 'completed' ? 'completed' : ''}" id="task-${task.id}">
                    <div class="task-header">
                        <span class="status-badge status-${task.status.toLowerCase()}">${task.status}</span>
                    </div>
                    <div class="task-description" id="desc-${task.id}">${escapeHtml(task.description)}</div>
                    <div class="task-meta">
                        <span>Created: ${formatDate(task.created_at)}</span>
                        ${task.completed_at ? `<span>Completed: ${formatDate(task.completed_at)}</span>` : ''}
                    </div>
                    <div class="task-actions">
                        ${task.status.toLowerCase() === 'pending' ? 
                            `<button class="btn btn-success btn-sm" onclick="completeTask('${task.id}')">Complete</button>` : 
                            `<button class="btn btn-warning btn-sm" onclick="reopenTask('${task.id}')">Reopen</button>`
                        }
                        <button class="btn btn-primary btn-sm" onclick="editTask('${task.id}')">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteTask('${task.id}')">Delete</button>
                    </div>
                    <div class="edit-form" id="edit-${task.id}">
                        <input type="text" id="edit-input-${task.id}" value="${escapeHtml(task.description)}">
                        <div class="edit-actions">
                            <button class="btn btn-success btn-sm" onclick="saveTask('${task.id}')">Save</button>
                            <button class="btn btn-danger btn-sm" onclick="cancelEdit('${task.id}')">Cancel</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Filter tasks
        function filterTasks(filter) {
            currentFilter = filter;
            
            // Update filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            displayTasks();
        }

        // Complete task
        function completeTask(id) {
            fetch(`<?php echo base_url('todo/complete/'); ?>${id}`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadTasks();
                    showAlert('Task completed!', 'success');
                } else {
                    showAlert(data.message, 'danger');
                }
            })
            .catch(error => {
                showAlert('Error completing task', 'danger');
            });
        }

        // Reopen task (mark as pending)
        function reopenTask(id) {
            fetch(`<?php echo base_url('todo/reopen/'); ?>${id}`, {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadTasks();
                    showAlert('Task reopened!', 'success');
                } else {
                    showAlert(data.message, 'danger');
                }
            })
            .catch(error => {
                showAlert('Error reopening task', 'danger');
            });
        }

        // Delete task
        function deleteTask(id) {
            if (confirm('Are you sure you want to delete this task?')) {
                fetch(`<?php echo base_url('todo/delete/'); ?>${id}`, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadTasks();
                        showAlert('Task deleted!', 'success');
                    } else {
                        showAlert(data.message, 'danger');
                    }
                })
                .catch(error => {
                    showAlert('Error deleting task', 'danger');
                });
            }
        }

        // Edit task
        function editTask(id) {
            document.getElementById(`edit-${id}`).style.display = 'block';
            document.getElementById(`desc-${id}`).style.display = 'none';
            document.getElementById(`edit-input-${id}`).focus();
        }

        // Save edited task
        function saveTask(id) {
            const newDescription = document.getElementById(`edit-input-${id}`).value.trim();
            
            if (!newDescription) {
                showAlert('Task description cannot be empty', 'danger');
                return;
            }

            fetch('<?php echo base_url('todo/update'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}&description=${encodeURIComponent(newDescription)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cancelEdit(id);
                    loadTasks();
                    showAlert('Task updated!', 'success');
                } else {
                    showAlert(data.message, 'danger');
                }
            })
            .catch(error => {
                showAlert('Error updating task', 'danger');
            });
        }

        // Cancel edit
        function cancelEdit(id) {
            document.getElementById(`edit-${id}`).style.display = 'none';
            document.getElementById(`desc-${id}`).style.display = 'block';
        }

        // Show alert message
        function showAlert(message, type) {
            const alert = document.getElementById('alert');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.display = 'none';
            }, 3000);
        }

        // Utility functions
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
        }

        // Allow adding task with Enter key
        document.getElementById('taskInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                addTask();
            }
        });
    </script>
</body>
</html>
