<script setup>
import { ref } from 'vue'

const props = defineProps({ task: Object })
const emit = defineEmits(['toggle-task', 'update-task', 'delete-task'])

const editing = ref(false)
const title = ref(props.task.title)

function save() {
    emit('update-task', { id: props.task.id, title: title.value })
    editing.value = false
}
</script>

<template>
    <li class="flex bg-gray-50 rounded p-3 mb-2">
        <!-- normal view -->
        <div v-if="!editing" class="gap-2 flex flex-1 items-center">
            <input type="checkbox" :checked="props.task.completed"
                   @change="emit('toggle-task', props.task)">
            <span class="flex-1"
                  :class="{ 'line-through text-gray-400' : props.task.completed }">
        {{ props.task.title }}
      </span>
            <button class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 text-sm text-white rounded"
                    @click="editing = true">
                Edit
            </button>
            <button class="bg-red-500 hover:bg-red-600 px-3 py-1 text-sm text-white rounded"
                    @click="emit('delete-task', props.task)">
                Delete
            </button>
        </div>

        <!-- edit mode -->
        <div v-else class="flex gap-2 flex-1">
            <input v-model="title"
                   class="flex-1 rounded focus:ring-2"
                   type="text">
            <button class="bg-green-500 hover:bg-green-600 px-3 py-1 text-white text-sm rounded"
                    @click="save">
                Save
            </button>
            <button class="bg-gray-500 hover:bg-gray-600 px-3 py-1 text-white text-sm rounded"
                    @click="editing = false">
                Cancel
            </button>
        </div>
    </li>
</template>
