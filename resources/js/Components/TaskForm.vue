<script setup>
import { ref } from 'vue'

const emit = defineEmits(['add-task'])
const title = ref('')

function submit() {
    if (!title.value.trim()) return
    emit('add-task', { title: title.value })
    title.value = ''
}
</script>

<template>
    <form @submit.prevent="submit" class="flex gap-2 mb-4">
        <input v-model="title"
               class="border flex-1 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
               type="text"
               placeholder="New task...">
        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded">
            Add
        </button>
    </form>
</template>
