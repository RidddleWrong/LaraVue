<script setup>
import { useForm } from '@inertiajs/vue3'
import TaskForm from '@/Components/TaskForm.vue'
import TaskList from '@/Components/TaskList.vue'

defineProps({ tasks: Array })

// 🟢 метод: додати
function addTask(task) {
    const form = useForm({ title: task.title })
    form.post('/tasks')
}

// 🟢 метод: переключити
function toggleTask(task) {
    const form = useForm({ completed: !task.completed })
    form.patch(`/tasks/${task.id}`)
}

// 🟢 метод: оновити (редагувати)
function updateTask(task) {
    const form = useForm({ title: task.title })
    form.patch(`/tasks/${task.id}`)
}

// 🟢 метод: видалити
function deleteTask(task) {
    const form = useForm({})
    form.delete(`/tasks/${task.id}`)
}
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="p-6 max-w-lg w-full mx-auto bg-white rounded shadow">
            <h1 class="text-2xl font-bold mb-4 text-center">Task Manager</h1>

            <!-- форма -->
            <TaskForm @add-task="addTask" />

            <!-- список -->
            <TaskList
                :tasks="tasks"
                @toggle-task="toggleTask"
                @update-task="updateTask"
                @delete-task="deleteTask"
            />
        </div>
    </div>
</template>
