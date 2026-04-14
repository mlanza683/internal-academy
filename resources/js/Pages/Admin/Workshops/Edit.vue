<script setup>
import { Link, router, useForm, usePage } from '@inertiajs/vue3'

const page = usePage()

const props = defineProps({
  workshop: Object,
})

const form = useForm({
  title: props.workshop.title,
  description: props.workshop.description,
  starts_at: props.workshop.starts_at,
  duration_minutes: props.workshop.duration_minutes,
  capacity: props.workshop.capacity,
})

const logout = () => {
  router.post(route('logout'))
}

const submit = () => {
  form.put(route('admin.workshops.update', props.workshop.id))
}
</script>

<template>
  <div class="max-w-3xl p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">
          Welcome, {{ page.props.auth.user.name }} 👋
        </h1>
        <p class="text-gray-500">Edit Workshop</p>
      </div>

      <div class="flex gap-2">
        <Link
          :href="route('admin.workshops.index')"
          class="rounded border px-4 py-2"
        >
          Back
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

    <form @submit.prevent="submit" class="space-y-5 rounded border p-6 shadow-sm">
      <div>
        <label class="mb-1 block font-medium">Title</label>
        <input
          v-model="form.title"
          class="w-full rounded border p-3"
          type="text"
        />
        <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">
          {{ form.errors.title }}
        </div>
      </div>

      <div>
        <label class="mb-1 block font-medium">Description</label>
        <textarea
          v-model="form.description"
          class="w-full rounded border p-3"
          rows="4"
        />
        <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">
          {{ form.errors.description }}
        </div>
      </div>

      <div>
        <label class="mb-1 block font-medium">Date and time</label>
        <input
          v-model="form.starts_at"
          type="datetime-local"
          class="w-full rounded border p-3"
        />
        <div v-if="form.errors.starts_at" class="mt-1 text-sm text-red-600">
          {{ form.errors.starts_at }}
        </div>
      </div>

      <div>
        <label class="mb-1 block font-medium">Duration (minutes)</label>
        <input
          v-model="form.duration_minutes"
          type="number"
          min="15"
          class="w-full rounded border p-3"
        />
        <div v-if="form.errors.duration_minutes" class="mt-1 text-sm text-red-600">
          {{ form.errors.duration_minutes }}
        </div>
      </div>

      <div>
        <label class="mb-1 block font-medium">Capacity</label>
        <input
          v-model="form.capacity"
          type="number"
          min="1"
          class="w-full rounded border p-3"
        />
        <div v-if="form.errors.capacity" class="mt-1 text-sm text-red-600">
          {{ form.errors.capacity }}
        </div>
      </div>

      <div class="pt-2">
        <button
          type="submit"
          class="rounded bg-black px-5 py-2 text-white disabled:opacity-50"
          :disabled="form.processing"
        >
          Update
        </button>
      </div>
    </form>
  </div>
</template>