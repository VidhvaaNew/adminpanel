<div class="p-4">
    <h2 class="text-2xl font-bold mb-4 text-center" style="background: #c1e0f5; padding: inherit;  border-radius: 25px 25px 0px 0px; position: relative; top: 20px;">Task Manager</h2>

    <form wire:submit.prevent="{{ $taskIdBeingEdited ? 'updateTask' : 'createTask' }}" class="mb-4" style="border-radius: 25px 25px 0px 0px; padding:inherit;  box-shadow: 0px 0px 10px grey;">
        <input wire:model.lazy="title" type="text" placeholder="Title" class="border p-2 rounded w-full mb-2" style="color: black; background-color: azure;">
        <input wire:model.lazy="date" type="date" class="border p-2 rounded w-full mb-2" style="color: black; background-color: azure;">
       <!--  <input wire:model.lazy="assigned_to" type="text" placeholder="Assigned To" class="border p-2 rounded w-full mb-2" style="color: black;background-color: azure;"> -->

        <select wire:model.lazy="assigned_to" class="border p-2 rounded w-full mb-2">
            <option value="">-- Select Staff --</option>
            @foreach ($staffList as $staff)
                <option value="{{ $staff->id }}">{{ $staff->user_name }}</option>
            @endforeach
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            {{ $taskIdBeingEdited ? 'Update Task' : 'Create Task' }}
        </button>

        @if ($taskIdBeingEdited)
            <button type="button" wire:click="resetInputs" class="ml-2 text-gray-500">Cancel</button>
        @endif
    </form>

    <input wire:model.debounce.300ms="search" type="text" placeholder="Search..." class="border p-2 rounded w-full mb-4">

    <table class="table align-items-center mb-0">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2">Title</th>
                <th class="border px-3 py-2">Date</th>
                <th class="border px-3 py-2">Assigned To</th>
                <th class="border px-3 py-2 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tasks as $task)
                <tr class="hover:bg-gray-50">
                    <td class="border px-3 py-2">{{ $task->title }}</td>
                    <td class="border px-3 py-2">{{ $task->date }}</td>
                    <td class="border px-3 py-2">{{ $task->assigned_to }}</td>
                    <td class="border px-3 py-2 text-center">
                        <button wire:click="setEditTask({{ $task->id }})" class="text-blue-600 hover:text-blue-800">
                            ✏️
                        </button>
                        <button wire:click="confirmDelete({{ $task->id }})" class="ml-2 text-red-600 hover:text-red-800">
                            🗑️
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">No tasks found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $tasks->links() }}
    </div>

    <!-- Confirmation Modal -->
    @if ($confirmingTaskDeletion)
        <div class="fixed inset-0 bg-gray-700 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded shadow-lg w-1/3">
                <h3 class="text-lg font-bold mb-4">Are you sure you want to delete this task?</h3>
                <div class="flex justify-end">
                    <button wire:click="deleteTask" class="bg-red-600 text-white px-4 py-2 rounded mr-2">Yes, Delete</button>
                    <button wire:click="$set('confirmingTaskDeletion', false)" class="px-4 py-2 rounded border">Cancel</button>
                </div>
            </div>
        </div>
    @endif
</div>
