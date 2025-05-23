<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use DB;

class EnquiryManager extends Component
{
    private $staffDB = "staff-db";
    private $chat_app = "chat-db";
    use WithPagination;

    public $title, $date, $assigned_to;
    public $taskIdBeingEdited       = null;
    public $confirmingTaskDeletion  = false;
    public $taskIdToDelete          = null;
    public $search                  = '';
    public $staffList               = [];

   /* protected $rules = [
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
    }*/

    public function render()
    {
        $planDetail  = DB::table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();
 
        $messageDetails  = DB::connection($this->chat_app)->table('message_details')->select('id','msg_data')->where('msg_type','text')->where('msg_mode','WHATSAPP')->where('msg_data','Hello! Can I get more info on this?')->groupBy('msg_data')->get();

        return view('livewire.enquiry-manager', compact('planDetail','messageDetails'));
    }
}
