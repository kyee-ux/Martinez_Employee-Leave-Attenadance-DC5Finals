<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    leaveRequests: Object,
    isHead: Boolean,
    currentUserId: Number,
});

const updateStatus = (id, status) => {
    if (confirm(`Are you sure you want to ${status} this request?`)) {
        router.put(`/leave-requests/${id}/status`, { status });
    }
};

const deleteRequest = (id) => {
    if (confirm('Are you sure?')) {
        router.delete(`/leave-requests/${id}`);
    }
};

const formatDate = (value) => {
    if (!value) return '-';

    if (typeof value === 'string' && !value.includes('T')) {
        const [year, month, day] = value.split('-');
        if (year && month && day) {
            return new Date(Number(year), Number(month) - 1, Number(day)).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            });
        }
        return value;
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const isOwner = (request) => request.employee_id === props.currentUserId;
const isPending = (request) => request.status === 'pending';
const canEdit = (request) => isPending(request) && isOwner(request);
const canDelete = (request) => isPending(request) && (isOwner(request) || props.isHead);
const canModerate = (request) => props.isHead && isPending(request);
const hasActions = (request) => canEdit(request) || canDelete(request) || canModerate(request);
</script>

<template>
    <Head title="Leave Requests" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800">Leave Requests</h2>
                    <p class="text-sm text-gray-500 mt-1">Manage and track employee leave requests</p>
                </div>
             
            </div>
        </template>
        
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300 rounded-xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Employee</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dates</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Days</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr v-for="request in leaveRequests.data" :key="request.id" class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-indigo-100 rounded-full w-8 h-8 flex items-center justify-center">
                                                <span class="text-indigo-600 font-semibold text-sm">
                                                    {{ (request.employee?.name || 'You').charAt(0) }}
                                                </span>
                                            </div>
                                            <span class="font-medium text-gray-900">{{ request.employee?.name || 'You' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                            {{ request.leave_type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-700">
                                            <span class="font-medium">{{ formatDate(request.start_date) }}</span>
                                            <span class="text-gray-400 mx-1">→</span>
                                            <span class="font-medium">{{ formatDate(request.end_date) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="font-semibold text-gray-900">{{ request.days_requested }}</span>
                                            <span class="text-gray-500 text-sm">day{{ request.days_requested !== 1 ? 's' : '' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-yellow-100 text-yellow-800': request.status === 'pending',
                                            'bg-green-100 text-green-800': request.status === 'approved',
                                            'bg-red-100 text-red-800': request.status === 'rejected'
                                        }" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium capitalize">
                                            <span v-if="request.status === 'pending'" class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-1.5"></span>
                                            <span v-if="request.status === 'approved'" class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>
                                            <span v-if="request.status === 'rejected'" class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5"></span>
                                            {{ request.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <Link :href="`/leave-requests/${request.id}`" 
                                                class="inline-flex items-center gap-1 text-gray-600 hover:text-indigo-600 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                View
                                            </Link>
                                            <Link v-if="canEdit(request)" :href="`/leave-requests/${request.id}/edit`" 
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </Link>
                                            <button v-if="canDelete(request)" @click="deleteRequest(request.id)" 
                                                class="inline-flex items-center gap-1 text-red-600 hover:text-red-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Delete
                                            </button>
                                            <button v-if="canModerate(request)" @click="updateStatus(request.id, 'approved')" 
                                                class="inline-flex items-center gap-1 text-green-600 hover:text-green-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Approve
                                            </button>
                                            <button v-if="canModerate(request)" @click="updateStatus(request.id, 'rejected')" 
                                                class="inline-flex items-center gap-1 text-red-600 hover:text-red-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                Reject
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Empty State -->
                                <tr v-if="!leaveRequests.data || leaveRequests.data.length === 0">
                                    <td :colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="bg-gray-50 rounded-full p-4">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 font-medium">No leave requests found</p>
                                            <p class="text-sm text-gray-400">Click "New Request" to create one</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-gray-600">
                            Showing page {{ leaveRequests.current_page }} of {{ leaveRequests.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Link :href="leaveRequests.prev_page_url" v-if="leaveRequests.prev_page_url" 
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                Previous
                            </Link>
                            <span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm font-medium">
                                {{ leaveRequests.current_page }}
                            </span>
                            <Link :href="leaveRequests.next_page_url" v-if="leaveRequests.next_page_url" 
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                Next
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>