<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    leaveRequests: Array,
    todayAttendance: Object,
    pendingLeaveCount: Number,
    remainingLeaveDays: Number,
    thisMonthAttendance: Number,
});
</script>

<template>
    <Head title="Employee Dashboard" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Employee Dashboard</h2>
        </template>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Remaining Leave</div>
                        <div class="text-3xl font-bold text-blue-600">{{ remainingLeaveDays }}</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Pending Requests</div>
                        <div class="text-3xl font-bold text-yellow-600">{{ pendingLeaveCount }}</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">This Month Attendance</div>
                        <div class="text-3xl font-bold text-green-600">{{ thisMonthAttendance }}</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-sm text-gray-500">Today's Status</div>
                        <div class="text-xl font-bold" :class="todayAttendance?.check_out_time ? 'text-green-600' : (todayAttendance?.check_in_time ? 'text-yellow-600' : 'text-red-600')">
                            {{ todayAttendance?.check_out_time ? 'Completed' : (todayAttendance?.check_in_time ? 'Checked In' : 'Not Checked In') }}
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow mb-8">
                    <div class="p-6">
                        <h3 class="text-lg font-medium mb-4">Today's Attendance</h3>
                        <div class="space-x-3">
                            <Link :href="route('attendance.check-in')" method="post" as="button"
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700"
                                :disabled="todayAttendance?.check_in_time">
                                Check In
                            </Link>
                            <Link :href="route('attendance.check-out')" method="post" as="button"
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                                :disabled="!todayAttendance?.check_in_time || todayAttendance?.check_out_time">
                                Check Out
                            </Link>
                        </div>
                        <div v-if="todayAttendance" class="mt-4 text-sm">
                            <p>Check In: {{ todayAttendance.check_in_time || '-' }}</p>
                            <p>Check Out: {{ todayAttendance.check_out_time || '-' }}</p>
                            <p>Status: {{ todayAttendance.status }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium">Recent Leave Requests</h3>
<Link :href="route('leave-requests.create')" class="text-blue-600">+ New Request</Link>
                        </div>
                        <div v-if="leaveRequests.length === 0" class="text-gray-500 text-center py-4">
                            No leave requests yet
                        </div>
                        <div v-else class="space-y-3">
                            <div v-for="request in leaveRequests" :key="request.id" class="border rounded p-3">
                                <div class="flex justify-between">
                                    <div>
                                        <p class="font-medium">{{ request.leave_type.toUpperCase() }}</p>
                                        <p class="text-sm text-gray-600">{{ request.start_date }} to {{ request.end_date }}</p>
                                        <p class="text-sm">{{ request.reason }}</p>
                                    </div>
                                    <span :class="{
                                        'bg-yellow-100 text-yellow-800': request.status === 'pending',
                                        'bg-green-100 text-green-800': request.status === 'approved',
                                        'bg-red-100 text-red-800': request.status === 'rejected'
                                    }" class="px-2 py-1 text-xs rounded-full">
                                        {{ request.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>