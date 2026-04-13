<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    attendances: Object,
    employees: Array,
    isHead: Boolean,
    todayAttendance: Object,
});

const showForm = ref(false);
const formData = ref({
    employee_id: '',
    date: '',
    check_in_time: '',
    check_out_time: '',
    status: 'present',
    notes: '',
});

const submitAttendance = () => {
    router.post('/attendance', formData.value);
    showForm.value = false;
};

const deleteAttendance = (id) => {
    if (confirm('Delete this record?')) {
        router.delete(`/attendance/${id}`);
    }
};

const formatDate = (value) => {
    if (!value) return '-';

    if (typeof value === 'string' && !value.includes('T')) {
        return value;
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleDateString('en-CA');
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
        present: 'bg-green-100 text-green-800',
        late: 'bg-yellow-100 text-yellow-800',
        absent: 'bg-red-100 text-red-800',
        half_day: 'bg-blue-100 text-blue-800'
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusIcon = (status) => {
    const icons = {
        present: '✓',
        late: '⏰',
        absent: '✗',
        half_day: '½'
    };
    return icons[status] || '•';
};

const calculateHoursDisplay = (hours) => {
    if (!hours) return '-';
    return `${hours} hrs`;
};
</script>

<template>
    <Head title="Attendance" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800">Attendance Records</h2>
                    <p class="text-sm text-gray-500 mt-1">Track and manage employee attendance</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <!-- Manual Entry Button (Head only) -->
                    <button 
                        v-if="isHead" 
                        @click="showForm = !showForm" 
                        class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-5 py-2.5 rounded-lg transition duration-200 shadow-sm hover:shadow-md flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        {{ showForm ? 'Cancel' : 'Manual Entry' }}
                    </button>
                </div>
            </div>
        </template>
        
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Today's Status Card (Non-head users) -->
                <div v-if="todayAttendance && !isHead" class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 p-6 mb-6 border-l-4 border-indigo-500">
                    <h3 class="font-semibold text-lg mb-4 text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Today's Status
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Check In Time</p>
                            <p class="font-medium text-gray-900 text-lg">{{ formatTime(todayAttendance.check_in_time) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Check Out Time</p>
                            <p class="font-medium text-gray-900 text-lg">{{ formatTime(todayAttendance.check_out_time) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Status</p>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="getStatusBadgeClass(todayAttendance.status)">
                                {{ getStatusIcon(todayAttendance.status) }} {{ todayAttendance.status }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Hours Worked</p>
                            <p class="font-medium text-gray-900 text-lg">{{ todayAttendance.hours_worked || 'In Progress' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Manual Entry Form (Head only) -->
                <div v-if="showForm && isHead" class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 p-6 mb-6">
                    <h3 class="font-semibold text-lg mb-4 text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Manual Attendance Entry
                    </h3>
                    <form @submit.prevent="submitAttendance" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Employee *</label>
                                <select v-model="formData.employee_id" required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                                    <option value="">Select Employee</option>
                                    <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                                <input type="date" v-model="formData.date" required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" />
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Check In Time</label>
                                <input type="time" v-model="formData.check_in_time" placeholder="Check In" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" />
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Check Out Time</label>
                                <input type="time" v-model="formData.check_out_time" placeholder="Check Out" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" />
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select v-model="formData.status" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                                    <option value="present">Present</option>
                                    <option value="late">Late</option>
                                    <option value="absent">Absent</option>
                                    <option value="half_day">Half Day</option>
                                </select>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                                <input type="text" v-model="formData.notes" placeholder="Additional notes..." class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" />
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition duration-200 shadow-sm hover:shadow-md">
                                Save Record
                            </button>
                            <button type="button" @click="showForm = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg transition duration-200">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Attendance Records Table -->
                <div class="bg-white overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300 rounded-xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th v-if="isHead" class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Employee</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Check In</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Check Out</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Hours</th>
                                    <th v-if="isHead" class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr v-for="attendance in attendances.data" :key="attendance.id" class="hover:bg-gray-50 transition-colors duration-200">
                                    <td v-if="isHead" class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-indigo-100 rounded-full w-8 h-8 flex items-center justify-center">
                                                <span class="text-indigo-600 font-semibold text-sm">
                                                    {{ attendance.employee?.name?.charAt(0) || '?' }}
                                                </span>
                                            </div>
                                            <span class="font-medium text-gray-900">{{ attendance.employee?.name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ formatDate(attendance.date) }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ formatTime(attendance.check_in_time) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ formatTime(attendance.check_out_time) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="getStatusBadgeClass(attendance.status)">
                                            <span class="mr-1">{{ getStatusIcon(attendance.status) }}</span>
                                            {{ attendance.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm font-medium text-gray-900">{{ calculateHoursDisplay(attendance.hours_worked) }}</span>
                                        </div>
                                    </td>
                                    <td v-if="isHead" class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <Link :href="`/attendance/${attendance.id}`" 
                                                class="inline-flex items-center gap-1 text-gray-600 hover:text-indigo-600 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                View
                                            </Link>
                                            <Link :href="`/attendance/${attendance.id}/edit`" 
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </Link>
                                            <button @click="deleteAttendance(attendance.id)" 
                                                class="inline-flex items-center gap-1 text-red-600 hover:text-red-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Empty State -->
                                <tr v-if="!attendances.data || attendances.data.length === 0">
                                    <td :colspan="isHead ? 7 : 6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="bg-gray-50 rounded-full p-4">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 font-medium">No attendance records found</p>
                                            <p class="text-sm text-gray-400">{{ isHead ? 'Use manual entry to add records' : 'Check in to start tracking your attendance' }}</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div v-if="attendances.last_page > 1" class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-gray-600">
                            Showing page {{ attendances.current_page }} of {{ attendances.last_page }}
                            <span class="hidden sm:inline"> • {{ attendances.total }} total records</span>
                        </div>
                        <div class="flex gap-2">
                            <Link :href="attendances.prev_page_url" v-if="attendances.prev_page_url" 
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                Previous
                            </Link>
                            <span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm font-medium">
                                {{ attendances.current_page }}
                            </span>
                            <Link :href="attendances.next_page_url" v-if="attendances.next_page_url" 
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
