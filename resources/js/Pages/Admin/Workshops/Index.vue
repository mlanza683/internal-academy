<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'

defineProps({
  workshops: Array,
})

const page = usePage()

const logout = () => {
  router.post(route('logout'))
}

const destroyWorkshop = (id) => {
  if (confirm('Delete this workshop?')) {
    router.delete(route('admin.workshops.destroy', id))
  }
}
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">
          Welcome, {{ page.props.auth.user.name }} 👋
        </h1>
        <p class="text-gray-500">Admin Workshops</p>
      </div>

      <div class="flex gap-2">
        <Link
          :href="route('admin.dashboard')"
          class="rounded border px-4 py-2"
        >
          Dashboard
        </Link>

        <Link
          :href="route('admin.workshops.create')"
          class="rounded bg-black px-4 py-2 text-white"
        >
          New Workshop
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
      class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800"
    >
      {{ page.props.flash.success }}
    </div>

    <div
      v-if="page.props.flash?.error"
      class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800"
    >
      {{ page.props.flash.error }}
    </div>

    <div
      v-if="workshops.length === 0"
      class="rounded border border-dashed p-6 text-gray-600"
    >
      No workshops found.
    </div>

    <div v-else class="space-y-4">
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
        </div>

        <div class="space-y-1 text-sm">
          <p><strong>Starts:</strong> {{ workshop.starts_at }}</p>
          <p><strong>Duration:</strong> {{ workshop.duration_minutes }} minutes</p>
          <p><strong>Capacity:</strong> {{ workshop.capacity }}</p>
          <p><strong>Confirmed:</strong> {{ workshop.confirmed_count }}</p>
          <p><strong>Waiting list:</strong> {{ workshop.waiting_count }}</p>
          <p><strong>Available seats:</strong> {{ workshop.available_seats }}</p>
        </div>

        <div class="mt-4 flex gap-2">
          <Link
            :href="route('admin.workshops.edit', workshop.id)"
            class="rounded border px-4 py-2"
          >
            Edit
          </Link>

          <button
            @click="destroyWorkshop(workshop.id)"
            class="rounded border border-red-300 px-4 py-2 text-red-700"
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
</template>