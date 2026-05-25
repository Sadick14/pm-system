<script setup>
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { 
  FolderKanban, 
  Plus, 
  Search, 
  Filter, 
  X,
  LayoutGrid,
  ListTodo,
  CheckCircle2,
  Clock,
  AlertCircle,
  GripVertical,
  Edit2,
  Trash2,
  ChevronRight,
  Circle,
  Loader2
} from 'lucide-vue-next';

const props = defineProps({
    project: Object,
});

const form = useForm({
    title: '',
    description: '',
    priority: 'medium',
});

const showCreateModal = ref(false);
const viewMode = ref('board');
const searchQuery = ref('');
const filterPriority = ref('all');
const editingTask = ref(null);
const editForm = ref({ title: '', description: '', priority: 'medium' });

const submit = () => {
    form.post(`/projects/${props.project.id}/tasks`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            form.priority = 'medium';
            showCreateModal.value = false;
        },
    });
};

const moveTask = (task, status) => {
    useForm({ status }).patch(`/tasks/${task.id}/move`);
};

const grouped = (status) => {
    return props.project.tasks?.filter(t => t.status === status) || [];
};

const taskCounts = computed(() => ({
    todo: grouped('todo').length,
    in_progress: grouped('in_progress').length,
    done: grouped('done').length,
}));

const filteredTasks = computed(() => {
    let tasks = [...(props.project.tasks || [])];
    
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        tasks = tasks.filter(t => 
            t.title.toLowerCase().includes(query) || 
            (t.description && t.description.toLowerCase().includes(query))
        );
    }
    
    if (filterPriority.value !== 'all') {
        tasks = tasks.filter(t => (t.priority || 'medium') === filterPriority.value);
    }
    
    return tasks;
});

const priorityConfig = {
    high: { color: 'text-red-600', bg: 'bg-red-50', border: 'border-red-200', icon: '🔴' },
    medium: { color: 'text-yellow-600', bg: 'bg-yellow-50', border: 'border-yellow-200', icon: '🟡' },
    low: { color: 'text-green-600', bg: 'bg-green-50', border: 'border-green-200', icon: '🟢' }
};

const statusConfig = {
    todo: { label: 'To Do', color: 'text-gray-600', bg: 'bg-gray-100', icon: Circle },
    in_progress: { label: 'In Progress', color: 'text-blue-600', bg: 'bg-blue-100', icon: Clock },
    done: { label: 'Done', color: 'text-green-600', bg: 'bg-green-100', icon: CheckCircle2 }
};

const startEdit = (task) => {
    editingTask.value = task;
    editForm.value = {
        title: task.title,
        description: task.description || '',
        priority: task.priority || 'medium'
    };
};

