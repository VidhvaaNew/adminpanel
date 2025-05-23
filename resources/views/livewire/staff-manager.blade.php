<div class="p-4">
    <h2 class="text-2xl font-bold mb-4 text-center" style="background: #f08c8c33; padding: inherit;  border-radius: 25px 25px 0px 0px; position: relative; top: 20px;">Staff Manager</h2>

    <form wire:submit.prevent="{{ $staffIdBeingEdited ? 'updateStaff' : 'createStaff' }}" class="mb-6" style="border-radius: 25px 25px 0px 0px; padding:inherit;  box-shadow: 0px 0px 10px grey;">
        <input wire:model.lazy="user_name" type="text" placeholder="User Name" class="border p-2 rounded w-full mb-2" style="color: black; background-color: azure;">
        
        <input wire:model.lazy="user_pwd" type="text" placeholder="Password" class="border p-2 rounded w-full mb-2" style="color: black; background-color: azure;">

        <!-- Status Radio Buttons -->
        <div class="mb-2">
            <label class="mr-4">
                <input type="radio" wire:model="user_status" value="1"> Active
            </label>
            <label>
                <input type="radio" wire:model="user_status" value="2"> Inactive
            </label>
        </div>

        <!-- <input wire:model.lazy="user_mode" type="text" placeholder="User Mode" class="border p-2 rounded w-full mb-2"> -->
         <select wire:model="user_mode" class="border p-2 rounded w-full mb-4" style="color: black; background-color: azure;">
            <option value="">-- Select Mode --</option>
            <option value="STAFF">Staff</option>
            <option value="ADMIN">Admin</option>
        </select>


        <!-- User Role Dropdown -->
        <select wire:model="user_role" class="border p-2 rounded w-full mb-4" style="color: black; background-color: azure;" >
            <option value="">-- Select Role --</option>
            <option value="TELECALLING">Telecalling</option>
            <option value="SALES">Sales</option>
            <option value="SUPPORT">Support</option>
            <option value="ADMIN">Admin</option>
        </select>

        <!-- Buttons -->
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            {{ $staffIdBeingEdited ? 'Update Staff' : 'Create Staff' }}
        </button>

        @if ($staffIdBeingEdited)
            <button type="button" wire:click="resetInputs" class="ml-2 text-gray-500">Cancel</button>
        @endif
    </form>

    <input wire:model.debounce.300ms="search" type="text" placeholder="Search..." class="border p-2 rounded w-full mb-4">

    <table class="table align-items-center mb-0">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1">User Name</th>
                        <th class="border px-2 py-1">Password</th>
                        <th class="border px-2 py-1">Status</th>
                        <th class="border px-2 py-1">Mode</th>
                        <th class="border px-2 py-1">Role</th>
                        <th class="border px-2 py-1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffs as $staff)
                        <tr>
                            <td class="border px-2 py-1">{{ $staff->user_name }}</td>
                            <td class="border px-2 py-1">{{ $staff->user_pwd }}</td>
                            <td class="border px-2 py-1">
                                {{ $staff->user_status == 1 ? 'Active' : 'Inactive' }}
                            </td>
                            <td class="border px-2 py-1">{{ $staff->user_mode }}</td>
                            <td class="border px-2 py-1">{{ $staff->user_role }}</td>
                            <td class="border px-3 py-2 text-center">
                                                   <button wire:click="setEditStaff({{ $staff->id }})" class="text-blue-600 hover:text-blue-800">
                                                       ✏️
                                                   </button>
                                                   <button wire:click="confirmDelete({{ $staff->id }})" class="ml-2 text-red-600 hover:text-red-800">
                                                       🗑️
                                                   </button>
                                               </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

    <div class="mt-4">
        {{ $staffs->links() }}
    </div>

    <!-- Confirmation Modal -->
    @if ($confirmingStaffDeletion)
        <div class="fixed inset-0 bg-gray-700 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded shadow-lg w-1/3">
                <h3 class="text-lg font-bold mb-4">Are you sure you want to delete this task?</h3>
                <div class="flex justify-end">
                    <button wire:click="deleteTask" class="bg-red-600 text-white px-4 py-2 rounded mr-2">Yes, Delete</button>
                    <button wire:click="$set('confirmingStaffDeletion', false)" class="px-4 py-2 rounded border">Cancel</button>
                </div>
            </div>
        </div>
    @endif
</div>
