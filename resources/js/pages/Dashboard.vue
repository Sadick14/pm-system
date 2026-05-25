<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineProps<{
    projects: Array<any>;
    taskCount: number;
    projectCount: number;
    completedTasks: number;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-6 p-6 max-w-7xl mx-auto">
        <!-- HEADER STATS -->
        <div class="grid md:grid-cols-3 gap-6">
            <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                <div class="absolute top-0 right-0 w-20 h-20 bg-blue-50 rounded-bl-3xl -mr-8 -mt-8"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-blue-100 rounded-xl">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Active</span>
                    </div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Total Projects</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ projectCount }}</p>
                </div>
            </div>

            <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                <div class="absolute top-0 right-0 w-20 h-20 bg-purple-50 rounded-bl-3xl -mr-8 -mt-8"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-purple-100 rounded-xl">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">All</span>
                    </div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Total Tasks</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ taskCount }}</p>
                </div>
            </div>

            <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                <div class="absolute top-0 right-0 w-20 h-20 bg-green-50 rounded-bl-3xl -mr-8 -mt-8"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-green-100 rounded-xl">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">Completed</span>
                    </div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Completed Tasks</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ completedTasks }}</p>
                </div>
            </div>
        </div>

        <!-- RECENT PROJECTS SECTION -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Recent Projects</h2>
                    <p class="text-sm text-gray-500 mt-1">Your latest projects and their progress</p>
                </div>
                <a 
                    :href="'/projects'" 
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1"
                >
                    View all
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <div v-if="projects.length === 0" class="text-center py-12">
                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <p class="text-gray-500 font-medium">No projects yet</p>
                <p class="text-sm text-gray-400 mt-1">Create your first project to get started</p>
                <a 
                    :href="'/projects/create'" 
                    class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Project
                </a>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <a
                    v-for="project in projects.slice(0, 6)"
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
                                <span>Updated recently</span>
                            </div>
                            <div class="flex -space-x-1">
                                <div class="w-6 h-6 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center">
                                    <span class="text-xs font-medium text-blue-600">+</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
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