const saveEdit = () => {
    if (editingTask.value) {
        useForm(editForm.value).patch(`/tasks/${editingTask.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                editingTask.value = null;
            }
        });
    }
};

const deleteTask = (task) => {
    if (confirm('Delete this task?')) {
        useForm({}).delete(`/tasks/${task.id}`);
    }
};

const getPriorityBadge = (priority) => {
    const config = priorityConfig[priority || 'medium'];
    return `${config.bg} ${config.color} px-2 py-0.5 rounded-md text-xs font-medium flex items-center gap-1`;
};
</script>

<template>
    <Head :title="`${project.name} - Tasks`" />
    
    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header with GitHub-style breadcrumb -->
            <div class="mb-6">
                <!-- <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                    <a href="/projects" class="hover:text-blue-600 transition-colors">Projects</a>
                    <ChevronRight class="w-4 h-4" />
                    <span class="text-gray-900 font-medium">{{ project.name }}</span>
                </div> -->
                
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg shadow-blue-200">
                            <FolderKanban class="w-6 h-6 text-white" />
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">{{ project.name }} Tasks</h1>
                            <p class="text-sm text-gray-500 mt-0.5">{{ project.description || 'No description provided' }}</p>
                            <div class="flex items-center gap-3 mt-2">
                                <div class="flex items-center gap-1 text-xs text-gray-500">
                                    <CheckCircle2 class="w-3.5 h-3.5 text-green-500" />
                                    <span>{{ taskCounts.done }} / {{ props.project.tasks?.length || 0 }} completed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button 
                        @click="showCreateModal = true"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-all shadow-sm hover:shadow-md"
                    >
                        <Plus class="w-4 h-4" />
                        New Task
                    </button>
                </div>
            </div>

            <!-- Toolbar -->
            <div class="bg-white rounded-xl border border-gray-200 mb-6">
                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <button 
                            @click="viewMode = 'board'"
                            :class="viewMode === 'board' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                            class="p-2 rounded-lg transition-all"
                        >
                            <LayoutGrid class="w-5 h-5" />
                        </button>
                        <div class="w-px h-5 bg-gray-200"></div>
                        <div class="relative">
                            <Search class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Search tasks..." 
                                class="pl-9 pr-3 py-1.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64"
                            />
                        </div>
                        <select 
                            v-model="filterPriority"
                            class="px-3 py-1.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="all">All priorities</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    
                </div>
            </div>

            <!-- KANBAN BOARD VIEW -->
            <div v-if="viewMode === 'board'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- To Do Column -->
                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <div class="bg-white border-b border-gray-200 px-4 py-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Circle class="w-4 h-4 text-gray-500" />
                                <h2 class="font-semibold text-gray-900">To Do</h2>
                            </div>
                            <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ taskCounts.todo }}</span>
                        </div>
                    </div>
                    <div class="p-3 min-h-[500px] max-h-[600px] overflow-y-auto space-y-2">
                        <div 
                            v-for="task in grouped('todo').filter(t => filterPriority === 'all' || (t.priority || 'medium') === filterPriority).filter(t => !searchQuery || t.title.toLowerCase().includes(searchQuery.toLowerCase()))" 
                            :key="task.id" 
                            class="bg-white rounded-lg p-3 shadow-sm border border-gray-200 hover:shadow-md hover:border-gray-300 transition-all group"
                        >
                            <div class="flex items-start justify-between">
                                <h3 class="font-medium text-gray-900 text-sm flex-1">{{ task.title }}</h3>
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-1">
                                    <button @click="startEdit(task)" class="p-1 hover:bg-gray-100 rounded">
                                        <Edit2 class="w-3 h-3 text-gray-400" />
                                    </button>
                                    <button @click="deleteTask(task)" class="p-1 hover:bg-gray-100 rounded">
                                        <Trash2 class="w-3 h-3 text-red-400" />
                                    </button>
                                </div>
                            </div>
                            <p v-if="task.description" class="text-xs text-gray-500 mt-1 line-clamp-2">{{ task.description }}</p>
                            <div class="flex items-center justify-between mt-3">
                                <span :class="getPriorityBadge(task.priority || 'medium')">
                                    {{ priorityConfig[task.priority || 'medium'].icon }}
                                    {{ (task.priority || 'medium').toUpperCase() }}
                                </span>
                                <button 
                                    @click="moveTask(task, 'in_progress')" 
                                    class="text-xs font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1"
                                >
                                    Start <ChevronRight class="w-3 h-3" />
                                </button>
                            </div>
                        </div>
                        <div v-if="grouped('todo').length === 0" class="text-center py-12">
                            <ListTodo class="w-12 h-12 text-gray-300 mx-auto mb-2" />
                            <p class="text-sm text-gray-400">No tasks</p>
                        </div>
                    </div>
                </div>

                <!-- In Progress Column -->
                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <div class="bg-white border-b border-gray-200 px-4 py-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Clock class="w-4 h-4 text-blue-500" />
                                <h2 class="font-semibold text-gray-900">In Progress</h2>
                            </div>
                            <span class="bg-blue-100 text-blue-600 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ taskCounts.in_progress }}</span>
                        </div>
                    </div>
                    <div class="p-3 min-h-[500px] max-h-[600px] overflow-y-auto space-y-2">
                        <div 
                            v-for="task in grouped('in_progress')" 
                            :key="task.id" 
                            class="bg-white rounded-lg p-3 shadow-sm border-l-4 border-l-blue-500 border border-gray-200 hover:shadow-md transition-all group"
                        >
                            <div class="flex items-start justify-between">
                                <h3 class="font-medium text-gray-900 text-sm flex-1">{{ task.title }}</h3>
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-1">
                                    <button @click="startEdit(task)" class="p-1 hover:bg-gray-100 rounded">
                                        <Edit2 class="w-3 h-3 text-gray-400" />
                                    </button>
                                    <button @click="deleteTask(task)" class="p-1 hover:bg-gray-100 rounded">
                                        <Trash2 class="w-3 h-3 text-red-400" />
                                    </button>
                                </div>
                            </div>
                            <p v-if="task.description" class="text-xs text-gray-500 mt-1">{{ task.description }}</p>
                            <div class="flex items-center justify-between mt-3">
                                <span :class="getPriorityBadge(task.priority || 'medium')">
                                    {{ priorityConfig[task.priority || 'medium'].icon }}
                                    {{ (task.priority || 'medium').toUpperCase() }}
                                </span>
                                <button 
                                    @click="moveTask(task, 'done')" 
                                    class="text-xs font-medium text-green-600 hover:text-green-700 flex items-center gap-1"
                                >
                                    Complete <CheckCircle2 class="w-3 h-3" />
                                </button>
                            </div>
                        </div>
                        <div v-if="grouped('in_progress').length === 0" class="text-center py-12">
                            <Loader2 class="w-12 h-12 text-gray-300 mx-auto mb-2" />
                            <p class="text-sm text-gray-400">No active tasks</p>
                        </div>
                    </div>
                </div>

                <!-- Done Column -->
                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <div class="bg-white border-b border-gray-200 px-4 py-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="w-4 h-4 text-green-500" />
                                <h2 class="font-semibold text-gray-900">Done</h2>
                            </div>
                            <span class="bg-green-100 text-green-600 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ taskCounts.done }}</span>
                        </div>
                    </div>
                    <div class="p-3 min-h-[500px] max-h-[600px] overflow-y-auto space-y-2">
                        <div 
                            v-for="task in grouped('done')" 
                            :key="task.id" 
                            class="bg-white rounded-lg p-3 shadow-sm border border-gray-200 opacity-75 hover:opacity-100 transition-all"
                        >
                            <div class="flex items-start gap-2">
                                <CheckCircle2 class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" />
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-500 line-through text-sm">{{ task.title }}</h3>
                                    <p v-if="task.description" class="text-xs text-gray-400 line-through mt-0.5">{{ task.description }}</p>
                                </div>
                            </div>
                        </div>
                        <div v-if="grouped('done').length === 0" class="text-center py-12">
                            <CheckCircle2 class="w-12 h-12 text-gray-300 mx-auto mb-2" />
                            <p class="text-sm text-gray-400">Completed tasks appear here</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create Task Modal -->
            <div v-if="showCreateModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" @click.self="showCreateModal = false">
                <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Create New Task</h2>
                            <p class="text-sm text-gray-500 mt-1">Add to {{ project.name }}</p>
                        </div>
                        <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600">
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                    
                    <form @submit.prevent="submit" class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Task Title *</label>
                            <input 
                                v-model="form.title" 
                                type="text" 
                                placeholder="e.g., Implement authentication" 
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                required
                            />
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea 
                                v-model="form.description" 
                                placeholder="Add details about this task..." 
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition resize-none"
                            ></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                            <select v-model="form.priority" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button 
                                type="button"
                                @click="showCreateModal = false"
                                class="flex-1 px-4 py-2 border border-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors"
                            >
                                Cancel
                            </button>
                            <button 
                                type="submit"
                                :disabled="form.processing"
                                class="flex-1 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50"
                            >
                                {{ form.processing ? 'Creating...' : 'Create Task' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Task Modal -->
            <div v-if="editingTask" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" @click.self="editingTask = null">
                <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-gray-900">Edit Task</h2>
                        <button @click="editingTask = null" class="text-gray-400 hover:text-gray-600">
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                    <form @submit.prevent="saveEdit" class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input v-model="editForm.title" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea v-model="editForm.description" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                            <select v-model="editForm.priority" class="w-full px-3 py-2 border border-gray-200 rounded-lg">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="editingTask = null" class="flex-1 px-4 py-2 border border-gray-200 rounded-lg">Cancel</button>
                            <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
</style>