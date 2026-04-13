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
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800">Employees</h2>
                    <p class="text-sm text-gray-500 mt-1">Manage your workforce and team members</p>
                </div>
                <Link href="/employees/create" class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-5 py-2.5 rounded-lg transition duration-200 shadow-sm hover:shadow-md flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Employee
                </Link>
            </div>
        </template>
        
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300 rounded-xl">
                    <!-- Search Bar -->
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input 
                                v-model="searchTerm" 
                                type="text" 
                                placeholder="Search employees by name or email..." 
                                class="w-full md:w-96 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" 
                            />
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID / Joined</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Employee</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Position</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr v-for="employee in filteredEmployees()" :key="employee.id" class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ employee.employee_id }}</div>
                                        <div class="text-xs text-gray-500 mt-1">{{ new Date(employee.created_at).toLocaleDateString() }}</div>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-indigo-100 rounded-full w-10 h-10 flex items-center justify-center">
                                                <span class="text-indigo-600 font-semibold text-sm">
                                                    {{ employee.name.charAt(0) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ employee.name }}</div>
                                                <div class="text-sm text-gray-500">{{ employee.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ employee.position }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ employee.department }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-indigo-100 text-indigo-800': employee.role === 'admin',
                                            'bg-gray-100 text-gray-800': employee.role === 'employee',
                                            'bg-yellow-100 text-yellow-800': employee.role === 'head'
                                        }" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium capitalize">
                                            {{ employee.role }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-green-100 text-green-800': employee.employment_status === 'active',
                                            'bg-yellow-100 text-yellow-800': employee.employment_status === 'on_leave',
                                            'bg-red-100 text-red-800': employee.employment_status === 'inactive'
                                        }" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="{
                                                'bg-green-500': employee.employment_status === 'active',
                                                'bg-yellow-500': employee.employment_status === 'on_leave',
                                                'bg-red-500': employee.employment_status === 'inactive'
                                            }"></span>
                                            {{ employee.employment_status.replace('_', ' ') }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <Link :href="`/employees/${employee.id}`" 
                                                class="inline-flex items-center gap-1 text-gray-600 hover:text-indigo-600 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                View
                                            </Link>
                                            <Link :href="`/employees/${employee.id}/edit`" 
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-700 transition-colors duration-200 text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </Link>
                                            <button @click="deleteEmployee(employee.id, employee.name)" 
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
                                <tr v-if="filteredEmployees().length === 0">
                                    <td :colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="bg-gray-50 rounded-full p-4">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 font-medium">No employees found</p>
                                            <p class="text-sm text-gray-400">{{ searchTerm ? 'Try a different search term' : 'Click "Add Employee" to get started' }}</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-gray-600">
                            Showing page {{ employees.current_page }} of {{ employees.last_page }}
                            <span class="hidden sm:inline"> • {{ employees.total }} total employees</span>
                        </div>
                        <div class="flex gap-2">
                            <Link :href="employees.prev_page_url" v-if="employees.prev_page_url" 
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                Previous
                            </Link>
                            <span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm font-medium">
                                {{ employees.current_page }}
                            </span>
                            <Link :href="employees.next_page_url" v-if="employees.next_page_url" 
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