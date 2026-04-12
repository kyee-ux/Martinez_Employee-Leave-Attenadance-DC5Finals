<script setup>
import { useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    position: '',
    department: '',
    phone: '',
    hire_date: '',
});

const submit = () => {
    form.post(route('register'));
};
</script>

<template>
    <Head title="Register" />
    
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow">
            <div>
                <h2 class="text-center text-3xl font-bold text-gray-900">Register</h2>
            </div>
            
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input v-model="form.name" type="text" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                    <div v-if="form.errors.name" class="text-red-500 text-xs">{{ form.errors.name }}</div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                    <div v-if="form.errors.email" class="text-red-500 text-xs">{{ form.errors.email }}</div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input v-model="form.password" type="password" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input v-model="form.password_confirmation" type="password" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Position</label>
                    <input v-model="form.position" type="text" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Department</label>
                    <input v-model="form.department" type="text" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input v-model="form.phone" type="text"
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Hire Date</label>
                    <input v-model="form.hire_date" type="date" required
                        class="mt-1 block w-full px-3 py-2 border rounded-md" />
                </div>
                
                <button type="submit" :disabled="form.processing"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    Register
                </button>
                
                <div class="text-center">
                    <Link :href="route('login')" class="text-sm text-indigo-600">Already have an account? Login</Link>
                </div>
            </form>
        </div>
    </div>
</template>