<script setup>
import { useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    position: '',
    department: '',
    phone: '',
    address: '',
    hire_date: '',
    salary: '',
    role: 'employee',
});

const submit = () => {
    form.post('/employees');
};
</script>

<template>
    <Head title="Add Employee" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Add New Employee</h2>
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
                                <label class="block text-sm font-medium">Password *</label>
                                <input v-model="form.password" type="password" required class="mt-1 block w-full border rounded-md p-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Confirm Password *</label>
                                <input v-model="form.password_confirmation" type="password" required class="mt-1 block w-full border rounded-md p-2" />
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
                                <label class="block text-sm font-medium">Hire Date *</label>
                                <input v-model="form.hire_date" type="date" required class="mt-1 block w-full border rounded-md p-2" />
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
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium">Address</label>
                            <textarea v-model="form.address" rows="2" class="mt-1 block w-full border rounded-md p-2"></textarea>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <Link href="/employees" class="px-4 py-2 border rounded-md">Cancel</Link>
                            <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>