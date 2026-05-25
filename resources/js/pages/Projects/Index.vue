<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    projects: Array<{ id: number; name: string; description: string; created_at?: string }>;
}>();

const form = useForm({
    name: '',
    description: '',
});

const showCreateModal = ref(false);

const submit = () => {
    form.post('/projects', {
        onSuccess: () => {
            form.reset();
            showCreateModal.value = false;
        },
    });
};
</script>

<template>
    <Head title="Projects" />
    
    <div class="flex flex-col gap-6 p-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Projects</h1>
                <p class="text-sm text-gray-500 mt-1">Manage and organize all your projects</p>
            </div>
            <button 
                @click="showCreateModal = true"
                class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Project
            </button>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- Create New Project Card -->
            <button
                @click="showCreateModal = true"
                class="group relative bg-gradient-to-br from-gray-50 to-gray-100 border-2 border-dashed border-gray-300 rounded-xl hover:border-blue-400 hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 overflow-hidden min-h-[200px]"
            >
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-purple-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col items-center justify-center h-full p-6">
                    <div class="w-12 h-12 rounded-full bg-gray-200 group-hover:bg-blue-100 flex items-center justify-center mb-3 transition-colors">
                        <svg class="w-6 h-6 text-gray-500 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-600 group-hover:text-blue-600 transition-colors">Create New Project</h3>
                    <p class="text-sm text-gray-400 mt-1">Click to get started</p>
                </div>
            </button>

            <!-- Existing Projects Cards -->
            <a
                v-for="project in projects"
                :key="project.id"
                :href="`/projects/${project.id}`"
                class="group relative bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:shadow-lg transition-all duration-300 overflow-hidden"
            >
                <!-- Gradient bar at top -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                
                <div class="p-5">
                    <!-- Project header with icon -->
                    <div class="flex items-start justify-between mb-3">
                        <div class="p-2 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg group-hover:from-blue-100 group-hover:to-indigo-100 transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                            </svg>
                        </div>
                        <div class="flex gap-1">
                            <span class="text-xs text-gray-400 group-hover:text-blue-600 transition-colors">View details →</span>
                        </div>
                    </div>

                    <!-- Project name -->
                    <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-1">
                        {{ project.name }}
                    </h3>

                    <!-- Project description -->
                    <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                        {{ project.description || 'No description provided' }}
                    </p>

                    <!-- Meta information -->
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>ID: #{{ project.id }}</span>
                        </div>
                        <div class="flex -space-x-1">
                            <div class="w-6 h-6 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center">
                                <span class="text-xs font-medium text-blue-600">{{ project.name.charAt(0).toUpperCase() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Empty State (when no projects exist) -->
        <div v-if="projects.length === 0" class="text-center py-12">
            <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
            </div>
            <p class="text-gray-500 font-medium text-lg">No projects yet</p>
            <p class="text-sm text-gray-400 mt-1">Get started by creating your first project</p>
        </div>
    </div>

    <!-- Create Project Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" @click.self="showCreateModal = false">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full transform transition-all">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Create New Project</h2>
                    <p class="text-sm text-gray-500 mt-1">Fill in the details to get started</p>
                </div>
                <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form @submit.prevent="submit" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Project Name *</label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        placeholder="Enter project name" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        required
                    />
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea 
                        v-model="form.description" 
                        placeholder="Enter project description (optional)" 
                        rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition resize-none"
                    ></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button 
                        type="button"
                        @click="showCreateModal = false"
                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit"
                        :disabled="form.processing"
                        class="flex-1 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="form.processing">Creating...</span>
                        <span v-else>Create Project</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>