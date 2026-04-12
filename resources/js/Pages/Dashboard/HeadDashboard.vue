<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    stats: Object,
    recentLeaveRequests: Array,
    recentAttendances: Array,
    leaveTrends: Object,
});
</script>

<template>
    <Head title="Head Dashboard" />
    
    <AuthenticatedLayout>
<template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Head Dashboard</h2>
                <Link :href="route('employees.index')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition duration-200">View All Employees</Link>
            </div>
        </template>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Total Employees</div>
                        <div class="text-3xl font-bold text-blue-600">{{ stats.totalEmployees }}</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Pending Leaves</div>
                        <div class="text-3xl font-bold text-yellow-600">{{ stats.pendingLeaves }}</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Approved Leaves</div>
                        <div class="text-3xl font-bold text-green-600">{{ stats.approvedLeaves }}</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Today's Attendance</div>
                        <div class="text-3xl font-bold text-purple-600">{{ stats.todayAttendance }}</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6">
                            <h3 class="text-lg font-medium mb-4">Pending Leave Requests</h3>
                            <div v-if="recentLeaveRequests.filter(r => r.status === 'pending').length === 0" class="text-gray-500 text-center py-4">
                                No pending requests
                            </div>
                            <div v-else class="space-y-3">
                                <div v-for="request in recentLeaveRequests.filter(r => r.status === 'pending')" :key="request.id" class="border rounded p-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium">{{ request.employee?.name }}</p>
                                            <p class="text-sm">{{ request.leave_type }} - {{ request.days_requested }} days</p>
                                            <p class="text-sm text-gray-600">{{ request.reason }}</p>
                                        </div>
                                        <div class="space-x-2">
                                            <Link :href="route('leave-requests.update-status', request.id)" method="put" as="button"
                                                :data="{ status: 'approved' }" class="text-green-600 text-sm">Approve</Link>
                                            <Link :href="route('leave-requests.update-status', request.id)" method="put" as="button"
                                                :data="{ status: 'rejected' }" class="text-red-600 text-sm">Reject</Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6">
                            <h3 class="text-lg font-medium mb-4">Today's Attendance</h3>
                            <div v-if="recentAttendances.length === 0" class="text-gray-500 text-center py-4">
                                No attendance records today
                            </div>
                            <div v-else class="space-y-2">
                                <div v-for="attendance in recentAttendances" :key="attendance.id" class="border-b py-2">
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ attendance.employee?.name }}</span>
                                        <span :class="{
                                            'text-green-600': attendance.status === 'present',
                                            'text-yellow-600': attendance.status === 'late',
                                            'text-red-600': attendance.status === 'absent'
                                        }">{{ attendance.status }}</span>
                                    </div>
                                    <div class="text-sm text-gray-500">Check In: {{ attendance.check_in_time || '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>