<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    employees: Object,
});

const searchTerm = ref('');

const deleteEmployee = (id, name) => {
    if (confirm(`Delete ${name}?`)) {
        router.delete(`/employees/${id}`);
    }
};

const filteredEmployees = () => {
    if (!searchTerm.value) return props.employees.data;
    return props.employees.data.filter(emp => 
        emp.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
        emp.email.toLowerCase().includes(searchTerm.value.toLowerCase())
    );
};
</script>

<template>
    <Head title="Employees" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Employees</h2>
                <Link href="/employees/create" class="bg-indigo-600 text-white px-4 py-2 rounded-md">+ Add Employee</Link>
            </div>
        </template>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6 border-b">
                        <input v-model="searchTerm" type="text" placeholder="Search employees..." class="w-full md:w-96 border rounded-md p-2" />
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left">ID</th>
                                    <th class="px-6 py-3 text-left">Name</th>
                                    <th class="px-6 py-3 text-left">Position</th>
                                    <th class="px-6 py-3 text-left">Department</th>
                                    <th class="px-6 py-3 text-left">Role</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="employee in filteredEmployees()" :key="employee.id">
<td class="px-6 py-4">{{ employee.employee_id }}<br><span class="text-xs text-gray-500">{{ new Date(employee.created_at).toLocaleDateString() }}</span></td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium">{{ employee.name }}</div>
                                        <div class="text-sm text-gray-500">{{ employee.email }}</div>
                                    </td>
                                    <td class="px-6 py-4">{{ employee.position }}</td>
                                    <td class="px-6 py-4">{{ employee.department }}</td>
                                    <td class="px-6 py-4 capitalize">{{ employee.role }}</td>
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-green-100 text-green-800': employee.employment_status === 'active',
                                            'bg-yellow-100 text-yellow-800': employee.employment_status === 'on_leave'
                                        }" class="px-2 py-1 text-xs rounded-full">
                                            {{ employee.employment_status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <Link :href="`/employees/${employee.id}`" class="text-blue-600">View</Link>
                                        <Link :href="`/employees/${employee.id}/edit`" class="text-green-600">Edit</Link>
                                        <button @click="deleteEmployee(employee.id, employee.name)" class="text-red-600">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="px-6 py-4 border-t">
                        <Link :href="employees.prev_page_url" v-if="employees.prev_page_url" class="mr-2">Previous</Link>
                        <span>Page {{ employees.current_page }} of {{ employees.last_page }}</span>
                        <Link :href="employees.next_page_url" v-if="employees.next_page_url" class="ml-2">Next</Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>