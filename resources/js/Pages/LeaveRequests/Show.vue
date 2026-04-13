<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    leaveRequest: Object,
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
</script>

<template>
    <Head title="Leave Request Details" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Leave Request Details</h2>
                <div class="space-x-3">
                    <Link href="/leave-requests" class="px-4 py-2 border rounded-md">Back</Link>
                    <Link
                        v-if="leaveRequest.status === 'pending' && (!isHead || leaveRequest.employee_id === $page.props.auth.user.id)"
                        :href="`/leave-requests/${leaveRequest.id}/edit`"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md"
                    >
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
                            <div class="font-medium">{{ leaveRequest.employee?.name || '-' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Leave Type</div>
                            <div class="font-medium capitalize">{{ leaveRequest.leave_type }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Start Date</div>
                            <div class="font-medium">{{ formatDate(leaveRequest.start_date) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">End Date</div>
                            <div class="font-medium">{{ formatDate(leaveRequest.end_date) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Days Requested</div>
                            <div class="font-medium">{{ leaveRequest.days_requested }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Status</div>
                            <div class="font-medium capitalize">{{ leaveRequest.status }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Approved By</div>
                            <div class="font-medium">{{ leaveRequest.approver?.name || '-' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Approved At</div>
                            <div class="font-medium">{{ leaveRequest.approved_at ? formatDate(leaveRequest.approved_at) : '-' }}</div>
                        </div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Reason</div>
                        <div class="font-medium whitespace-pre-line">{{ leaveRequest.reason }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Head Comment</div>
                        <div class="font-medium whitespace-pre-line">{{ leaveRequest.head_comment || '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
