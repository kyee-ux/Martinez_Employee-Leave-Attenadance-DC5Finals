<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    leaveRequests: Object,
    isHead: Boolean,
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
</script>

<template>
    <Head title="Leave Requests" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Leave Requests</h2>
                <Link href="/leave-requests/create" class="bg-indigo-600 text-white px-4 py-2 rounded-md">+ New Request</Link>
            </div>
        </template>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Employee</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Dates</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Days</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="request in leaveRequests.data" :key="request.id">
                                    <td class="px-6 py-4">{{ request.employee?.name || 'You' }}</td>
 <td class="px-6 py-4 capitalize">{{ request.leave_type }}</td>
                                    <td class="px-6 py-4 text-sm">{{ new Date(request.start_date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) }} - {{ new Date(request.end_date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) }}</td>
                                    <td class="px-6 py-4">{{ request.days_requested }}</td>
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-yellow-100 text-yellow-800': request.status === 'pending',
                                            'bg-green-100 text-green-800': request.status === 'approved',
                                            'bg-red-100 text-red-800': request.status === 'rejected'
                                        }" class="px-2 py-1 text-xs rounded-full">
                                            {{ request.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <Link v-if="request.status === 'pending'" :href="`/leave-requests/${request.id}/edit`" class="text-blue-600">Edit</Link>
                                        <button v-if="request.status === 'pending'" @click="deleteRequest(request.id)" class="text-red-600">Delete</button>
                                        <template v-if="isHead && request.status === 'pending'">
                                            <button @click="updateStatus(request.id, 'approved')" class="text-green-600">Approve</button>
                                            <button @click="updateStatus(request.id, 'rejected')" class="text-red-600">Reject</button>
                                        </template>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="px-6 py-4 border-t">
                        <Link :href="leaveRequests.prev_page_url" v-if="leaveRequests.prev_page_url" class="mr-2">Previous</Link>
                        <span>Page {{ leaveRequests.current_page }} of {{ leaveRequests.last_page }}</span>
                        <Link :href="leaveRequests.next_page_url" v-if="leaveRequests.next_page_url" class="ml-2">Next</Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>