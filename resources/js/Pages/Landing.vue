<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const stats = ref({
    attendance_rate: 0
});

const features = [
    {
        icon: '📊',
        title: 'Real-time Tracking',
        description: 'Monitor attendance and leave requests in real-time with detailed analytics'
    },
    {
        icon: '📅',
        title: 'Leave Management',
        description: 'Easy leave requests, approvals, and balance tracking for all employees'
    },
    {
        icon: '🔔',
        title: 'Smart Notifications',
        description: 'Automated alerts for pending requests, approvals, and important updates'
    },
    {
        icon: '📱',
        title: 'Mobile Friendly',
        description: 'Access the system from any device with responsive design'
    },
    {
        icon: '🔒',
        title: 'Secure Platform',
        description: 'Enterprise-grade security with role-based access control'
    },
    {
        icon: '📈',
        title: 'Advanced Reports',
        description: 'Generate comprehensive reports for HR analytics and compliance'
    }
];

const testimonials = [
    {
        name: 'Sarah Johnson',
        role: 'HR Manager',
        content: 'This system has transformed how we manage attendance. The interface is intuitive and saves hours of manual work.',
        rating: 5
    },
    {
        name: 'Michael Chen',
        role: 'Team Lead',
        content: 'The leave management workflow is seamless. My team can easily request time off and I can approve it in seconds.',
        rating: 5
    },
    {
        name: 'Emily Rodriguez',
        role: 'CEO',
        content: 'Excellent platform that scales with our business. The reporting features give us valuable insights.',
        rating: 5
    }
];

onMounted(async () => {
    try {
        const response = await axios.get('/api/attendance/statistics');
        if (response.data.success) {
            stats.value = response.data.data;
        }
    } catch (error) {
        console.error('Error:', error);
    }
});
</script>

<template>
    <Head>
        <title>Employee Leave & Attendance System</title>
        <meta name="description" content="Complete employee leave and attendance management system" />
        <meta name="keywords" content="employee, leave, attendance, management" />
    </Head>
    
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-r from-indigo-600 to-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white text-lg font-bold">L</span>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-blue-600 bg-clip-text text-transparent">LeaveSystem</span>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#features" class="text-gray-600 hover:text-indigo-600 transition-colors">Features</a>
                        <a href="#testimonials" class="text-gray-600 hover:text-indigo-600 transition-colors">Testimonials</a>
                        <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition-colors">Pricing</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <Link :href="route('login')" class="text-gray-700 hover:text-indigo-600 px-3 py-2 transition-colors font-medium">Login</Link>
                        <Link :href="route('register')" class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white hover:from-indigo-700 hover:to-blue-700 px-5 py-2 rounded-lg font-medium transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Get Started
                        </Link>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Hero Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="text-center">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    Trusted by 500+ Companies
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                    Smart Employee 
                    <span class="bg-gradient-to-r from-indigo-600 to-blue-600 bg-clip-text text-transparent">Leave & Attendance</span>
                    System
                </h1>
                <p class="text-xl text-gray-600 mb-10 max-w-3xl mx-auto">
                    Streamline HR operations with our all-in-one solution. Manage leaves, track attendance, and gain valuable insights with powerful analytics.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('register')" class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white px-8 py-3 rounded-xl text-lg font-semibold hover:from-indigo-700 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 inline-flex items-center justify-center gap-2">
                        Start Free Trial
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </Link>
                    <a href="#features" class="border-2 border-gray-300 text-gray-700 px-8 py-3 rounded-xl text-lg font-semibold hover:border-indigo-600 hover:text-indigo-600 transition-all inline-flex items-center justify-center gap-2">
                        Learn More
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-20">
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform transition-all hover:scale-105 hover:shadow-2xl">
                    <div class="w-16 h-16 bg-gradient-to-r from-indigo-100 to-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="text-5xl font-bold text-gray-900 mb-2">{{ stats.attendance_rate }}%</div>
                    <div class="text-gray-500 font-medium">Average Attendance Rate</div>
                    <div class="mt-3 text-sm text-green-600 flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                        +12% from last month
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform transition-all hover:scale-105 hover:shadow-2xl">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-100 to-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="text-5xl font-bold text-gray-900 mb-2">24/7</div>
                    <div class="text-gray-500 font-medium">Access Anytime, Anywhere</div>
                    <div class="mt-3 text-sm text-gray-500">Cloud-based platform</div>
                </div>
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform transition-all hover:scale-105 hover:shadow-2xl">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-100 to-pink-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                        </svg>
                    </div>
                    <div class="text-5xl font-bold text-gray-900 mb-2">100%</div>
                    <div class="text-gray-500 font-medium">Paperless Operations</div>
                    <div class="mt-3 text-sm text-gray-500">Eco-friendly solution</div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Powerful Features for Modern HR</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Everything you need to manage employee attendance and leave requests efficiently</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="feature in features" :key="feature.title" class="group p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
                        <div class="text-4xl mb-4">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ feature.title }}</h3>
                        <p class="text-gray-600">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div id="testimonials" class="py-20 bg-gradient-to-br from-indigo-50 to-blue-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Loved by Teams Worldwide</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">See what our customers have to say about their experience</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="testimonial in testimonials" :key="testimonial.name" class="bg-white rounded-2xl shadow-xl p-8">
                        <div class="flex gap-1 mb-4">
                            <svg v-for="i in 5" :key="i" class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-600 mb-6">"{{ testimonial.content }}"</p>
                        <div>
                            <p class="font-bold text-gray-900">{{ testimonial.name }}</p>
                            <p class="text-sm text-gray-500">{{ testimonial.role }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div id="pricing" class="py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-3xl shadow-2xl p-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Get Started?</h2>
                    <p class="text-xl text-indigo-100 mb-8">Join thousands of companies using our platform to streamline HR operations</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link :href="route('register')" class="bg-white text-indigo-600 px-8 py-3 rounded-xl text-lg font-semibold hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            Start Free Trial
                        </Link>
                        <Link :href="route('login')" class="border-2 border-white text-white px-8 py-3 rounded-xl text-lg font-semibold hover:bg-white hover:text-indigo-600 transition-all">
                            Contact Sales
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-lg flex items-center justify-center">
                                <span class="text-white text-lg font-bold">L</span>
                            </div>
                            <span class="text-xl font-bold">LeaveSystem</span>
                        </div>
                        <p class="text-gray-400 text-sm">Modern solution for employee leave and attendance management.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold mb-4">Product</h3>
                        <ul class="space-y-2 text-gray-400 text-sm">
                            <li><a href="#features" class="hover:text-white transition">Features</a></li>
                            <li><a href="#pricing" class="hover:text-white transition">Pricing</a></li>
                            <li><a href="#" class="hover:text-white transition">Integrations</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-semibold mb-4">Company</h3>
                        <ul class="space-y-2 text-gray-400 text-sm">
                            <li><a href="#" class="hover:text-white transition">About Us</a></li>
                            <li><a href="#" class="hover:text-white transition">Blog</a></li>
                            <li><a href="#" class="hover:text-white transition">Careers</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-semibold mb-4">Legal</h3>
                        <ul class="space-y-2 text-gray-400 text-sm">
                            <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                            <li><a href="#" class="hover:text-white transition">Security</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                    <p>&copy; 2024 LeaveSystem. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</template>