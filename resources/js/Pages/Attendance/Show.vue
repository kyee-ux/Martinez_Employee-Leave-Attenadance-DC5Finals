<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    attendance: Object,
    isHead: Boolean,
});

const formatDate = (value) => {
    if (!value) return '-';
    return new Date(value).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const formatTime = (value) => {
    if (!value) return '-';

    if (typeof value === 'string' && !value.includes('T')) {
        return value.slice(0, 5);
    }

    return new Date(value).toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    });
};
</script>

<template>
    <Head title="Attendance Details" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Attendance Details</h2>
                <div class="space-x-3">
                    <Link href="/attendance" class="px-4 py-2 border rounded-md">Back</Link>
                    <Link v-if="isHead" :href="`/attendance/${attendance.id}/edit`" class="px-4 py-2 bg-indigo-600 text-white rounded-md">
                        Edit
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-500">Employee</div>
                            <div class="font-medium">{{ attendance.employee?.name || '-' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Date</div>
                            <div class="font-medium">{{ formatDate(attendance.date) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Check In</div>
                            <div class="font-medium">{{ formatTime(attendance.check_in_time) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Check Out</div>
                            <div class="font-medium">{{ formatTime(attendance.check_out_time) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Status</div>
                            <div class="font-medium capitalize">{{ attendance.status }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Hours Worked</div>
                            <div class="font-medium">{{ attendance.hours_worked || '-' }}</div>
                        </div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Notes</div>
                        <div class="font-medium">{{ attendance.notes || '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
