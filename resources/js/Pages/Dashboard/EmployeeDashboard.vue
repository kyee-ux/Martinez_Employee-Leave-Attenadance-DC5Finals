<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    leaveRequests: Array,
    todayAttendance: Object,
    pendingLeaveCount: Number,
    remainingLeaveDays: Number,
    thisMonthAttendance: Number,
});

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

const formatTime = (value) => {
    if (!value) return '-';

    if (typeof value === 'string' && !value.includes('T')) {
        return value.slice(0, 5);
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    });
};

const getStatusBadgeClass = (status) => {
    const classes = {
        pending: 'bg-yellow-100 text-yellow-800',
        approved: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800'
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusIcon = (status) => {
    const icons = {
        pending: '⏳',
        approved: '✓',
        rejected: '✗'
    };
    return icons[status] || '•';
};
const checkIn = () => {
    if (props.todayAttendance?.check_in_time) {
        return;
    }

    router.post(route('attendance.check-in'));
};

const checkOut = () => {
    if (!props.todayAttendance?.check_in_time || props.todayAttendance?.check_out_time) {
        return;
    }

    router.post(route('attendance.check-out'));
};
</script>

<template>
    <Head title="Employee Dashboard" />
    
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="font-semibold text-2xl text-gray-800">Employee Dashboard</h2>
                <p class="text-sm text-gray-500 mt-1">Track your attendance and leave requests</p>
            </div>
        </template>
        
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Remaining Leave Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Remaining Leave</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ remainingLeaveDays }}</p>
                                </div>
                                <div class="bg-blue-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-blue-600 h-1.5 rounded-full" :style="{ width: ((remainingLeaveDays / 15) * 100) + '%' }"></div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">15 days annual entitlement</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Requests Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pending Requests</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ pendingLeaveCount }}</p>
                                </div>
                                <div class="bg-yellow-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <p class="text-xs text-gray-500">{{ pendingLeaveCount > 0 ? 'Awaiting approval' : 'No pending requests' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- This Month Attendance Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">This Month Attendance</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ thisMonthAttendance }}</p>
                                </div>
                                <div class="bg-green-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-green-600 h-1.5 rounded-full" :style="{ width: ((thisMonthAttendance / 22) * 100) + '%' }"></div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Days present this month</p>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Status Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Today's Status</p>
                                    <p class="text-xl font-bold mt-2" :class="todayAttendance?.check_out_time ? 'text-green-600' : (todayAttendance?.check_in_time ? 'text-yellow-600' : 'text-red-600')">
                                        {{ todayAttendance?.check_out_time ? 'Completed' : (todayAttendance?.check_in_time ? 'Checked In' : 'Not Checked In') }}
                                    </p>
                                </div>
                                <div :class="{
                                    'bg-green-100': todayAttendance?.check_out_time,
                                    'bg-yellow-100': todayAttendance?.check_in_time && !todayAttendance?.check_out_time,
                                    'bg-red-100': !todayAttendance?.check_in_time
                                }" class="rounded-full p-3">
                                    <svg class="w-6 h-6" :class="{
                                        'text-green-600': todayAttendance?.check_out_time,
                                        'text-yellow-600': todayAttendance?.check_in_time && !todayAttendance?.check_out_time,
                                        'text-red-600': !todayAttendance?.check_in_time
                                    }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <p class="text-xs text-gray-500">{{ todayAttendance?.check_out_time ? 'Great job today!' : (todayAttendance?.check_in_time ? 'Don\'t forget to check out' : 'Start your day by checking in') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Today's Attendance Card -->
                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden mb-8">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Today's Attendance
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-wrap gap-4">
                            <button
                                type="button"
                                @click="checkIn"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white rounded-lg transition duration-200 shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="todayAttendance?.check_in_time">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Check In
                            </button>
                            <button
                                type="button"
                                @click="checkOut"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-lg transition duration-200 shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="!todayAttendance?.check_in_time || todayAttendance?.check_out_time">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Check Out
                            </button>
                        </div>
                        
                        <div v-if="todayAttendance" class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider">Check In Time</p>
                                <p class="text-lg font-semibold text-gray-800">{{ formatTime(todayAttendance.check_in_time) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider">Check Out Time</p>
                                <p class="text-lg font-semibold text-gray-800">{{ formatTime(todayAttendance.check_out_time) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider">Status</p>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="getStatusBadgeClass(todayAttendance.status)">
                                    {{ getStatusIcon(todayAttendance.status) }} {{ todayAttendance.status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Leave Requests Card -->
                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Recent Leave Requests
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">Track your leave applications</p>
                            </div>
                            <Link :href="route('leave-requests.create')" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-700 text-sm font-medium transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                New Request
                            </Link>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div v-if="leaveRequests.length === 0" class="text-center py-8">
                            <div class="bg-gray-50 rounded-full p-4 inline-flex mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">No leave requests yet</p>
                            <p class="text-sm text-gray-400 mt-1">Click "New Request" to apply for leave</p>
                        </div>
                        
                        <div v-else class="space-y-3">
                            <div v-for="request in leaveRequests" :key="request.id" 
                                class="border border-gray-100 rounded-lg p-4 hover:shadow-md transition-all duration-200 hover:border-gray-200">
                                <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs font-medium uppercase">
                                                {{ request.leave_type }}
                                            </span>
                                            <span class="text-xs text-gray-500">{{ request.days_requested }} days</span>
                                        </div>
                                        <p class="text-sm text-gray-700">{{ formatDate(request.start_date) }} → {{ formatDate(request.end_date) }}</p>
                                        <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ request.reason }}</p>
                                    </div>
                                    <div>
                                        <span :class="getStatusBadgeClass(request.status)" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium">
                                            <span>{{ getStatusIcon(request.status) }}</span>
                                            {{ request.status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="leaveRequests.length > 0" class="p-4 border-t border-gray-100 bg-gray-50">
                        <Link :href="route('leave-requests.index')" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium flex items-center justify-center gap-1">
                            View All Leave Requests
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Line clamp utility */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
