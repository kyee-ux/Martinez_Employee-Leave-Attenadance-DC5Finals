<script setup>
import { useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    leaveRequest: Object,
});

const form = useForm({
    leave_type: props.leaveRequest.leave_type,
    start_date: props.leaveRequest.start_date,
    end_date: props.leaveRequest.end_date,
    reason: props.leaveRequest.reason,
});

const submit = () => {
    form.put(`/leave-requests/${props.leaveRequest.id}`);
};
</script>

<template>
    <Head title="Edit Leave Request" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Edit Leave Request</h2>
        </template>
        
        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium">Leave Type</label>
                            <select v-model="form.leave_type" class="mt-1 block w-full border rounded-md p-2">
                                <option value="annual">Annual Leave</option>
                                <option value="sick">Sick Leave</option>
                                <option value="personal">Personal Leave</option>
                                <option value="unpaid">Unpaid Leave</option>
                                <option value="maternity">Maternity Leave</option>
                                <option value="paternity">Paternity Leave</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Start Date</label>
                                <input type="date" v-model="form.start_date" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">End Date</label>
                                <input type="date" v-model="form.end_date" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium">Reason</label>
                            <textarea v-model="form.reason" rows="4" required class="mt-1 block w-full border rounded-md p-2"></textarea>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <Link href="/leave-requests" class="px-4 py-2 border rounded-md">Cancel</Link>
                            <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
