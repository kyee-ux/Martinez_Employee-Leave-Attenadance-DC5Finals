<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    attendance: Object,
    employees: Array,
});

const form = useForm({
    employee_id: props.attendance.employee_id,
    date: props.attendance.date,
    check_in_time: props.attendance.check_in_time?.slice(0, 5) || '',
    check_out_time: props.attendance.check_out_time?.slice(0, 5) || '',
    status: props.attendance.status,
    notes: props.attendance.notes || '',
});

const submit = () => {
    form.put(`/attendance/${props.attendance.id}`);
};
</script>

<template>
    <Head title="Edit Attendance" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Edit Attendance Record</h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Employee</label>
                                <select v-model="form.employee_id" required class="mt-1 block w-full border rounded-md p-2">
                                    <option v-for="employee in employees" :key="employee.id" :value="employee.id">
                                        {{ employee.name }}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Date</label>
                                <input v-model="form.date" type="date" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Check In</label>
                                <input v-model="form.check_in_time" type="time" class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Check Out</label>
                                <input v-model="form.check_out_time" type="time" class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Status</label>
                                <select v-model="form.status" class="mt-1 block w-full border rounded-md p-2">
                                    <option value="present">Present</option>
                                    <option value="late">Late</option>
                                    <option value="absent">Absent</option>
                                    <option value="half_day">Half Day</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Notes</label>
                            <textarea v-model="form.notes" rows="3" class="mt-1 block w-full border rounded-md p-2"></textarea>
                        </div>

                        <div v-if="Object.keys(form.errors).length" class="text-sm text-red-600 space-y-1">
                            <div v-for="(error, key) in form.errors" :key="key">{{ error }}</div>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <Link :href="`/attendance/${attendance.id}`" class="px-4 py-2 border rounded-md">Cancel</Link>
                            <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
