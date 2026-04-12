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
</script>

<template>
    <Head title="Attendance" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Attendance Records</h2>
                <div class="space-x-3">
                    <Link href="/attendance/check-in" method="post" as="button" class="bg-green-600 text-white px-4 py-2 rounded-md">
                        Check In
                    </Link>
                    <Link href="/attendance/check-out" method="post" as="button" class="bg-red-600 text-white px-4 py-2 rounded-md">
                        Check Out
                    </Link>
                    <button v-if="isHead" @click="showForm = !showForm" class="bg-indigo-600 text-white px-4 py-2 rounded-md">
                        Manual Entry
                    </button>
                </div>
            </div>
        </template>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="todayAttendance && !isHead" class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="font-medium mb-2">Today's Status</h3>
                    <p>Check In: {{ todayAttendance.check_in_time || '-' }}</p>
                    <p>Check Out: {{ todayAttendance.check_out_time || '-' }}</p>
                    <p>Status: {{ todayAttendance.status }}</p>
                </div>
                
                <div v-if="showForm && isHead" class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="font-medium mb-4">Manual Attendance Entry</h3>
                    <form @submit.prevent="submitAttendance" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <select v-model="formData.employee_id" required class="border rounded p-2">
                                <option value="">Select Employee</option>
                                <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                            </select>
                            <input type="date" v-model="formData.date" required class="border rounded p-2" />
                            <input type="time" v-model="formData.check_in_time" placeholder="Check In" class="border rounded p-2" />
                            <input type="time" v-model="formData.check_out_time" placeholder="Check Out" class="border rounded p-2" />
                            <select v-model="formData.status" class="border rounded p-2">
                                <option value="present">Present</option>
                                <option value="late">Late</option>
                                <option value="absent">Absent</option>
                                <option value="half_day">Half Day</option>
                            </select>
                            <input type="text" v-model="formData.notes" placeholder="Notes" class="border rounded p-2 col-span-2" />
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md">Save</button>
                    </form>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th v-if="isHead" class="px-6 py-3 text-left">Employee</th>
                                    <th class="px-6 py-3 text-left">Date</th>
                                    <th class="px-6 py-3 text-left">Check In</th>
                                    <th class="px-6 py-3 text-left">Check Out</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Hours</th>
                                    <th v-if="isHead" class="px-6 py-3 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="attendance in attendances.data" :key="attendance.id">
                                    <td v-if="isHead" class="px-6 py-4">{{ attendance.employee?.name }}</td>
                                    <td class="px-6 py-4">{{ attendance.date }}</td>
                                    <td class="px-6 py-4">{{ attendance.check_in_time || '-' }}</td>
                                    <td class="px-6 py-4">{{ attendance.check_out_time || '-' }}</td>
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'text-green-600': attendance.status === 'present',
                                            'text-yellow-600': attendance.status === 'late',
                                            'text-red-600': attendance.status === 'absent'
                                        }">{{ attendance.status }}</span>
                                    </td>
                                    <td class="px-6 py-4">{{ attendance.hours_worked || '-' }}</td>
                                    <td v-if="isHead" class="px-6 py-4">
                                        <button @click="deleteAttendance(attendance.id)" class="text-red-600">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>