<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-indigo-50/30 to-purple-50/30 dark:from-gray-900 dark:via-gray-900 dark:to-indigo-950/20">
        <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Hero -->
            <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 lg:p-10">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/10 rounded-full translate-y-1/3 -translate-x-1/3 blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight">Create New Survey</h1>
                    <p class="mt-2 text-white/80 text-lg">Design your survey with our powerful builder</p>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Survey Details -->
                <div class="bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6 lg:p-8">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Survey Details
                    </h2>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Survey Title</label>
                            <input v-model="form.title" type="text" required
                                class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                placeholder="e.g., Customer Satisfaction Survey">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                            <textarea v-model="form.description" rows="3"
                                class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                placeholder="Tell respondents what this survey is about..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Category</label>
                            <select v-model="form.category_id"
                                class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                                <option :value="null">No category</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Questions Section -->
                <div class="bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6 lg:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Questions <span class="text-indigo-500 dark:text-indigo-400">({{ questions.length }})</span>
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Add questions to your survey</p>
                        </div>
                        <button @click="openTypeSelector" type="button"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg shadow-indigo-500/25 hover:shadow-xl">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Question
                        </button>
                    </div>

                    <!-- Questions List -->
                    <draggable v-model="questions" item-key="key" handle=".drag-handle" class="space-y-4" animation="250">
                        <template #item="{ element: q, index }">
                            <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md hover:border-indigo-200 dark:hover:border-indigo-800 transition-all overflow-hidden">
                                <div class="p-5 lg:p-6">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start gap-4 flex-1 min-w-0">
                                            <div class="flex-shrink-0 w-9 h-9 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-xl flex items-center justify-center text-sm font-bold shadow-sm mt-0.5 drag-handle cursor-grab">
                                                {{ index + 1 }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ q.question_text || 'Untitled Question' }}</p>
                                                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="typeBadge(q.type)">{{ typeLabel(q.type) }}</span>
                                                    <span v-if="q.is_required" class="inline-flex items-center gap-1 text-xs text-red-500 dark:text-red-400">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"/></svg>
                                                        Required
                                                    </span>
                                                    <span v-if="hasCondition(q)" class="inline-flex items-center gap-1 text-xs text-amber-600 dark:text-amber-400">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-18 0 8 8 0 0118 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                                        Conditional
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1 ml-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button @click="editQuestion(index)" type="button" title="Edit question"
                                                class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="removeQuestion(index)" type="button" title="Delete question"
                                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Question Preview -->
                                    <div class="mt-3 ml-13">
                                        <div v-if="q.type === 'short_answer'" class="border-b-2 border-dashed border-gray-300 dark:border-gray-600 pb-1 w-full max-w-xs">
                                            <span class="text-sm text-gray-400">Short answer text</span>
                                        </div>
                                        <div v-else-if="q.type === 'paragraph'" class="border-b-2 border-dashed border-gray-300 dark:border-gray-600 pb-1">
                                            <span class="text-sm text-gray-400">Long answer text</span>
                                        </div>
                                        <div v-else-if="q.type === 'multiple_choice'" class="space-y-1.5">
                                            <div v-for="(opt, oi) in q.options" :key="oi" class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded-full border-2 border-gray-400 dark:border-gray-500"></div>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ opt || `Option ${oi + 1}` }}</span>
                                            </div>
                                        </div>
                                        <div v-else-if="q.type === 'checkboxes'" class="space-y-1.5">
                                            <div v-for="(opt, oi) in q.options" :key="oi" class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded border-2 border-gray-400 dark:border-gray-500"></div>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ opt || `Option ${oi + 1}` }}</span>
                                            </div>
                                        </div>
                                        <div v-else-if="q.type === 'dropdown'" class="relative w-full max-w-xs">
                                            <div class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 bg-white dark:bg-gray-700 text-sm text-gray-400 flex items-center justify-between">
                                                <span>Choose an option</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </div>
                                        </div>
                                        <div v-else-if="q.type === 'rating'" class="flex gap-1">
                                            <template v-for="n in 5" :key="n">
                                                <svg class="w-6 h-6 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            </template>
                                        </div>
                                        <div v-else-if="q.type === 'yes_no'" class="flex gap-4">
                                            <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">● Yes</span>
                                            <span class="text-sm text-gray-400">○ No</span>
                                        </div>
                                        <div v-if="hasCondition(q)" class="mt-2 flex items-center gap-1.5 text-xs text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20 px-3 py-1.5 rounded-lg">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-18 0 8 8 0 0118 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                            Show if "{{ getConditionPreview(q) }}"
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </draggable>

                    <!-- Empty State -->
                    <div v-if="questions.length === 0" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-2xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium mb-1">No questions yet</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mb-4">Click the button above to start adding questions</p>
                        <button @click="openTypeSelector" type="button"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add First Question
                        </button>
                    </div>

                    <!-- Submit -->
                    <div v-if="questions.length > 0" class="flex justify-end pt-6 mt-6 border-t border-gray-200 dark:border-gray-700/50">
                        <button type="submit" :disabled="submitting || questions.length === 0"
                            class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 disabled:opacity-50 shadow-lg shadow-indigo-500/25 hover:shadow-xl">
                            <svg v-if="submitting" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ submitting ? 'Creating...' : 'Create Survey' }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Question Modal -->
            <Teleport to="body">
                <transition name="modal">
                    <div v-if="showTypeSelector" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="closeModal">
                        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
                        <div class="relative bg-white dark:bg-gray-800 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                            <!-- Modal Header -->
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Choose Question Type</h3>
                                    <button @click="closeModal" type="button"
                                        class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Select a question type to get started</p>
                            </div>

                            <!-- Type Selection Grid -->
                            <div v-if="!modalSelectedType" class="p-6">
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    <button v-for="qt in questionTypes" :key="qt.value" @click="selectType(qt.value)" type="button"
                                        class="flex flex-col items-center p-5 rounded-2xl border-2 border-gray-200 dark:border-gray-600 hover:border-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-all group">
                                        <span class="text-3xl mb-2 group-hover:scale-110 transition-transform">{{ qt.icon }}</span>
                                        <span class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">{{ qt.label }}</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Question Form -->
                            <div v-else class="p-6">
                                <div class="flex items-center justify-between mb-5">
                                    <div class="flex items-center gap-3">
                                        <button @click="modalSelectedType = null" type="button"
                                            class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xl">{{ currentTypeDef?.icon }}</span>
                                            <span class="text-lg font-semibold text-gray-900 dark:text-white">{{ currentTypeDef?.label }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-5">
                                    <!-- Question Text -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Question</label>
                                        <input v-model="modalQuestion.question_text" type="text" required
                                            class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-lg"
                                            placeholder="Enter your question...">
                                    </div>

                                    <!-- Options Editor -->
                                    <div v-if="['multiple_choice', 'checkboxes', 'dropdown'].includes(modalSelectedType)">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Options</label>
                                        <div v-for="(opt, oi) in modalQuestion.options" :key="oi" class="flex items-center gap-2 mb-2">
                                            <span v-if="modalSelectedType === 'multiple_choice'" class="w-4 h-4 rounded-full border-2 border-gray-400 flex-shrink-0"></span>
                                            <span v-else-if="modalSelectedType === 'checkboxes'" class="w-4 h-4 rounded border-2 border-gray-400 flex-shrink-0"></span>
                                            <span v-else class="text-sm text-gray-400">○</span>
                                            <input v-model="modalQuestion.options[oi]" type="text" required
                                                class="flex-1 px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                                                :placeholder="`Option ${oi + 1}`">
                                            <button @click="modalQuestion.options.splice(oi, 1)" type="button"
                                                class="text-red-400 hover:text-red-600 dark:hover:text-red-400 p-1.5 flex-shrink-0 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <button @click="modalQuestion.options.push('')" type="button"
                                            class="inline-flex items-center gap-1 text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 font-medium mt-1 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            Add Option
                                        </button>
                                    </div>

                                    <!-- Conditions Builder -->
                                    <div class="border border-gray-200 dark:border-gray-600 rounded-2xl p-5">
                                        <div class="flex items-center justify-between mb-3">
                                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-1.5">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-18 0 8 8 0 0118 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                                Conditional Logic
                                            </label>
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" v-model="hasConditionEnabled" class="sr-only peer">
                                                <div class="w-9 h-5 bg-gray-200 dark:bg-gray-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                                            </label>
                                        </div>
                                        <div v-if="hasConditionEnabled" class="space-y-3">
                                            <div>
                                                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Show this question only if...</label>
                                                <select v-model="modalCondition.question_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                                    <option value="">Select a question</option>
                                                    <option v-for="(q, i) in availableConditionQuestions" :key="q.key" :value="q.key">
                                                        Q{{ i + 1 }}: {{ q.question_text || 'Untitled' }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div v-if="modalCondition.question_id">
                                                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Value</label>
                                                <input v-if="conditionRefQuestion?.type === 'short_answer' || conditionRefQuestion?.type === 'paragraph'"
                                                    v-model="modalCondition.value" type="text" placeholder="Enter value..."
                                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                                <select v-else v-model="modalCondition.value"
                                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                                    <option value="">Select value</option>
                                                    <option v-if="conditionRefQuestion?.type === 'yes_no'" value="Yes">Yes</option>
                                                    <option v-if="conditionRefQuestion?.type === 'yes_no'" value="No">No</option>
                                                    <option v-for="opt in conditionRefQuestion?.options || []" :key="opt" :value="opt">{{ opt }}</option>
                                                </select>
                                            </div>
                                            <p v-if="!modalCondition.question_id" class="text-xs text-gray-400">Choose which previous question controls visibility</p>
                                        </div>
                                    </div>

                                    <!-- Required Toggle -->
                                    <div class="flex items-center justify-between py-2">
                                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Required</label>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" v-model="modalQuestion.is_required" class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                        </label>
                                    </div>

                                    <!-- Preview -->
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-5 border border-gray-200 dark:border-gray-600">
                                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Preview
                                        </p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white mb-3">{{ modalQuestion.question_text || 'Your question will appear here' }}</p>
                                        <div v-if="modalSelectedType === 'short_answer'"><div class="border-b-2 border-gray-300 dark:border-gray-500 pb-1 max-w-xs"><span class="text-sm text-gray-400">Short answer text</span></div></div>
                                        <div v-else-if="modalSelectedType === 'paragraph'"><div class="border-b-2 border-gray-300 dark:border-gray-500 pb-1"><span class="text-sm text-gray-400">Long answer text</span></div></div>
                                        <div v-else-if="modalSelectedType === 'multiple_choice'" class="space-y-1.5">
                                            <div v-for="(opt, oi) in modalQuestion.options.filter(o => o)" :key="oi" class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded-full border-2 border-gray-400"></div>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ opt }}</span>
                                            </div>
                                        </div>
                                        <div v-else-if="modalSelectedType === 'checkboxes'" class="space-y-1.5">
                                            <div v-for="(opt, oi) in modalQuestion.options.filter(o => o)" :key="oi" class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded border-2 border-gray-400"></div>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ opt }}</span>
                                            </div>
                                        </div>
                                        <div v-else-if="modalSelectedType === 'dropdown'" class="relative max-w-xs">
                                            <div class="border border-gray-300 dark:border-gray-500 rounded-lg px-4 py-2 bg-white dark:bg-gray-700 text-sm text-gray-400 flex items-center justify-between">
                                                <span>Choose an option</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </div>
                                        </div>
                                        <div v-else-if="modalSelectedType === 'rating'" class="flex gap-1">
                                            <template v-for="n in 5" :key="n">
                                                <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            </template>
                                        </div>
                                        <div v-else-if="modalSelectedType === 'yes_no'" class="flex gap-4">
                                            <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">● Yes</span>
                                            <span class="text-sm text-gray-400">○ No</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Actions -->
                                <div class="flex justify-end gap-3 mt-6 pt-5 border-t border-gray-200 dark:border-gray-700">
                                    <button @click="closeModal" type="button"
                                        class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                                        Cancel
                                    </button>
                                    <button @click="confirmAddQuestion" type="button"
                                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        {{ modalEditingIndex !== null ? 'Save Changes' : 'Add Question' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </transition>
            </Teleport>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useSurveyStore } from '../../stores/survey';
import api from '../../api/axios';
import draggable from 'vuedraggable';

const router = useRouter();
const surveyStore = useSurveyStore();
let keyCounter = 0;

const form = reactive({ title: '', description: '', category_id: null });
const questions = ref([]);
const submitting = ref(false);
const categories = ref([]);

const showTypeSelector = ref(false);
const modalSelectedType = ref(null);
const modalQuestion = reactive({ question_text: '', type: 'short_answer', is_required: false, options: [''] });
const modalCondition = reactive({ question_id: '', value: '' });
const modalEditingIndex = ref(null);
const hasConditionEnabled = ref(false);

const questionTypes = [
    { value: 'short_answer', label: 'Short Answer', icon: '📝' },
    { value: 'paragraph', label: 'Paragraph', icon: '📄' },
    { value: 'multiple_choice', label: 'Multiple Choice', icon: '🔘' },
    { value: 'checkboxes', label: 'Checkboxes', icon: '✅' },
    { value: 'dropdown', label: 'Dropdown', icon: '📋' },
    { value: 'rating', label: 'Rating (1-5)', icon: '⭐' },
    { value: 'yes_no', label: 'Yes/No', icon: '👍' },
];

const currentTypeDef = computed(() => questionTypes.find(t => t.value === modalSelectedType.value));
const availableConditionQuestions = computed(() => questions.value.filter((_, i) => i < questions.value.indexOf(questions.value.find(q => q.key === modalQuestion.key))));
const conditionRefQuestion = computed(() => questions.value.find(q => q.key.toString() === modalCondition.question_id));

function typeLabel(type) { return questionTypes.find(t => t.value === type)?.label || type.replace(/_/g, ' '); }
function typeBadge(type) {
    const map = {
        short_answer: 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
        paragraph: 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-300',
        multiple_choice: 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300',
        checkboxes: 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-300',
        dropdown: 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300',
        rating: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300',
        yes_no: 'bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-300',
    };
    return map[type] || 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
}
function hasCondition(q) { return q.conditions?.question_id; }
function getConditionPreview(q) {
    const refQ = questions.value.find(r => r.key === q.conditions?.question_id);
    return refQ ? `"${refQ.question_text || 'Untitled'}" = "${q.conditions?.value}"` : '';
}

function selectType(type) {
    modalSelectedType.value = type;
    modalQuestion.type = type;
    if (!['multiple_choice', 'checkboxes', 'dropdown'].includes(type)) {
        modalQuestion.options = [''];
    }
}

function openTypeSelector() {
    modalSelectedType.value = null;
    modalEditingIndex.value = null;
    modalQuestion.question_text = '';
    modalQuestion.type = 'short_answer';
    modalQuestion.is_required = false;
    modalQuestion.options = [''];
    modalCondition.question_id = '';
    modalCondition.value = '';
    hasConditionEnabled.value = false;
    showTypeSelector.value = true;
}

function closeModal() { showTypeSelector.value = false; }

function editQuestion(index) {
    const q = questions.value[index];
    modalEditingIndex.value = index;
    modalQuestion.key = q.key;
    modalQuestion.question_text = q.question_text;
    modalQuestion.type = q.type;
    modalQuestion.is_required = q.is_required;
    modalQuestion.options = [...q.options];
    modalSelectedType.value = q.type;

    if (q.conditions) {
        hasConditionEnabled.value = true;
        modalCondition.question_id = q.conditions.question_id?.toString() || '';
        modalCondition.value = q.conditions.value || '';
    } else {
        hasConditionEnabled.value = false;
        modalCondition.question_id = '';
        modalCondition.value = '';
    }
    showTypeSelector.value = true;
}

function removeQuestion(index) { questions.value.splice(index, 1); }

function confirmAddQuestion() {
    const condition = hasConditionEnabled.value && modalCondition.question_id
        ? { question_id: parseInt(modalCondition.question_id), value: modalCondition.value }
        : null;

    const q = {
        key: ++keyCounter,
        question_text: modalQuestion.question_text,
        type: modalSelectedType.value,
        is_required: modalQuestion.is_required,
        options: ['multiple_choice', 'checkboxes', 'dropdown'].includes(modalSelectedType.value)
            ? modalQuestion.options.filter(o => o.trim()) : [],
        conditions: condition,
    };

    if (modalEditingIndex.value !== null) {
        questions.value[modalEditingIndex.value] = q;
    } else {
        questions.value.push(q);
    }
    showTypeSelector.value = false;
}

async function handleSubmit() {
    if (questions.value.length === 0) return;
    submitting.value = true;
    try {
        const data = await surveyStore.createSurvey({
            title: form.title,
            description: form.description,
            category_id: form.category_id,
            questions: questions.value.map(q => ({
                question_text: q.question_text,
                type: q.type,
                is_required: q.is_required,
                options: ['multiple_choice', 'checkboxes', 'dropdown'].includes(q.type) ? q.options.filter(o => o.trim()) : null,
                conditions: q.conditions,
            })),
        });
        window.__toast?.('Survey created successfully!', 'success');
        router.push(`/surveyer/surveys/${data.survey.id}/edit`);
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to create survey.', 'error');
    } finally {
        submitting.value = false;
    }
}

onMounted(async () => {
    try {
        const { data } = await api.get('/categories');
        categories.value = data.categories;
    } catch {}
});
</script>

<style>
.modal-enter-active, .modal-leave-active { transition: all 0.3s ease; }
.modal-enter-from { opacity: 0; }
.modal-leave-to { opacity: 0; }
</style>
