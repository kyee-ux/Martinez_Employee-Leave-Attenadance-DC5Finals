<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const page = usePage();
const user = page.props.auth.user;
const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <Link href="/dashboard" class="text-xl font-bold text-indigo-600">
                                LeaveSystem
                            </Link>
                        </div>
                        
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <Link href="/dashboard" class="inline-flex items-center px-1 pt-1 text-gray-700 hover:text-indigo-600">
                                Dashboard
                            </Link>
                            <Link href="/leave-requests" class="inline-flex items-center px-1 pt-1 text-gray-700 hover:text-indigo-600">
                                Leave Requests
                            </Link>
                            <Link href="/attendance" class="inline-flex items-center px-1 pt-1 text-gray-700 hover:text-indigo-600">
                                Attendance
                            </Link>
                            <Link v-if="user?.role === 'head' || user?.role === 'admin'" href="/employees" class="inline-flex items-center px-1 pt-1 text-gray-700 hover:text-indigo-600">
                                Employees
                            </Link>
                        </div>
                    </div>
                    
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <div class="ml-3 relative">
                            <div class="flex items-center space-x-4">
                                <span class="text-sm text-gray-700">{{ user?.name }}</span>
                                <span class="text-xs bg-gray-200 px-2 py-1 rounded">{{ user?.role }}</span>
                                <Link href="/logout" method="post" as="button" class="text-sm text-red-600 hover:text-red-700">
                                    Logout
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        
        <header v-if="$slots.header" class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>
        
        <main>
            <slot />
        </main>
    </div>
</template>