@extends('layouts.crm')

@section('content')
<div class="space-y-4">

    <!-- Task Manager Accordion -->
    <div x-data="{ open: true }" class="bg-white border rounded-xl shadow" style="background-image: url('https://d3t1ql1vwawnhc.cloudfront.net/adminpanel/carrermate/1014452840571_IMG.jpg');">
        <button @click="open = !open" class="w-full text-left px-6 py-4 bg-blue-100 hover:bg-blue-200 text-blue-800 font-semibold rounded-t-xl flex justify-between items-center">
            <span>📋 Task Manager</span>
            <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <div x-show="open" x-transition class="p-4">
            <livewire:task-manager />
        </div>
    </div>

    <!-- Staff Manager Accordion -->
    <div x-data="{ open: true }" class="bg-white border rounded-xl shadow">
        <button @click="open = !open" class="w-full text-left px-6 py-4 bg-green-100 hover:bg-green-200 text-green-800 font-semibold rounded-t-xl flex justify-between items-center">
            <span>👥 Staff Manager</span>
            <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <div x-show="open" x-transition class="p-4">
            <livewire:staff-manager />
        </div>
    </div>

    <!-- enquiry -->
    <div x-data="{ open: true }" class="bg-white border rounded-xl shadow">
        <button @click="open = !open" class="w-full text-left px-6 py-4 bg-green-100 hover:bg-green-200 text-green-800 font-semibold rounded-t-xl flex justify-between items-center">
            <span>👥 Enquiry</span>
            <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <div x-show="open" x-transition class="p-4">
            <livewire:enquiry-manager />
        </div>
    </div>

</div>

<!-- Dummy Modal Script -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
