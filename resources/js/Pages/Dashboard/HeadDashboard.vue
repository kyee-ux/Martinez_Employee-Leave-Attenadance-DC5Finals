<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    stats: Object,
    recentLeaveRequests: Array,
    recentAttendances: Array,
    leaveTrends: Object,
});

// Helper function to safely check if route exists
const safeRoute = (routeName, params = {}) => {
    try {
        // Check if route exists in window.Ziggy
        if (window.Ziggy && window.Ziggy.routes && window.Ziggy.routes[routeName]) {
            return route(routeName, params);
        }
        return '#';
    } catch (e) {
        console.warn(`Route "${routeName}" not found`);
        return '#';
    }
};
</script>

<template>
    <Head title="Head Dashboard" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800">Dashboard</h2>
                    <p class="text-sm text-gray-500 mt-1">Welcome back! Here's what's happening today.</p>
                </div>
             
            </div>
        </template>
        
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Employees Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Employees</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ stats?.totalEmployees || 0 }}</p>
                                </div>
                                <div class="bg-blue-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Leaves Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pending Leaves</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ stats?.pendingLeaves || 0 }}</p>
                                </div>
                                <div class="bg-yellow-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-yellow-600 h-1.5 rounded-full" :style="{ width: ((stats?.pendingLeaves || 0) / ((stats?.pendingLeaves || 0) + (stats?.approvedLeaves || 0) + 1) * 100) + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Approved Leaves Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Approved Leaves</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ stats?.approvedLeaves || 0 }}</p>
                                </div>
                                <div class="bg-green-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-green-600 h-1.5 rounded-full" :style="{ width: ((stats?.approvedLeaves || 0) / ((stats?.pendingLeaves || 0) + (stats?.approvedLeaves || 0) + 1) * 100) + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Attendance Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Today's Attendance</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ stats?.todayAttendance || 0 }}</p>
                                </div>
                                <div class="bg-purple-100 rounded-full p-3">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-purple-600 h-1.5 rounded-full" :style="{ width: ((stats?.todayAttendance || 0) / (stats?.totalEmployees || 1) * 100) + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts and Requests Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Pending Leave Requests Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">Pending Leave Requests</h3>
                                    <p class="text-sm text-gray-500 mt-1">Requests awaiting your approval</p>
                                </div>
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-1 rounded-full">
                                    {{ (recentLeaveRequests || []).filter(r => r?.status === 'pending').length }} Pending
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6 max-h-96 overflow-y-auto">
                            <div v-if="(recentLeaveRequests || []).filter(r => r?.status === 'pending').length === 0" class="text-center py-8">
                                <div class="bg-gray-50 rounded-full p-4 inline-flex mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500">No pending requests</p>
                                <p class="text-sm text-gray-400 mt-1">All caught up!</p>
                            </div>
                            
                            <div v-else class="space-y-4">
                                <div v-for="request in (recentLeaveRequests || []).filter(r => r?.status === 'pending')" :key="request.id" 
                                    class="border border-gray-100 rounded-lg p-4 hover:shadow-md transition-all duration-200 hover:border-gray-200">
                                    <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <div class="bg-indigo-100 rounded-full w-8 h-8 flex items-center justify-center">
                                                    <span class="text-indigo-600 font-semibold text-sm">
                                                        {{ request.employee?.name?.charAt(0) || '?' }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-800">{{ request.employee?.name || 'Unknown' }}</p>
                                                    <p class="text-xs text-gray-500">{{ request.employee?.position || 'Employee' }}</p>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-2 space-y-1">
                                                <div class="flex items-center gap-2 text-sm">
                                                    <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs font-medium">{{ request.leave_type || 'Leave' }}</span>
                                                    <span class="text-gray-600">{{ request.days_requested || 0 }} days</span>
                                                </div>
                                                <p class="text-sm text-gray-600 line-clamp-2">{{ request.reason || 'No reason provided' }}</p>
                                                <p class="text-xs text-gray-400">{{ request.created_at ? new Date(request.created_at).toLocaleDateString() : 'Recent' }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex gap-2 w-full sm:w-auto">
                                            <Link :href="route('leave-requests.update-status', request.id)" method="put" as="button"
                                                :data="{ status: 'approved' }" 
                                                class="flex-1 sm:flex-none bg-green-50 hover:bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center justify-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Approve
                                            </Link>
                                            <Link :href="route('leave-requests.update-status', request.id)" method="put" as="button"
                                                :data="{ status: 'rejected' }" 
                                                class="flex-1 sm:flex-none bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center justify-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                Reject
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Today's Attendance Card -->
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">Today's Attendance</h3>
                                    <p class="text-sm text-gray-500 mt-1">Employee check-ins for today</p>
                                </div>
                                <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-1 rounded-full">
                                    {{ (recentAttendances || []).length }} Records
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6 max-h-96 overflow-y-auto">
                            <div v-if="(recentAttendances || []).length === 0" class="text-center py-8">
                                <div class="bg-gray-50 rounded-full p-4 inline-flex mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500">No attendance records</p>
                                <p class="text-sm text-gray-400 mt-1">No one has checked in yet today</p>
                            </div>
                            
                            <div v-else class="space-y-3">
                                <div v-for="attendance in recentAttendances" :key="attendance.id" 
                                    class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                    <div class="flex items-center gap-3 flex-1">
                                        <div class="bg-gray-100 rounded-full w-10 h-10 flex items-center justify-center">
                                            <span class="text-gray-600 font-semibold text-sm">
                                                {{ attendance.employee?.name?.charAt(0) || '?' }}
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-800">{{ attendance.employee?.name || 'Unknown' }}</p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-xs text-gray-500">Check In:</span>
                                                <span class="text-xs font-medium text-gray-700">{{ attendance.check_in_time || 'Not checked in' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <span :class="{
                                            'bg-green-100 text-green-700': attendance.status === 'present',
                                            'bg-yellow-100 text-yellow-700': attendance.status === 'late',
                                            'bg-red-100 text-red-700': attendance.status === 'absent',
                                            'bg-gray-100 text-gray-700': !attendance.status
                                        }" class="px-3 py-1 rounded-full text-xs font-medium capitalize">
                                            {{ attendance.status || 'pending' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border-t border-gray-100 bg-gray-50">
                            <Link :href="route('attendance.index')" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium flex items-center justify-center gap-1">
                                View All Attendance Records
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

<style scoped>
/* Custom scrollbar for better UX */
.max-h-96::-webkit-scrollbar {
    width: 6px;
}

.max-h-96::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.max-h-96::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.max-h-96::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Line clamp utility */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
