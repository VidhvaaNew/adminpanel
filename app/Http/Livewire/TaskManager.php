<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use DB;

class TaskManager extends Component
{
    private $staffDB = "staff-db";
    use WithPagination;

    public $title, $date, $assigned_to;
    public $taskIdBeingEdited       = null;
    public $confirmingTaskDeletion  = false;
    public $taskIdToDelete          = null;
    public $search                  = '';
    public $staffList               = [];

    protected $rules = [
        'title'       => 'required|string',
        'date'        => 'required|date',
        'assigned_to' => 'required|string',
    ];

    public function createTask()
    {
        $this->validate();
        DB::table('tasks')->insert([
            'title'       => $this->title,
            'date'        => $this->date,
            'assigned_to' => $this->assigned_to,
        ]);
       
        $this->resetInputs();
    }

    public function setEditTask($id)
    {
        $task = DB::table('tasks')->where('id', $id)->first();
        $this->taskIdBeingEdited     = $id;
        $this->title                 = $task->title;
        $this->date                  = $task->date;
        $this->assigned_to           = $task->assigned_to;
    }

    public function updateTask()
    {
        $this->validate();
        DB::table('tasks')->where('id', $this->taskIdBeingEdited)->update([
            'title'         => $this->title,
            'date'          => $this->date,
            'assigned_to'   => $this->assigned_to,
        ]);
        $this->resetInputs();
    }

    public function confirmDelete($id)
    {
        $this->confirmingTaskDeletion = true;
        $this->taskIdToDelete = $id;
    }

    public function deleteTask()
    {
        DB::table('tasks')->where('id', $this->taskIdToDelete)->delete();
        $this->confirmingTaskDeletion = false;
        $this->taskIdToDelete = null;
    }

    public function resetInputs()
    {
        $this->title = '';
        $this->date = '';
        $this->assigned_to = '';
        $this->taskIdBeingEdited = null;
    }

    public function mount()
    {
        $this->staffList = DB::connection($this->staffDB)->table('staff')
            ->whereIn('user_role', ['TELECALLING', 'SUPPORT'])
            ->where('user_status', 1)
            ->get()->toArray();
    }

    public function render()
    {
        $tasks = DB::table('tasks')
            ->where('title', 'like', '%' . $this->search . '%')
            ->orWhere('assigned_to', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(5);

        return view('livewire.task-manager', compact('tasks'));
    }
}
