<template>
    <Head>
        <title>Employee Leave & Attendance System</title>
        <meta name="description" content="Modern employee leave and attendance management system with real-time tracking and approval workflow">
        <meta name="keywords" content="leave management, attendance tracking, employee system, HR system">
    </Head>

    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-800">📋 Leave & Attendance System</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <Link v-if="canLogin" :href="route('login')" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Login
                        </Link>
                        <Link v-if="canRegister" :href="route('register')" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                            Register
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main>
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
                <div class="text-center">
                    <h2 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block">Manage Employee</span>
                        <span class="block text-blue-600">Leave & Attendance</span>
                    </h2>
                    <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                        Streamline your HR processes with our modern leave request system and real-time attendance tracking.
                    </p>
                    <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                        <div class="rounded-md shadow">
                            <Link :href="route('register')" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                                Get Started
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="py-12 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="lg:text-center">
                        <h3 class="text-3xl font-extrabold text-gray-900">Features</h3>
                    </div>
                    <div class="mt-10">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="text-center">
                                <div class="text-4xl">📝</div>
                                <h4 class="mt-4 text-xl font-medium">Leave Requests</h4>
                                <p class="mt-2 text-gray-500">Submit and track leave requests with real-time status updates</p>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl">⏰</div>
                                <h4 class="mt-4 text-xl font-medium">Time Tracking</h4>
                                <p class="mt-2 text-gray-500">Easy time-in/time-out with automatic late detection</p>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl">👥</div>
                                <h4 class="mt-4 text-xl font-medium">Admin Dashboard</h4>
                                <p class="mt-2 text-gray-500">Complete overview of all employees and their records</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>