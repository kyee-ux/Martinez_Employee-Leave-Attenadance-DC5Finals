<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    employee: Object,
    statistics: Object,
});
</script>

<template>
    <Head :title="employee.name" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">{{ employee.name }}</h2>
                <Link href="/employees" class="text-indigo-600">← Back to Employees</Link>
            </div>
        </template>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Employee Info -->
                    <div class="lg:col-span-1 bg-white rounded-lg shadow p-6">
                        <h3 class="font-medium text-lg mb-4">Employee Information</h3>
                        <div class="space-y-3">
                            <p><strong>ID:</strong> {{ employee.employee_id }}</p>
                            <p><strong>Name:</strong> {{ employee.name }}</p>
                            <p><strong>Email:</strong> {{ employee.email }}</p>
                            <p><strong>Position:</strong> {{ employee.position }}</p>
                            <p><strong>Department:</strong> {{ employee.department }}</p>
                            <p><strong>Phone:</strong> {{ employee.phone || '-' }}</p>
<p><strong>Hire Date:</strong> {{ new Date(employee.hire_date).toLocaleDateString() }}</p>
                            <p><strong>Role:</strong> {{ employee.role }}</p>
                            <p><strong>Status:</strong> {{ employee.employment_status }}</p>
                        </div>
                    </div>
                    
                    <!-- Statistics -->
                    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                        <h3 class="font-medium text-lg mb-4">Statistics</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div class="text-center p-3 bg-gray-50 rounded">
                                <div class="text-2xl font-bold text-blue-600">{{ statistics.total_leaves }}</div>
                                <div class="text-sm text-gray-600">Total Leaves</div>
                            </div>
                            <div class="text-center p-3 bg-gray-50 rounded">
                                <div class="text-2xl font-bold text-green-600">{{ statistics.approved_leaves }}</div>
                                <div class="text-sm text-gray-600">Approved</div>
                            </div>
                            <div class="text-center p-3 bg-gray-50 rounded">
                                <div class="text-2xl font-bold text-yellow-600">{{ statistics.pending_leaves }}</div>
                                <div class="text-sm text-gray-600">Pending</div>
                            </div>
                            <div class="text-center p-3 bg-gray-50 rounded">
                                <div class="text-2xl font-bold text-purple-600">{{ statistics.attendance_rate }}%</div>
                                <div class="text-sm text-gray-600">Attendance Rate</div>
                            </div>
                        </div>
                        
                        <h4 class="font-medium mb-2">Recent Leave Requests</h4>
                        <div v-if="employee.leave_requests?.length === 0" class="text-gray-500 text-center py-4">
                            No leave requests
                        </div>
                        <div v-else class="space-y-2 mb-6">
                            <div v-for="request in employee.leave_requests" :key="request.id" class="border-b py-2">
                                <div class="flex justify-between">
                                    <span>{{ request.leave_type }} - {{ request.days_requested }} days</span>
                                    <span :class="{
                                        'text-yellow-600': request.status === 'pending',
                                        'text-green-600': request.status === 'approved',
                                        'text-red-600': request.status === 'rejected'
                                    }">{{ request.status }}</span>
                                </div>
<div class="text-sm text-gray-500">{{ new Date(request.start_date).toLocaleDateString() }} to {{ new Date(request.end_date).toLocaleDateString() }}</div>
                            </div>
                        </div>
                        
                        <h4 class="font-medium mb-2">Recent Attendance</h4>
                        <div v-if="employee.attendances?.length === 0" class="text-gray-500 text-center py-4">
                            No attendance records
                        </div>
                        <div v-else class="space-y-2">
                            <div v-for="attendance in employee.attendances" :key="attendance.id" class="border-b py-2">
                                <div class="flex justify-between">
<span>{{ new Date(attendance.date).toLocaleDateString() }}</span>
                                    <span :class="{
                                        'text-green-600': attendance.status === 'present',
                                        'text-yellow-600': attendance.status === 'late',
                                        'text-red-600': attendance.status === 'absent'
                                    }">{{ attendance.status }}</span>
                                </div>
                                <div class="text-sm text-gray-500">In: {{ attendance.check_in_time || '-' }} | Out: {{ attendance.check_out_time || '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>