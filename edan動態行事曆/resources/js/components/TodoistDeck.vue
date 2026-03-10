<template>
    <div class="luxury-card flex-1 flex flex-col">
        <!-- Header -->
        <div class="p-6 border-b border-luxury-gold/10 flex items-center justify-between">
            <h3 class="text-xl font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-luxury-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 11 3 3L22 4" /><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" /></svg>
                Priority Queue
            </h3>
            <div class="flex items-center gap-3">
                <button @click="fullscreen = true" class="p-2 rounded-full hover:bg-luxury-gold/10 text-luxury-gray/40 hover:text-luxury-gold transition-all" title="Expand to Fullscreen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                </button>
                <button @click="fetchTasks" :disabled="loading" id="refresh-btn" class="p-2 rounded-full hover:bg-luxury-gold/10 text-luxury-gray/40 hover:text-luxury-gold transition-all group" title="Synchronize Neural Deck">
                    <svg xmlns="http://www.w3.org/2000/svg" :class="{'animate-spin': loading}" class="w-4 h-4 group-active:rotate-180 transition-transform duration-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                </button>
                <div class="w-8 h-8 rounded-full bg-luxury-gold/10 flex items-center justify-center text-luxury-gold font-bold text-xs ring-2 ring-white">
                    {{ tasks.length }}
                </div>
            </div>
        </div>

        <!-- Project Filter Tabs -->
        <div v-if="Object.keys(projects).length > 0" class="px-6 py-4 border-b border-luxury-gold/5 bg-luxury-gray-deep/5 overflow-x-auto no-scrollbar flex items-center gap-4">
            <button @click="currentFilter = 'all'" 
                :class="currentFilter === 'all' ? 'bg-luxury-gold text-white shadow-luxury-glow' : 'text-luxury-gray/40 hover:text-luxury-gold'"
                class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-lg transition-all">All</button>
            <button v-for="(group, name) in projects" :key="name" @click="currentFilter = name"
                :class="currentFilter === name ? 'bg-luxury-gold text-white shadow-luxury-glow' : 'text-luxury-gray/40 hover:text-luxury-gold'"
                class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-lg transition-all whitespace-nowrap">
                {{ name }}
            </button>
        </div>

        <!-- Task List area -->
        <div class="p-6 flex-1 overflow-y-auto space-y-8 max-h-[500px] relative">
            <div v-if="loading && tasks.length === 0" class="absolute inset-0 flex items-center justify-center bg-white/50 backdrop-blur-sm z-10">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-10 h-10 border-4 border-luxury-gold/20 border-t-luxury-gold rounded-full animate-spin"></div>
                    <span class="text-[10px] font-bold text-luxury-gold uppercase tracking-[0.2em]">Neural Syncing...</span>
                </div>
            </div>

            <!-- Main Task Area -->
            <div v-for="(sections, projectName) in filteredProjects" :key="projectName" class="space-y-8">
                <div class="px-6 py-2 bg-luxury-gold/5 flex items-center justify-between">
                    <h4 class="text-[10px] font-black text-luxury-gold uppercase tracking-[0.2em] italic">{{ projectName }}</h4>
                </div>
                
                <div class="px-6 space-y-10">
                    <div v-for="(sectionTasks, sectionName) in sections" :key="sectionName" class="space-y-4">
                        <div class="flex items-center gap-3">
                            <h5 class="text-xs font-bold text-luxury-gray-deep">{{ sectionName }}</h5>
                            <span class="text-[9px] font-bold text-luxury-gray/30 px-2 py-0.5 bg-pearl-soft rounded-full">{{ sectionTasks.length }}</span>
                            <div class="h-px bg-luxury-gold/10 flex-1"></div>
                        </div>

                        <div class="space-y-3">
                            <div v-for="task in sectionTasks" :key="task.id" 
                                @click="openModal(task)"
                                class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-luxury-gold/5 hover:shadow-luxury-glow hover:-translate-y-0.5 transition-all cursor-pointer group relative overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-1" :class="getPriorityInfo(task.priority).color"></div>
                                <div class="mt-1 w-5 h-5 rounded-lg border-2 border-luxury-gold/10 flex-shrink-0 group-hover:bg-luxury-gold/10 transition-colors flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-luxury-gold opacity-0 group-hover:opacity-100 transition-opacity" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-luxury-gray-deep block truncate">{{ task.content }}</span>
                                        <div class="w-1.5 h-1.5 rounded-full" :class="getPriorityInfo(task.priority).color"></div>
                                    </div>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span v-if="task.due" class="text-[10px] font-bold text-luxury-gold/60 uppercase tracking-tighter flex items-center gap-1">
                                            {{ formatTime(task.due.date) }}
                                        </span>
                                        <span v-if="task.description" class="text-[10px] text-luxury-gray/40 italic truncate max-w-[150px]">
                                            {{ task.description }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="tasks.length === 0 && !loading" class="flex flex-col items-center justify-center py-20 text-center opacity-30">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                <p class="text-xs font-bold uppercase tracking-[0.2em]">Neural Deck Clear</p>
            </div>
        </div>

        <!-- Fullscreen Mission Deck (Teleported to Body) -->
        <Teleport to="body">
            <div v-if="fullscreen" class="fixed inset-0 z-[150] bg-white backdrop-blur-3xl flex flex-col animate-in fade-in zoom-in-95 duration-500">
                <!-- Fullscreen Header -->
                <div class="px-12 py-8 border-b border-luxury-gold/10 flex items-center justify-between bg-white/50">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 bg-luxury-gray-deep rounded-2xl flex items-center justify-center shadow-luxury-glow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-luxury-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m9 11 3 3L22 4" /><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" /></svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-black text-luxury-gray-deep tracking-tighter uppercase italic">Mission Command Deck</h2>
                            <p class="text-sm font-bold text-luxury-gold/60 tracking-widest uppercase mt-1">Strategic Workspace // System Ready</p>
                        </div>
                    </div>
                    <button @click="fullscreen = false" class="p-4 rounded-full hover:bg-luxury-gold/10 text-luxury-gray/40 hover:text-luxury-gray transition-all shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Fullscreen Content -->
                <div class="flex-1 overflow-hidden flex bg-pearl-soft/30">
                    <!-- Sidebar: Project Filter -->
                    <div class="w-80 border-r border-luxury-gold/5 bg-white/50 p-8 flex flex-col justify-between">
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-black text-luxury-gray/30 uppercase tracking-[0.3em] mb-4">Neural Nodes</h4>
                            <button @click="currentFilter = 'all'" 
                                :class="currentFilter === 'all' ? 'bg-luxury-gray-deep text-white shadow-xl translate-x-2' : 'hover:bg-luxury-gold/5 text-luxury-gray/60 italic'"
                                class="w-full text-left px-6 py-4 rounded-2xl transition-all duration-300 font-bold uppercase text-xs flex items-center justify-between group">
                                All Missions 
                                <span v-if="currentFilter === 'all'" class="w-2 h-2 rounded-full bg-luxury-gold animate-pulse"></span>
                            </button>
                            <button v-for="(sections, name) in projects" :key="name" @click="currentFilter = name"
                                :class="currentFilter === name ? 'bg-luxury-gray-deep text-white shadow-xl translate-x-2' : 'hover:bg-luxury-gold/5 text-luxury-gray/60 italic'"
                                class="w-full text-left px-6 py-4 rounded-2xl transition-all duration-300 font-bold uppercase text-xs flex items-center justify-between group">
                                {{ name }}
                                <span v-if="currentFilter === name" class="w-2 h-2 rounded-full bg-luxury-gold animate-pulse"></span>
                            </button>
                        </div>

                        <!-- Quick Add Mini Form -->
                        <div class="bg-luxury-gray-deep/5 p-6 rounded-3xl border border-luxury-gold/10 space-y-4">
                            <span class="text-[9px] font-black text-luxury-gold uppercase tracking-widest">Quick Deploy</span>
                            <input v-model="newTask.content" @keyup.enter="addTask" placeholder="Mission title..." class="w-full bg-white border border-luxury-gold/10 rounded-xl px-4 py-2 text-xs focus:ring-2 ring-luxury-gold/20 outline-none">
                            <select v-model="newTask.project_id" class="w-full bg-white border border-luxury-gold/10 rounded-xl px-4 py-2 text-[10px] outline-none">
                                <option :value="null">Inbox</option>
                                <option v-for="p in rawProjects" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                            <button @click="addTask" :disabled="!newTask.content || loading" class="w-full luxury-button !py-2 text-[10px] font-bold">Deploy Mission</button>
                        </div>
                    </div>

                    <!-- Main List Area (Fullscreen) -->
                    <div class="flex-1 overflow-y-auto p-12 no-scrollbar">
                        <div class="max-w-5xl mx-auto space-y-16">
                            <div v-for="(sections, projectName) in filteredProjects" :key="projectName" class="space-y-12">
                                <div class="flex items-center gap-6">
                                    <h3 class="text-4xl font-black text-luxury-gray-deep italic opacity-80">{{ projectName }}</h3>
                                    <div class="h-1 bg-luxury-gold/20 flex-1 rounded-full"></div>
                                </div>
                                
                                <div v-for="(sectionTasks, sectionName) in sections" :key="sectionName" class="space-y-6">
                                    <div class="flex items-center gap-4">
                                        <h4 class="text-xl font-bold text-luxury-gray-deep/70">{{ sectionName }}</h4>
                                        <span class="text-xs font-bold text-luxury-gold/40 italic">{{ sectionTasks.length }} assets</span>
                                        <div class="h-px bg-luxury-gold/5 flex-1"></div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                        <div v-for="task in sectionTasks" :key="task.id" 
                                            class="flex flex-col gap-4 p-8 rounded-[2.5rem] bg-white border-2 border-transparent hover:border-luxury-gold/10 hover:shadow-2xl transition-all duration-500 relative overflow-hidden group">
                                            <div class="absolute top-0 left-0 w-2 h-full" :class="getPriorityInfo(task.priority).color"></div>
                                            
                                            <div class="flex justify-between items-start">
                                                <div @click="openModal(task)" class="cursor-pointer flex-1">
                                                    <div class="flex items-center gap-3">
                                                        <h4 class="text-2xl font-bold text-luxury-gray-deep group-hover:text-luxury-gold transition-colors">{{ task.content }}</h4>
                                                        <div class="w-3 h-3 rounded-full shadow-luxury-glow" :class="getPriorityInfo(task.priority).color"></div>
                                                    </div>
                                                    <p v-if="task.description" class="text-luxury-gray/50 italic text-base mt-2 leading-relaxed">{{ task.description }}</p>
                                                </div>
                                                
                                                <!-- Actions -->
                                                <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <button @click.stop="updatePriority(task)" class="p-3 rounded-xl hover:bg-luxury-gold/10 text-luxury-gray/40 hover:text-luxury-gold transition-all" title="Cycle Priority">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-3 3-3-3"/><path d="M12 3v18"/><path d="m9 6 3-3 3 3"/></svg>
                                                    </button>
                                                    <button @click.stop="deleteTask(task.id)" class="p-3 rounded-xl hover:bg-red-50 text-luxury-gray/40 hover:text-red-500 transition-all">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-4 mt-2">
                                                <span v-if="task.due" class="px-4 py-1.5 bg-luxury-gold/5 text-luxury-gold text-xs font-black uppercase tracking-widest rounded-xl">
                                                    {{ task.due.string || formatTime(task.due.date) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- Task Detail Modal (Editable) -->
        <Teleport to="body">
            <div v-if="selectedTask" class="fixed inset-0 z-[200] flex items-center justify-center p-6 bg-luxury-gray-deep/80 backdrop-blur-xl transition-all duration-300">
                <div class="luxury-card w-full max-w-lg overflow-hidden shadow-2xl scale-in-center">
                    <div class="h-2 shadow-luxury-glow" :class="getPriorityInfo(selectedTask.priority).color"></div>
                    <div class="p-8 space-y-6">
                        <div class="flex justify-between items-start">
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-luxury-gold">{{ selectedTask.project_name }}</span>
                            <button @click="closeModal" class="text-luxury-gray/40 hover:text-luxury-gray transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Title Input -->
                            <div class="space-y-1">
                                <label class="text-[9px] font-bold text-luxury-gray/30 uppercase tracking-widest">Mission Title</label>
                                <input v-model="editTask.content" class="w-full text-2xl font-bold text-luxury-gray-deep bg-pearl-soft/50 border border-luxury-gold/10 rounded-xl px-4 py-2 focus:ring-2 ring-luxury-gold/20 outline-none">
                            </div>

                            <div v-if="selectedTask.due" class="flex items-center gap-2 text-luxury-gold/60 font-bold text-xs uppercase tracking-tighter">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/></svg> 
                                Target: {{ selectedTask.due.string }}
                            </div>

                            <!-- Description Input -->
                            <div class="space-y-1">
                                <label class="text-[9px] font-bold text-luxury-gray/30 uppercase tracking-widest">Intelligence Brief</label>
                                <textarea v-model="editTask.description" rows="4" class="w-full text-sm text-luxury-gray/70 bg-pearl-soft/50 border border-luxury-gold/10 rounded-xl px-4 py-3 focus:ring-2 ring-luxury-gold/20 outline-none resize-none italic" placeholder="No additional intelligence recorded..."></textarea>
                            </div>
                        </div>

                        <div class="pt-4 flex items-center gap-3">
                            <button @click="saveTask" :disabled="loading" class="luxury-button !py-3 flex-1 flex items-center justify-center gap-2 shadow-luxury-glow">
                                <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                Update Mission
                            </button>
                            <button @click="closeModal" class="p-3 rounded-2xl border border-luxury-gold/20 text-luxury-gray/60 hover:bg-luxury-gold/5 transition-all">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            tasks: [],
            projects: {},
            loading: false,
            currentFilter: 'all',
            selectedTask: null,
            fullscreen: false,
            rawProjects: [],
            newTask: {
                content: '',
                project_id: null,
                priority: 1
            },
            editTask: {
                content: '',
                description: ''
            }
        }
    },
    computed: {
        filteredProjects() {
            if (this.currentFilter === 'all') return this.projects;
            const result = {};
            if (this.projects[this.currentFilter]) {
                result[this.currentFilter] = this.projects[this.currentFilter];
            }
            return result;
        }
    },
    methods: {
        async fetchTasks() {
            this.loading = true;
            try {
                const response = await axios.get('/data/todoist-tasks');
                this.tasks = response.data.tasks;
                this.projects = response.data.projects;
                this.rawProjects = response.data.rawProjects;
            } catch (error) {
                console.error("Neural Deck Error:", error);
            } finally {
                this.loading = false;
            }
        },
        async addTask() {
            if (!this.newTask.content) return;
            this.loading = true;
            try {
                await axios.post('/data/todoist-tasks', this.newTask);
                this.newTask.content = '';
                await this.fetchTasks();
            } catch (error) {
                console.error("Deployment Error:", error);
            } finally {
                this.loading = false;
            }
        },
        async deleteTask(id) {
            if (!confirm("Terminate this mission?")) return;
            this.loading = true;
            try {
                await axios.delete(`/data/todoist-tasks/${id}`);
                await this.fetchTasks();
            } catch (error) {
                console.error("Deletion Error:", error);
            } finally {
                this.loading = false;
            }
        },
        async updatePriority(task) {
            // Cycle 1 -> 2 -> 3 -> 4 -> 1
            const nextPriority = task.priority >= 4 ? 1 : task.priority + 1;
            this.loading = true;
            try {
                await axios.patch(`/data/todoist-tasks/${task.id}`, { priority: nextPriority });
                await this.fetchTasks();
            } catch (error) {
                console.error("Priority Re-calibration Error:", error);
            } finally {
                this.loading = false;
            }
        },
        async saveTask() {
            if (!this.selectedTask) return;
            this.loading = true;
            try {
                await axios.patch(`/data/todoist-tasks/${this.selectedTask.id}`, {
                    content: this.editTask.content,
                    description: this.editTask.description
                });
                await this.fetchTasks();
                this.closeModal();
            } catch (error) {
                console.error("Mission Update Error:", error);
            } finally {
                this.loading = false;
            }
        },
        getPriorityInfo(level) {
            const map = {
                4: { label: 'Critical', color: 'bg-red-500', border: 'border-red-500/20' },
                3: { label: 'High', color: 'bg-orange-400', border: 'border-orange-400/20' },
                2: { label: 'Standard', color: 'bg-luxury-gold', border: 'border-luxury-gold/20' },
                1: { label: 'Low', color: 'bg-luxury-gray/40', border: 'border-luxury-gray/10' }
            };
            return map[level] || map[1];
        },
        getTasksByPriority(group, level) {
            return (group || []).filter(t => t.priority === level);
        },
        formatTime(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const now = new Date();
            const diffTime = Math.abs(date - now);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays === 1 ? 'Today' : `${diffDays} days away`;
        },
        openModal(task) {
            console.log("Opening Task Intelligence:", task);
            this.selectedTask = task;
            this.editTask.content = task.content;
            this.editTask.description = task.description || '';
        },
        closeModal() {
            this.selectedTask = null;
            this.editTask.content = '';
            this.editTask.description = '';
        }
    },
    mounted() {
        this.fetchTasks();
    }
}
</script>

<style scoped>
.scale-in-center {
	animation: scale-in-center 0.3s cubic-bezier(0.250, 0.460, 0.450, 0.940) both;
}
@keyframes scale-in-center {
  0% { transform: scale(0.9); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
