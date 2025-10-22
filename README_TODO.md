# Simple TODO Application (CodeIgniter Backend)

A simple TODO application built with CodeIgniter 3.x that allows users to add, view, complete, and delete tasks. The application uses in-memory storage (PHP sessions) and provides a modern, responsive web interface.

## Features

### Core Functionality
- ✅ **Add New Task** - Accept task description input and store in memory
- ✅ **View All Tasks** - Display all existing tasks (both Pending and Completed)
- ✅ **Mark Task as Completed** - Update task status to "Completed"
- ✅ **Delete Task** - Remove task from memory using its ID
- ✅ **View Tasks by Status** - Filter tasks to show Pending or Completed tasks
- ✅ **Edit Task** - Update task description
- ✅ **Responsive Design** - Works on desktop and mobile devices

### Additional Features
- Modern, gradient-based UI design
- Real-time task management with AJAX
- Task timestamps (created, completed)
- Status badges and visual indicators
- Form validation and error handling
- Keyboard shortcuts (Enter to add task)

## Installation

1. **Prerequisites**
   - XAMPP/WAMP/LAMP server
   - PHP 7.4 or higher
   - CodeIgniter 3.x

2. **Setup**
   - Place the project files in your web server directory (e.g., `htdocs/task/`)
   - Ensure mod_rewrite is enabled for clean URLs
   - No database setup required (uses session storage)

3. **Configuration**
   - The application is pre-configured to work out of the box
   - Session library is auto-loaded
   - URL helper is auto-loaded
   - Routes are configured for clean URLs

## Usage

### Web Interface
1. Navigate to `http://localhost/task/` in your browser
2. Use the input field to add new tasks
3. Click "Add Task" or press Enter to create a task
4. Use filter buttons to view All, Pending, or Completed tasks
5. Click "Complete" to mark a task as done
6. Click "Edit" to modify task description
7. Click "Delete" to remove a task

### API Endpoints

The application provides RESTful API endpoints for all operations:

#### Add Task
```
POST /todo/add
Content-Type: application/x-www-form-urlencoded

description=Your task description
```

#### Get All Tasks
```
GET /todo/get_all
```

#### Get Tasks by Status
```
GET /todo/get_by_status/{status}
```
Where `{status}` can be: `all`, `pending`, or `completed`

#### Complete Task
```
POST /todo/complete/{task_id}
```

#### Delete Task
```
POST /todo/delete/{task_id}
```

#### Update Task
```
POST /todo/update
Content-Type: application/x-www-form-urlencoded

id={task_id}&description=Updated description
```

### API Response Format
All API endpoints return JSON responses:
```json
{
    "success": true/false,
    "message": "Status message",
    "tasks": [array of task objects]
}
```

### Task Object Structure
```json
{
    "id": "unique_task_id",
    "description": "Task description",
    "status": "Pending" or "Completed",
    "created_at": "2024-01-01 12:00:00",
    "completed_at": "2024-01-01 13:00:00" (if completed),
    "updated_at": "2024-01-01 12:30:00" (if updated)
}
```

## Testing

A test script is included to verify all API functionality:

```bash
php test_todo_api.php
```

This script will:
1. Add test tasks
2. Retrieve all tasks
3. Filter by status
4. Complete a task
5. Update a task
6. Delete a task

## File Structure

```
application/
├── controllers/
│   └── Todo.php              # Main controller with all CRUD operations
├── views/
│   └── todo_view.php         # Frontend interface
├── config/
│   ├── routes.php            # URL routing configuration
│   └── autoload.php          # Auto-loading configuration
└── ...
test_todo_api.php             # API testing script
README_TODO.md               # This documentation
```

## Technical Details

### Backend (CodeIgniter)
- **Controller**: `Todo.php` handles all HTTP requests
- **Storage**: PHP sessions for in-memory data persistence
- **Routing**: Clean URLs with custom routes
- **Validation**: Server-side input validation
- **Response**: JSON API responses

### Frontend (Vanilla JavaScript)
- **UI**: Modern, responsive design with CSS Grid/Flexbox
- **AJAX**: Asynchronous API calls for real-time updates
- **Validation**: Client-side form validation
- **UX**: Smooth animations and transitions

### Security Features
- Input sanitization and validation
- XSS protection with HTML escaping
- CSRF protection through CodeIgniter's security features
- SQL injection prevention (no database queries)

## Browser Support
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Future Enhancements
- Database integration for persistent storage
- User authentication and multi-user support
- Task categories and tags
- Due dates and reminders
- Task priority levels
- Export/import functionality
- Dark mode toggle

## License
This project is open source and available under the MIT License.
