<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { loadStripe } from '@stripe/stripe-js'
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  tier: String,
  plan: Object,
  room: Object,
  intent: String,
  stripeKey: String,
})

const loading   = ref(false)
const cardError = ref('')
let stripe, cardElement

const initStripe = async () => {
  stripe = await loadStripe(props.stripeKey)
  const elements = stripe.elements()
  cardElement = elements.create('card', {
    style: {
      base: {
        fontSize: '16px',
        color: '#374151',
        '::placeholder': { color: '#9CA3AF' },
      },
    },
  })
  cardElement.mount('#card-element')
  cardElement.on('change', (e) => {
    cardError.value = e.error?.message ?? ''
  })
}

// Mount Stripe when component is ready
import { onMounted } from 'vue'
onMounted(initStripe)

const submit = async () => {
  loading.value = true
  cardError.value = ''

  const { setupIntent, error } = await stripe.confirmCardSetup(props.intent, {
    payment_method: {
      card: cardElement,
      
    },
  })

  if (error) {
    cardError.value = error.message
    loading.value = false
    return
  }

  router.post(route('subscription.subscribe'), {
    tier:           props.tier,
    payment_method: setupIntent.payment_method,
    room_id:        props.room.id,
  }, {
    onError: (errors) => {
      cardError.value = Object.values(errors).flat().join(', ')
      loading.value = false
    },
  })
}
</script>

<template>
  <AppLayout title="Complete Checkout">
    <div class="max-w-lg mx-auto px-4 py-12">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <!-- Summary -->
        <div class="mb-8 pb-8 border-b border-gray-100">
          <h2 class="text-xl font-bold text-gray-900 mb-1">Order Summary</h2>
          <div class="flex justify-between items-center mt-4">
            <div>
              <p class="font-semibold text-gray-900 capitalize">{{ plan.name }} Room</p>
              <p class="text-sm text-gray-500">Room {{ room.room_number }} · Floor {{ room.floor }}</p>
            </div>
            <span class="text-2xl font-bold text-gray-900">${{ plan.price }}<span class="text-sm text-gray-500">/mo</span></span>
          </div>
        </div>

        <!-- Payment form -->
        <form @submit.prevent="submit">
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Card Details</label>
            <div
              id="card-element"
              class="border border-gray-300 rounded-lg px-4 py-3 focus-within:ring-2 focus-within:ring-blue-500"
            />
            <p v-if="cardError" class="mt-2 text-sm text-red-600">{{ cardError }}</p>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-semibold py-3 rounded-xl transition-colors"
          >
            <span v-if="loading">Processing…</span>
            <span v-else>Confirm Subscription — ${{ plan.price }}/mo</span>
          </button>
        </form>

        <p class="mt-4 text-center text-xs text-gray-400">
          Secured by Stripe. Auto-cancels after 5 failed payments.
        </p>
      </div>
    </div>
  </AppLayout>
</template> 