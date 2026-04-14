<script setup>
import { Link, router } from '@inertiajs/vue3'
import { onMounted, onBeforeUnmount } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

defineProps({
  stats: Object,
})

const logout = () => {
  router.post(route('logout'))
}

let intervalId = null

onMounted(() => {
  intervalId = setInterval(() => {
    router.reload({
      only: ['stats'],
      preserveScroll: true,
      preserveState: true,
    })
  }, 5000)
})

onBeforeUnmount(() => {
  if (intervalId) {
    clearInterval(intervalId)
  }
})
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">
          Welcome, {{ page.props.auth.user.name }} 👋
        </h1>
        <p class="text-gray-500">Admin Dashboard</p>
      </div>

      <div class="flex gap-2">
        <Link
          :href="route('admin.workshops.index')"
          class="rounded border px-4 py-2"
        >
          Manage Workshops
        </Link>

        <button
          @click="logout"
          class="rounded bg-red-600 px-4 py-2 text-white"
        >
          Logout
        </button>
      </div>
    </div>

    <div class="mb-4 text-sm text-gray-500">
      Stats refresh automatically every 5 seconds
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      <div class="rounded border p-5 shadow-sm">
        <p class="text-sm text-gray-500">Total Workshops</p>
        <p class="mt-2 text-3xl font-bold">{{ stats.total_workshops }}</p>
      </div>

      <div class="rounded border p-5 shadow-sm">
        <p class="text-sm text-gray-500">Confirmed Registrations</p>
        <p class="mt-2 text-3xl font-bold">{{ stats.total_confirmed_registrations }}</p>
      </div>

      <div class="rounded border p-5 shadow-sm">
        <p class="text-sm text-gray-500">Waiting List Registrations</p>
        <p class="mt-2 text-3xl font-bold">{{ stats.total_waiting_list_registrations }}</p>
      </div>
    </div>

    <div class="mt-8 rounded border p-6 shadow-sm">
      <h2 class="mb-4 text-2xl font-semibold">Most Popular Workshop</h2>

      <div v-if="stats.most_popular_workshop">
        <h3 class="text-xl font-semibold">
          {{ stats.most_popular_workshop.title }}
        </h3>

        <p class="mt-2 text-gray-700">
          {{ stats.most_popular_workshop.description }}
        </p>

        <div class="mt-4 space-y-1 text-sm">
          <p><strong>Starts:</strong> {{ stats.most_popular_workshop.starts_at }}</p>
          <p><strong>Duration:</strong> {{ stats.most_popular_workshop.duration_minutes }} minutes</p>
          <p><strong>Capacity:</strong> {{ stats.most_popular_workshop.capacity }}</p>
          <p><strong>Confirmed:</strong> {{ stats.most_popular_workshop.confirmed_count }}</p>
          <p><strong>Waiting list:</strong> {{ stats.most_popular_workshop.waiting_count }}</p>
        </div>
      </div>

      <div v-else class="text-gray-600">
        No workshops available yet.
      </div>
    </div>
  </div>
</template>