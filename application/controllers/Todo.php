<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->helper('form');
        error_reporting(0);
        
        
        // Initialize tasks array in session if not exists
        if (!$this->session->userdata('tasks')) {
            $this->session->set_userdata('tasks', array());
        }
    }

    public function index()
    {
        $data['tasks'] = $this->session->userdata('tasks');
        $this->load->view('todo_view', $data);
    }

    // Add a new task
    public function add()
    {
        $description = $this->input->post('description');
        
        if (!empty($description)) {
            $tasks = $this->session->userdata('tasks');
            $new_task = array(
                'id' => uniqid(),
                'description' => trim($description),
                'status' => 'Pending',
                'created_at' => date('Y-m-d H:i:s')
            );
            
            $tasks[] = $new_task;
            $this->session->set_userdata('tasks', $tasks);
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => true, 'message' => 'Task added successfully')));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'Task description cannot be empty')));
        }
    }

    // Get all tasks
    public function get_all()
    {
        $tasks = $this->session->userdata('tasks');
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'tasks' => $tasks)));
    }

    // Get tasks by status
    public function get_by_status($status = 'all')
    {
        $all_tasks = $this->session->userdata('tasks');
        $tasks = array();
        
        if ($status === 'all') {
            $tasks = $all_tasks;
        } else {
            foreach ($all_tasks as $task) {
                if ($task['status'] === ucfirst($status)) {
                    $tasks[] = $task;
                }
            }
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'tasks' => $tasks)));
    }

    // Mark task as completed
    public function complete($id)
    {
        $tasks = $this->session->userdata('tasks');
        $found = false;
        
        foreach ($tasks as &$task) {
            if ($task['id'] === $id) {
                $task['status'] = 'Completed';
                $task['completed_at'] = date('Y-m-d H:i:s');
                $found = true;
                break;
            }
        }
        
        if ($found) {
            $this->session->set_userdata('tasks', $tasks);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => true, 'message' => 'Task marked as completed')));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'Task not found')));
        }
    }

    // Delete a task
    public function delete($id)
    {
        $tasks = $this->session->userdata('tasks');
        $found = false;
        
        foreach ($tasks as $key => $task) {
            if ($task['id'] === $id) {
                unset($tasks[$key]);
                $found = true;
                break;
            }
        }
        
        if ($found) {
            // Re-index array to maintain sequential keys
            $tasks = array_values($tasks);
            $this->session->set_userdata('tasks', $tasks);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => true, 'message' => 'Task deleted successfully')));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'Task not found')));
        }
    }

    // Update task description
    public function update()
    {
        $id = $this->input->post('id');
        $description = $this->input->post('description');
        
        if (!empty($id) && !empty($description)) {
            $tasks = $this->session->userdata('tasks');
            $found = false;
            
            foreach ($tasks as &$task) {
                if ($task['id'] === $id) {
                    $task['description'] = trim($description);
                    $task['updated_at'] = date('Y-m-d H:i:s');
                    $found = true;
                    break;
                }
            }
            
            if ($found) {
                $this->session->set_userdata('tasks', $tasks);
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(array('success' => true, 'message' => 'Task updated successfully')));
            } else {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(array('success' => false, 'message' => 'Task not found')));
            }
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'Invalid data provided')));
        }
    }



    public function reopen($id)
    {
        $tasks = $this->session->userdata('tasks');
        $found = false;
        
        foreach ($tasks as &$task) {
            if ($task['id'] === $id) {
                $task['status'] = 'Pending';
                $task['completed_at'] = null;
                $task['updated_at'] = date('Y-m-d H:i:s');
                $found = true;
                break;
            }
        }
        
        if ($found) {
            $this->session->set_userdata('tasks', $tasks);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => true, 'message' => 'Task reopened')));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'Task not found')));
        }
    }


}
