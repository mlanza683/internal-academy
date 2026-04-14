<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'

const page = usePage()

defineProps({
  stats: Object,
})

const logout = () => {
  router.post(route('logout'))
}
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">
          Welcome back, {{ page.props.auth.user.name }} 👋
        </h1>
        <p class="text-gray-500">Employee Dashboard</p>
      </div>

      <div class="flex gap-2">
        <Link
          :href="route('employee.workshops.index')"
          class="rounded border px-4 py-2"
        >
          Browse Workshops
        </Link>

        <button
          @click="logout"
          class="rounded bg-red-600 px-4 py-2 text-white"
        >
          Logout
        </button>
      </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      <div class="rounded border p-5 shadow-sm">
        <p class="text-sm text-gray-500">Total Registrations</p>
        <p class="mt-2 text-3xl font-bold">{{ stats.total_registrations }}</p>
      </div>

      <div class="rounded border p-5 shadow-sm">
        <p class="text-sm text-gray-500">Confirmed Registrations</p>
        <p class="mt-2 text-3xl font-bold">{{ stats.confirmed_registrations }}</p>
      </div>

      <div class="rounded border p-5 shadow-sm">
        <p class="text-sm text-gray-500">Waiting List</p>
        <p class="mt-2 text-3xl font-bold">{{ stats.waiting_list_registrations }}</p>
      </div>
    </div>

    <div class="mt-8 rounded border p-6 shadow-sm">
      <h2 class="mb-4 text-2xl font-semibold">Next Upcoming Workshop</h2>

      <div v-if="stats.next_workshop">
        <h3 class="text-xl font-semibold">
          {{ stats.next_workshop.title }}
        </h3>

        <p class="mt-2 text-gray-700">
          {{ stats.next_workshop.description }}
        </p>

        <div class="mt-4 space-y-1 text-sm">
          <p><strong>Starts:</strong> {{ stats.next_workshop.starts_at }}</p>
          <p><strong>Duration:</strong> {{ stats.next_workshop.duration_minutes }} minutes</p>
          <p>
            <strong>Status:</strong>
            <span class="rounded bg-green-100 px-2 py-1 text-sm text-green-700">
              {{ stats.next_workshop.status }}
            </span>
          </p>
        </div>
      </div>

      <div v-else class="text-gray-600">
        You do not have any upcoming confirmed workshops yet.
      </div>
    </div>

    <div class="mt-8">
      <Link
        :href="route('employee.workshops.index')"
        class="rounded bg-black px-5 py-2 text-white"
      >
        View All Workshops
      </Link>
    </div>
  </div>
</template>