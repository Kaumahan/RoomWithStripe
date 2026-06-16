<script setup>
import { router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
})

const statusColors = {
  active:     'bg-green-100 text-green-700',
  trialing:   'bg-blue-100 text-blue-700',
  past_due:   'bg-red-100 text-red-700',
  canceled:   'bg-gray-100 text-gray-600',
  incomplete: 'bg-yellow-100 text-yellow-700',
}

const cancel  = () => router.post(route('subscription.cancel'))
const resume  = () => router.post(route('subscription.resume'))
const portal  = () => router.get(route('subscription.billing-portal'))
</script>

<template>
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Billing & Subscription</h3>

    <div v-if="user.subscription_status" class="space-y-4">
      <!-- Status row -->
      <div class="flex items-center justify-between">
        <span class="text-sm text-gray-500">Status</span>
        <span :class="['text-xs font-semibold px-3 py-1 rounded-full capitalize', statusColors[user.subscription_status]]">
          {{ user.subscription_status.replace('_', ' ') }}
        </span>
      </div>

      <!-- Plan row -->
      <div class="flex items-center justify-between">
        <span class="text-sm text-gray-500">Plan</span>
        <span class="text-sm font-medium text-gray-900 capitalize">{{ user.subscription_tier }}</span>
      </div>

      <!-- Room row -->
      <div v-if="user.room" class="flex items-center justify-between">
        <span class="text-sm text-gray-500">Room</span>
        <span class="text-sm font-medium text-gray-900">{{ user.room.room_number }}</span>
      </div>

      <!-- Past due warning -->
      <div v-if="user.subscription_status === 'past_due'" class="bg-red-50 border border-red-200 rounded-lg p-3">
        <p class="text-sm text-red-700 font-medium">⚠️ Payment overdue</p>
        <p class="text-xs text-red-600 mt-1">Please update your payment method to avoid cancellation.</p>
      </div>

      <!-- Actions -->
      <div class="flex flex-col gap-2 pt-2">
        <button @click="portal" class="text-sm text-blue-600 hover:text-blue-700 font-medium text-left">
          Manage billing &amp; invoices →
        </button>
        <button
          v-if="user.subscription_status === 'active'"
          @click="cancel"
          class="text-sm text-gray-400 hover:text-red-600 text-left transition-colors"
        >
          Cancel subscription
        </button>
        <button
          v-if="user.subscription_status === 'canceled'"
          @click="resume"
          class="text-sm text-blue-600 hover:text-blue-700 font-medium text-left"
        >
          Resume subscription
        </button>
      </div>
    </div>

    <div v-else class="text-center py-4">
      <p class="text-sm text-gray-500 mb-4">No active subscription</p>
      <a :href="route('subscription.index')" class="bg-blue-600 text-white text-sm px-4 py-2 rounded-lg">
        View Plans
      </a>
    </div>
  </div>
</template>