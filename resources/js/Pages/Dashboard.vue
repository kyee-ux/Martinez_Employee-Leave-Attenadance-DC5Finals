<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation Bar -->
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-800">📋 Leave & Attendance System</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">{{ $page.props.auth.user.name }}</span>
                        <button @click="logout" class="bg-red-500 text-white px-4 py-2 rounded-md text-sm hover:bg-red-600">
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar + Main Content -->
        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-white shadow-md min-h-screen">
                <div class="p-4">
                    <div class="space-y-2">
                        <Link :href="route('dashboard')" class="block px-4 py-2 rounded-md bg-blue-500 text-white">
                            📊 Dashboard
                        </Link>
                        <Link v-if="$page.props.auth.user.is_admin" :href="route('employees.index')" class="block px-4 py-2 rounded-md hover:bg-gray-200">
                            👥 Employees
                        </Link>
                        <Link :href="route('leaves.index')" class="block px-4 py-2 rounded-md hover:bg-gray-200">
                            📝 Leave Requests
                        </Link>
                        <Link :href="route('attendance.index')" class="block px-4 py-2 rounded-md hover:bg-gray-200">
                            ⏰ Attendance
                        </Link>
                        <Link v-if="$page.props.auth.user.is_admin" :href="route('reports')" class="block px-4 py-2 rounded-md hover:bg-gray-200">
                            📈 Reports
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg shadow-lg p-6 mb-8 text-white">
                    <h2 class="text-2xl font-bold">Welcome back, {{ $page.props.auth.user.name }}! 👋</h2>
                    <p class="mt-2">Here's what's happening with your leave and attendance today.</p>
                </div>

                <!-- Admin Dashboard -->
                <div v-if="$page.props.auth.user.is_admin">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Total Employees</p>
                                    <p class="text-3xl font-bold text-blue-600">{{ total_employees || 0 }}</p>
                                </div>
                                <div class="text-4xl">👥</div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Pending Leaves</p>
                                    <p class="text-3xl font-bold text-yellow-600">{{ pending_leaves || 0 }}</p>
                                </div>
                                <div class="text-4xl">⏳</div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Approved Leaves</p>
                                    <p class="text-3xl font-bold text-green-600">{{ approved_leaves || 0 }}</p>
                                </div>
                                <div class="text-4xl">✅</div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Rejected Leaves</p>
                                    <p class="text-3xl font-bold text-red-600">{{ rejected_leaves || 0 }}</p>
                                </div>
                                <div class="text-4xl">❌</div>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Attendance -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                        <h3 class="text-lg font-semibold mb-4">📌 Today's Attendance</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time In</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time Out</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr v-for="att in today_attendance" :key="att.employee_name">
                                        <td class="px-6 py-4">{{ att.employee_name }}</td>
                                        <td class="px-6 py-4">
                                            <span :class="getStatusBadge(att.status)" class="px-2 py-1 rounded-full text-xs">
                                                {{ att.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">{{ att.time_in || '--:--' }}</td>
                                        <td class="px-6 py-4">{{ att.time_out || '--:--' }}</td>
                                    </tr>
                                    <tr v-if="!today_attendance?.length">
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No attendance records for today</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Employee Dashboard -->
                <div v-else>
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Pending Leaves</p>
                                    <p class="text-3xl font-bold text-yellow-600">{{ pending_leave_count || 0 }}</p>
                                </div>
                                <div class="text-4xl">⏳</div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Approved Leaves</p>
                                    <p class="text-3xl font-bold text-green-600">{{ approved_leave_count || 0 }}</p>
                                </div>
                                <div class="text-4xl">✅</div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Total Leave Days</p>
                                    <p class="text-3xl font-bold text-purple-600">{{ total_leave_days || 0 }}</p>
                                </div>
                                <div class="text-4xl">📅</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                        <h3 class="text-lg font-semibold mb-4">⚡ Quick Actions</h3>
                        <div class="flex space-x-4">
                            <Link :href="route('leaves.create')" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                                Request Leave
                            </Link>
                            <Link :href="route('attendance.index')" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                                Time In/Out
                            </Link>
                        </div>
                    </div>

                    <!-- My Recent Leaves -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold mb-4">📝 My Recent Leaves</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dates</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr v-for="leave in my_leaves" :key="leave.id">
                                        <td class="px-6 py-4">{{ leave.start_date }} → {{ leave.end_date }}</td>
                                        <td class="px-6 py-4">{{ leave.reason }}</td>
                                        <td class="px-6 py-4">
                                            <span :class="getStatusBadge(leave.status)" class="px-2 py-1 rounded-full text-xs">
                                                {{ leave.status }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="!my_leaves?.length">
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No leave requests found</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';

// Props from DashboardController
defineProps({
    total_employees: Number,
    pending_leaves: Number,
    approved_leaves: Number,
    rejected_leaves: Number,
    today_attendance: Array,
    recent_leaves: Array,
    my_leaves: Array,
    pending_leave_count: Number,
    approved_leave_count: Number,
    total_leave_days: Number,
});

const getStatusBadge = (status) => {
    const badges = {
        pending: 'bg-yellow-100 text-yellow-800',
        approved: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800',
        present: 'bg-green-100 text-green-800',
        absent: 'bg-red-100 text-red-800',
        late: 'bg-orange-100 text-orange-800',
        on_leave: 'bg-blue-100 text-blue-800',
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const logout = () => {
    router.post(route('logout'));
};
</script>