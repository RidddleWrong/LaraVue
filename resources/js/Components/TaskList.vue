<script setup>
import TaskItem from './TaskItem.vue'

defineProps({ tasks: Array })
const emit = defineEmits(['toggle-task', 'update-task', 'delete-task'])
</script>

<template>
    <ul>
        <TaskItem
            v-for="task in tasks"
            :key="task.id"
            :task="task"
            @toggle-task="emit('toggle-task', $event)"
            @update-task="emit('update-task', $event)"
            @delete-task="emit('delete-task', $event)"
        />
    </ul>
</template>
