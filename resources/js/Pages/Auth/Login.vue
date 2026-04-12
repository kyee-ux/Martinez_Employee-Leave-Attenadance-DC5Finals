<script setup>
import { useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'));
};
</script>

<template>
    <Head title="Login" />
    
    <div class="min-h-screen flex items-center justify-center bg-gray-50">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow">
            <div>
                <h2 class="text-center text-3xl font-bold text-gray-900">Login</h2>
            </div>
            
            <!-- ✅ FIX: Show error message -->
            <div v-if="form.errors.email" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ form.errors.email }}
            </div>
            
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input v-model="form.password" type="password" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input v-model="form.remember" type="checkbox" class="rounded border-gray-300 text-indigo-600" />
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <Link :href="route('register')" class="text-sm text-indigo-600 hover:text-indigo-500">Register</Link>
                </div>
                
                <button type="submit" :disabled="form.processing"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ form.processing ? 'Logging in...' : 'Login' }}
                </button>
            </form>
            
            <div class="mt-4 p-3 bg-gray-100 rounded text-center">
                <p class="text-xs text-gray-600">Demo Accounts:</p>
                <p class="text-xs">Head: head@example.com / password</p>
                <p class="text-xs">Employee: employee@example.com / password</p>
            </div>
        </div>
    </div>
</template>