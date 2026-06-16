<script setup>
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  plans: Object,
  rooms: Object,
})

const tiers = ['basic', 'standard', 'premium']

const tierColors = {
  basic:    { bg: 'bg-slate-50',  border: 'border-slate-200', badge: 'bg-slate-100 text-slate-700', btn: 'bg-slate-700 hover:bg-slate-800' },
  standard: { bg: 'bg-blue-50',   border: 'border-blue-200',  badge: 'bg-blue-100 text-blue-700',   btn: 'bg-blue-600 hover:bg-blue-700' },
  premium:  { bg: 'bg-amber-50',  border: 'border-amber-200', badge: 'bg-amber-100 text-amber-700', btn: 'bg-amber-500 hover:bg-amber-600' },
}

const availableCount = (tier) => props.rooms[tier]?.length ?? 0

const goToCheckout = (tier) => {
  router.get(route('subscription.checkout', tier))
}
</script>

<template>
  <AppLayout title="Choose Your Room">
    <div class="max-w-6xl mx-auto px-4 py-12">
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900">Find Your Perfect Room</h1>
        <p class="mt-3 text-lg text-gray-600">All-inclusive monthly billing. Cancel anytime.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div
          v-for="tier in tiers"
          :key="tier"
          :class="[
            'relative rounded-2xl border-2 p-8 flex flex-col',
            tierColors[tier].bg,
            tierColors[tier].border,
            tier === 'standard' ? 'ring-2 ring-blue-500 scale-105' : '',
          ]"
        >
          <!-- Popular badge -->
          <div v-if="tier === 'standard'" class="absolute -top-4 left-1/2 -translate-x-1/2">
            <span class="bg-blue-600 text-white text-xs font-semibold px-4 py-1.5 rounded-full uppercase tracking-wide">
              Most Popular
            </span>
          </div>

          <!-- Plan header -->
          <div class="mb-6">
            <span :class="['text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full', tierColors[tier].badge]">
              {{ plans[tier].name }}
            </span>
            <div class="mt-4 flex items-baseline gap-1">
              <span class="text-5xl font-black text-gray-900">${{ plans[tier].price }}</span>
              <span class="text-gray-500 text-sm">/month</span>
            </div>
            <p class="mt-2 text-sm text-gray-600">{{ plans[tier].description }}</p>
          </div>

          <!-- Features -->
          <ul class="space-y-3 flex-1 mb-8">
            <li v-for="feat in plans[tier].features" :key="feat" class="flex items-start gap-2">
              <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
              <span class="text-sm text-gray-700">{{ feat }}</span>
            </li>
          </ul>

          <!-- Availability -->
          <div class="mb-4 text-center">
            <span class="text-xs text-gray-500">
              {{ availableCount(tier) }} room(s) available
            </span>
          </div>

          <!-- CTA -->
          <button
            :class="['w-full py-3 rounded-xl font-semibold text-white transition-colors', tierColors[tier].btn]"
            :disabled="availableCount(tier) === 0"
            @click="goToCheckout(tier)"
          >
            <span v-if="availableCount(tier) > 0">Select {{ plans[tier].name }}</span>
            <span v-else>Fully Booked</span>
          </button>
        </div>
      </div>

      <!-- Cancellation policy note -->
      <p class="mt-10 text-center text-sm text-gray-500">
        Subscriptions auto-cancel after 5 consecutive failed payments.
        You'll be notified at each attempt.
      </p>
    </div>
  </AppLayout>
</template>