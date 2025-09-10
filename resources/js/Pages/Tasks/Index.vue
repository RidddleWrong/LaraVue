<script setup>
import {ref} from "vue";
import {useForm} from '@inertiajs/vue3'

defineProps({tasks: Array})

const newTaskForm = useForm({title: ''})
const editingForm = useForm({title: ''})
const editingTaskId = ref(null)
console.log(editingTaskId)

// Adding task
function addTask() {
    newTaskForm.post('/tasks', {
        onSuccess: () => newTaskForm.reset()
    })
}

// Toggle completion
function toggleTask(task) {
    const form = useForm({completed: !task.completed})
    form.patch(`/tasks/${task.id}`)
}

// Editing
function editTask(id) {
    editingForm.patch(`/tasks/${id}`, {
        onSuccess: () => editingTaskId.value = null
    })
}

function cancelEdit() {
    editingTaskId.value = null;
}

function startEdit(task) {
    editingTaskId.value = task.id
    editingForm.title = task.title
}

// Deleting task
function deleteTask(id) {
    newTaskForm.delete(`/tasks/${id}`)
}

</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="p-6 max-w-lg w-full mx-auto bg-white rounded shadow">
            <h1 class="text-2xl font-bold mb-4 text-center">Task Manager</h1>

            <form @submit.prevent="addTask" class="flex gap-2 mb-4">
                <input v-model="newTaskForm.title"
                       class="border flex-1 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                       type="text">
                <button
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded">
                    Add
                </button>
            </form>

            <div v-if="newTaskForm.errors.title" class="text-red-500">
                {{ newTaskForm.errors.title }}
            </div>

            <ul>
                <li v-for="task in tasks" :key="task.id"
                    class="flex bg-gray-50 rounded p-3 mb-2">

                    <div v-if="editingTaskId !== task.id"
                         class="gap-2 flex flex-1 items-center">
                        <input type="checkbox" @change="toggleTask(task)">
                        <span class="flex-1"
                              :class="{ 'line-through text-gray-400' : task.completed }">{{
                                task.title
                            }}</span>
                        <button
                            class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 text-sm text-white rounded"
                            @click="startEdit(task)">
                            Edit
                        </button>
                        <button
                            class="bg-red-500 hover:bg-red-600 px-3 py-1 text-sm text-white rounded"
                            @click="deleteTask(task.id)">
                            Delete
                        </button>
                    </div>

                    <div v-else class="flex gap-2 flex-1">
                        <input class="flex-1 rounded focus:ring-2"
                               v-model="editingForm.title" type="text">
                        <button
                            class="bg-green-500 hover:bg-green-600 px-3 py-1 text-white text-sm rounded"
                            @click="editTask(task.id)">
                            Save
                        </button>
                        <button
                            class="bg-gray-500 hover:bg-gray-600 px-3 py-1 text-white text-sm rounded"
                            @click="cancelEdit(task.id)">
                            Cancel
                        </button>
                    </div>
                </li>

            </ul>

        </div>
    </div>
</template>
