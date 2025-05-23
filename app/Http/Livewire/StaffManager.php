<?php

namespace App\Http\Livewire;
use DB;
use Livewire\Component;
use Livewire\WithPagination;

/*
class StaffManager extends Component
{   
    private $staffDB = "staff-db";
    public $user_name, $user_pwd, $user_status,$user_mode, $user_role;
    public $staffIdBeingEdited = null;

    protected $rules = [
        'user_name'   => 'required|string',
        'user_pwd'    => 'required|string',
        'user_status' => 'required',
        'user_mode'   => 'required',
        'user_role'   => 'required',
    ];

    public function createStaff()
    {
        $this->validate();
        DB::connection($this->staffDB)->table('staff')->insert([
            'user_name'   => $this->user_name,
            'user_pwd'    => $this->user_pwd,
            'user_status' => $this->user_status,
            'user_mode'   => $this->user_mode,
            'user_role'   => $this->user_role,
        ]);

        $this->resetInputs();
    }

    public function setEditStaff($id)
    {
        $staff =  DB::connection($this->staffDB)->table('staff')->where('id', $id)->first();
        $this->staffIdBeingEdited = $id;
        $this->user_name   = $staff->user_name;
        $this->user_pwd    = $staff->user_pwd;
        $this->user_status = $staff->user_status;
        $this->user_mode   = $staff->user_mode;
        $this->user_role   = $staff->user_role;
    }

    public function updateStaff()
    {
        $this->validate();
        DB::connection($this->staffDB)->table('staff')->where('id', $this->staffIdBeingEdited)->update([
            'user_name'   => $this->user_name,
            'user_pwd'    => $this->user_pwd,
            'user_status' => $this->user_status,
            'user_mode'   => $this->user_mode,
            'user_role'   => $this->user_role,
        ]);

        $this->resetInputs();
    }

    public function deleteStaff($id)
    {
        DB::connection($this->staffDB)->table('staff')->where('id', $id)->delete();
    }

    public function resetInputs()
    {
        $this->user_name            = '';
        $this->user_pwd             = '';
        $this->user_status          = '';
        $this->user_mode            = '';
        $this->user_role            = '';
        $this->staffIdBeingEdited   = null;
    }

    public function render()
    {
        return view('livewire.staff-manager', [
            'staffs' => DB::connection($this->staffDB)->table('staff')->whereIn('user_role', ['TELECALLING', 'SUPPORT'])->where('user_status',1)->latest()->paginate(5),
        ]);
    }
*/
    class StaffManager extends Component
{
    private $staffDB = "staff-db";
    use WithPagination;

    public $user_name, $user_pwd, $user_status,$user_mode, $user_role;
    public $staffIdBeingEdited = null;
    public $confirmingStaffDeletion = false;
    public $staffIdToDelete = null;
    public $search = '';

    protected $rules = [
        'user_name'   => 'required|string',
        'user_pwd'    => 'required|string',
        'user_status' => 'required',
        'user_mode'   => 'required',
        'user_role'   => 'required',
    ];

    public function createStaff()
    {
        $this->validate();
        DB::connection($this->staffDB)->table('staff')->insert([
            'user_name'   => $this->user_name,
            'user_pwd'    => $this->user_pwd,
            'user_status' => $this->user_status,
            'user_mode'   => $this->user_mode,
            'user_role'   => $this->user_role,
        ]);

        $this->resetInputs();
    }

    public function setEditStaff($id)
    {
        $staff =  DB::connection($this->staffDB)->table('staff')->where('id', $id)->first();
        $this->staffIdBeingEdited = $id;
        $this->user_name   = $staff->user_name;
        $this->user_pwd    = $staff->user_pwd;
        $this->user_status = $staff->user_status;
        $this->user_mode   = $staff->user_mode;
        $this->user_role   = $staff->user_role;
    }

    public function updateStaff()
    {
        $this->validate();
        DB::connection($this->staffDB)->table('staff')->where('id', $this->staffIdBeingEdited)->update([
            'user_name'   => $this->user_name,
            'user_pwd'    => $this->user_pwd,
            'user_status' => $this->user_status,
            'user_mode'   => $this->user_mode,
            'user_role'   => $this->user_role,
        ]);

        $this->resetInputs();
    }

    public function confirmDelete($id)
    {
        $this->confirmingStaffDeletion = true;
        $this->staffIdToDelete = $id;
    }

    public function deleteStaff()
    {
        DB::connection($this->staffDB)->table('staff')->where('id', $this->staffIdToDelete)->delete();
        $this->confirmingStaffDeletion = false;
        $this->staffIdToDelete = null;
    }

    public function resetInputs()
    {
        $this->user_name            = '';
        $this->user_pwd             = '';
        $this->user_status          = '';
        $this->user_mode            = '';
        $this->user_role            = '';
        $this->staffIdBeingEdited   = null;
    }

    public function render()
    {
        $staffs = DB::connection($this->staffDB)->table('staff')
            ->whereIn('user_role', ['TELECALLING', 'SUPPORT'])
            ->where('user_status',1)
            ->where('user_name', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(5);

        return view('livewire.staff-manager', compact('staffs'));
    }

}