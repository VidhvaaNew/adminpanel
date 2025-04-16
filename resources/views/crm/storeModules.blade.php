@extends('layouts.crm')

@section('content')
<div class="max-w-7xl mx-auto space-y-12">
    <!-- Page Header -->

     <!-- Activities Section -->
     <div class="bg-gradient-to-r from-purple-100 to-purple-200 shadow-md rounded-2xl overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 border-b border-purple-300">
            <h2 class="text-2xl font-semibold text-purple-800">Tasks</h2>
            <!-- Align button to the right -->
            <button onclick="toggleModal('activityModal')"
                class="bg-white text-purple-700 hover:bg-purple-100 border border-purple-500 font-semibold px-4 py-2 rounded-lg shadow-md transition-all ml-auto">
                + Add Tasks
            </button>
        </div>
        <!-- Add scrollable area with fixed height -->
        <div class="overflow-y-auto max-h-80 bg-white">
            <table class="min-w-full text-sm text-gray-800 divide-y divide-gray-300">
                <thead class="bg-purple-50 text-left text-xs text-purple-700 uppercase">
                    <tr>
                        <th class="py-3 px-6">Title</th>
                        <th class="py-3 px-6">Date</th>
                        <th class="py-3 px-6">Assigned To</th>
                        <th class="py-3 px-6">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-purple-50">
                        <td class="px-6 py-4">Call with Alice</td>
                        <td class="px-6 py-4">2025-04-20</td>
                        <td class="px-6 py-4">John</td>
                        <td class="px-6 py-4"><a href="#" class="text-purple-600 hover:underline">Edit</a></td>
                    </tr>
                    <tr class="hover:bg-purple-50">
                        <td class="px-6 py-4">Follow-up Email</td>
                        <td class="px-6 py-4">2025-04-21</td>
                        <td class="px-6 py-4">Sarah</td>
                        <td class="px-6 py-4"><a href="#" class="text-purple-600 hover:underline">Edit</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Leads Section -->
    <div class="bg-gradient-to-r from-blue-100 to-blue-200 shadow-md rounded-2xl overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 border-b border-blue-300">
            <h2 class="text-2xl font-semibold text-blue-800">Leads</h2>
            <!-- Align button to the right -->
            <button onclick="toggleModal('leadModal')"
                class="bg-white text-blue-700 hover:bg-blue-100 border border-blue-500 font-semibold px-4 py-2 rounded-lg shadow-md transition-all ml-auto">
                + Add Lead
            </button>
        </div>
        <!-- Add scrollable area with fixed height -->
        <div class="overflow-y-auto max-h-80 bg-white">
            <table class="min-w-full text-sm text-gray-800 divide-y divide-gray-300">
                <thead class="bg-blue-50 text-left text-xs text-blue-700 uppercase">
                    <tr>
                        <th class="py-3 px-6">Name</th>
                        <th class="py-3 px-6">Source</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-blue-50">
                        <td class="px-6 py-4">Charlie Davis</td>
                        <td class="px-6 py-4">Website</td>
                        <td class="px-6 py-4">
                            <span class="bg-yellow-200 text-yellow-800 text-xs px-3 py-1 rounded-full">New</span>
                        </td>
                        <td class="px-6 py-4"><a href="#" class="text-blue-600 hover:underline">Follow Up</a></td>
                    </tr>
                    <tr class="hover:bg-blue-50">
                        <td class="px-6 py-4">Dana Lee</td>
                        <td class="px-6 py-4">Referral</td>
                        <td class="px-6 py-4">
                            <span class="bg-green-200 text-green-800 text-xs px-3 py-1 rounded-full">Contacted</span>
                        </td>
                        <td class="px-6 py-4"><a href="#" class="text-blue-600 hover:underline">Follow Up</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


    <!-- Contacts Section -->
    <div class="bg-gradient-to-r from-pink-100 to-pink-200 shadow-md rounded-2xl overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 border-b border-pink-300">
            <h2 class="text-2xl font-semibold text-pink-800">Customers</h2>
            <!-- Align button to the right -->
            <button onclick="toggleModal('contactModal')"
                class="bg-white text-pink-700 hover:bg-pink-100 border border-pink-500 font-semibold px-4 py-2 rounded-lg shadow-md transition-all ml-auto">
                + Add Contact
            </button>
        </div>
        <!-- Add scrollable area with fixed height -->
        <div class="overflow-y-auto max-h-80 bg-white">
            <table class="min-w-full text-sm text-gray-800 divide-y divide-gray-300">
                <thead class="bg-pink-50 text-left text-xs text-pink-700 uppercase">
                    <tr>
                        <th class="py-3 px-6">Name</th>
                        <th class="py-3 px-6">Email</th>
                        <th class="py-3 px-6">Phone</th>
                        <th class="py-3 px-6">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-pink-50">
                        <td class="px-6 py-4">Alice Johnson</td>
                        <td class="px-6 py-4">alice@example.com</td>
                        <td class="px-6 py-4">+1 555-1234</td>
                        <td class="px-6 py-4"><a href="#" class="text-pink-600 hover:underline">Edit</a></td>
                    </tr>
                    <tr class="hover:bg-pink-50">
                        <td class="px-6 py-4">Bob Smith</td>
                        <td class="px-6 py-4">bob@example.com</td>
                        <td class="px-6 py-4">+1 555-5678</td>
                        <td class="px-6 py-4"><a href="#" class="text-pink-600 hover:underline">Edit</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

     <!-- Activities Section -->
     <div class="bg-gradient-to-r from-purple-100 to-purple-200 shadow-md rounded-2xl overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 border-b border-purple-300">
            <h2 class="text-2xl font-semibold text-purple-800">Enquiry</h2>
            <!-- Align button to the right -->
            <button onclick="toggleModal('activityModal')"
                class="bg-white text-purple-700 hover:bg-purple-100 border border-purple-500 font-semibold px-4 py-2 rounded-lg shadow-md transition-all ml-auto">
                + Add Activity
            </button>
        </div>
        <!-- Add scrollable area with fixed height -->
        <div class="overflow-y-auto max-h-80 bg-white">
            <table class="min-w-full text-sm text-gray-800 divide-y divide-gray-300">
                <thead class="bg-purple-50 text-left text-xs text-purple-700 uppercase">
                    <tr>
                        <th class="py-3 px-6">Title</th>
                        <th class="py-3 px-6">Date</th>
                        <th class="py-3 px-6">Assigned To</th>
                        <th class="py-3 px-6">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-purple-50">
                        <td class="px-6 py-4">Call with Alice</td>
                        <td class="px-6 py-4">2025-04-20</td>
                        <td class="px-6 py-4">John</td>
                        <td class="px-6 py-4"><a href="#" class="text-purple-600 hover:underline">Edit</a></td>
                    </tr>
                    <tr class="hover:bg-purple-50">
                        <td class="px-6 py-4">Follow-up Email</td>
                        <td class="px-6 py-4">2025-04-21</td>
                        <td class="px-6 py-4">Sarah</td>
                        <td class="px-6 py-4"><a href="#" class="text-purple-600 hover:underline">Edit</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


   
</div>

<!-- Dummy Modal Script -->
<script>
function toggleModal(id) {
    alert('Open modal: ' + id);
}
</script>
@endsection
