<script setup>
import { useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    employee: Object,
});

const form = useForm({
    name: props.employee.name,
    email: props.employee.email,
    position: props.employee.position,
    department: props.employee.department,
    phone: props.employee.phone,
    address: props.employee.address,
    salary: props.employee.salary,
    role: props.employee.role,
    employment_status: props.employee.employment_status,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put(`/employees/${props.employee.id}`);
};
</script>

<template>
    <Head title="Edit Employee" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Edit Employee</h2>
        </template>
        
        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Name *</label>
                                <input v-model="form.name" type="text" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Email *</label>
                                <input v-model="form.email" type="email" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">New Password</label>
                                <input v-model="form.password" type="password" class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Confirm Password</label>
                                <input v-model="form.password_confirmation" type="password" class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Position *</label>
                                <input v-model="form.position" type="text" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Department *</label>
                                <input v-model="form.department" type="text" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Phone</label>
                                <input v-model="form.phone" type="text" class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Salary</label>
                                <input v-model="form.salary" type="number" step="0.01" class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Role *</label>
                                <select v-model="form.role" class="mt-1 block w-full border rounded-md p-2">
                                    <option value="employee">Employee</option>
                                    <option value="head">Head</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Status *</label>
                                <select v-model="form.employment_status" class="mt-1 block w-full border rounded-md p-2">
                                    <option value="active">Active</option>
                                    <option value="on_leave">On Leave</option>
                                    <option value="terminated">Terminated</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium">Address</label>
                            <textarea v-model="form.address" rows="2" class="mt-1 block w-full border rounded-md p-2"></textarea>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <Link href="/employees" class="px-4 py-2 border rounded-md">Cancel</Link>
                            <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>