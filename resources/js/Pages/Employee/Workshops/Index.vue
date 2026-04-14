<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'

defineProps({
  workshops: Array,
})

const page = usePage()

const logout = () => {
  router.post(route('logout'))
}

const register = (id) => {
  router.post(route('employee.workshops.register', id))
}

const cancel = (id) => {
  router.delete(route('employee.workshops.cancel', id))
}
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">
          Welcome, {{ page.props.auth.user.name }} 👋
        </h1>
        <p class="text-gray-500">Future Workshops</p>
      </div>

      <div class="flex gap-2">
        <Link
          :href="route('employee.dashboard')"
          class="rounded border px-4 py-2"
        >
          Dashboard
        </Link>

        <button
          @click="logout"
          class="rounded bg-red-600 px-4 py-2 text-white"
        >
          Logout
        </button>
      </div>
    </div>

    <div
      v-if="page.props.flash?.success"
      class="mb-6 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800"
    >
      {{ page.props.flash.success }}
    </div>

    <div
      v-if="page.props.flash?.error"
      class="mb-6 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800"
    >
      {{ page.props.flash.error }}
    </div>

    <div
      v-if="workshops.length === 0"
      class="rounded border border-dashed p-6 text-gray-600"
    >
      No future workshops available.
    </div>

    <div v-else class="space-y-5">
      <div
        v-for="workshop in workshops"
        :key="workshop.id"
        class="rounded border p-5 shadow-sm"
      >
        <div class="mb-3 flex items-start justify-between gap-4">
          <div>
            <h2 class="text-xl font-semibold">{{ workshop.title }}</h2>
            <p class="mt-1 text-gray-700">{{ workshop.description }}</p>
          </div>

          <div>
            <span
              v-if="workshop.status === 'registered'"
              class="rounded bg-green-100 px-3 py-1 text-sm text-green-700"
            >
              Registered
            </span>

            <span
              v-else-if="workshop.status === 'waiting_list'"
              class="rounded bg-yellow-100 px-3 py-1 text-sm text-yellow-700"
            >
              Waiting list
            </span>

            <span
              v-else
              class="rounded bg-gray-100 px-3 py-1 text-sm text-gray-700"
            >
              Not registered
            </span>
          </div>
        </div>

        <div class="space-y-1 text-sm">
          <p><strong>Starts:</strong> {{ workshop.starts_at }}</p>
          <p><strong>Duration:</strong> {{ workshop.duration_minutes }} minutes</p>
          <p><strong>Capacity:</strong> {{ workshop.capacity }}</p>
          <p><strong>Available seats:</strong> {{ workshop.available_seats }}</p>
        </div>

        <div
          v-if="workshop.is_overlapping && workshop.status === 'not_registered'"
          class="mt-3 rounded border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"
        >
          This workshop overlaps with another workshop you already joined.
        </div>

        <div
          v-if="workshop.is_full && workshop.status === 'not_registered' && !workshop.is_overlapping"
          class="mt-3 rounded border border-yellow-200 bg-yellow-50 px-3 py-2 text-sm text-yellow-700"
        >
          This workshop is full. You can still join the waiting list.
        </div>

        <div class="mt-4">
          <button
            v-if="workshop.status === 'registered' || workshop.status === 'waiting_list'"
            @click="cancel(workshop.id)"
            class="rounded border px-4 py-2"
          >
            Cancel
          </button>

          <button
            v-else
            @click="register(workshop.id)"
            :disabled="workshop.is_overlapping"
            class="rounded px-4 py-2 text-white"
            :class="workshop.is_overlapping ? 'cursor-not-allowed bg-gray-400' : 'bg-black hover:bg-gray-800'"
          >
            {{ workshop.is_full ? 'Join waiting list' : 'Register' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>