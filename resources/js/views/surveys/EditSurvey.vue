<template>
    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div v-if="loading" class="text-center py-20">
            <div class="animate-spin w-12 h-12 border-4 border-indigo-500 border-t-transparent rounded-full mx-auto mb-4"></div>
        </div>

        <template v-else-if="survey">
            <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold text-white">{{ survey.title }}</h1>
                        <p class="text-white/80">{{ survey.description || 'No description' }}</p>
                        <div class="flex items-center space-x-3 mt-3">
                            <span :class="survey.status === 'published'
                                ? 'bg-green-500/80 text-white'
                                : survey.status === 'closed'
                                ? 'bg-red-500/80 text-white'
                                : 'bg-yellow-500/80 text-white'"
                                class="px-4 py-1.5 rounded-full text-xs font-medium backdrop-blur-sm">
                                {{ survey.status === 'published' ? '● Published' : survey.status === 'closed' ? '● Closed' : '○ Draft' }}
                            </span>
                            <button @click="handleDuplicate" type="button"
                                class="px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white text-xs font-medium rounded-full hover:bg-white/30 transition border border-white/20">
                                Duplicate
                            </button>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button @click="handleToggleAnonymous" type="button"
                            class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-xl hover:bg-white/30 transition border border-white/20">
                            {{ survey.allow_anonymous ? 'Anonymous: ON' : 'Anonymous: OFF' }}
                        </button>
                        <a v-if="survey.status !== 'draft'" :href="`/api/surveyer/surveys/${survey.id}/export-csv`"
                            class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-xl hover:bg-white/30 transition border border-white/20">
                            Export CSV
                        </a>
                        <button v-if="survey.status !== 'draft'" @click="exportExcel" type="button"
                            class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-xl hover:bg-white/30 transition border border-white/20">
                            Export Excel
                        </button>
                        <button v-if="survey.status !== 'draft'" @click="exportPdf" type="button"
                            class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-xl hover:bg-white/30 transition border border-white/20">
                            Export PDF
                        </button>
                        <button v-if="survey.status === 'published'" @click="handleClose" type="button"
                            class="px-4 py-2 bg-red-500/80 text-white text-sm font-medium rounded-xl hover:bg-red-600 transition">
                            Close Survey
                        </button>
                        <button v-if="survey.status === 'closed'" @click="handleReopen" type="button"
                            class="px-4 py-2 bg-green-500/80 text-white text-sm font-medium rounded-xl hover:bg-green-600 transition">
                            Reopen
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Edit Details</h2>
                <form @submit.prevent="handleUpdate" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                        <input v-model="form.title" type="text" required
                            class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                        <textarea v-model="form.description" rows="3"
                            class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="submit" :disabled="updating"
                            class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all disabled:opacity-50 shadow-md">
                            {{ updating ? 'Saving...' : 'Save Changes' }}
                        </button>
                        <button v-if="survey.status === 'draft'" type="button" @click="handlePublish"
                            class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 text-white text-sm font-medium rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all shadow-md">
                            Publish Survey
                        </button>
                    </div>
                </form>
            </div>

            <!-- Questions List (Google Forms style) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Questions ({{ questions.length }})</h2>
                    <button @click="openTypeSelector" type="button"
                        class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                        + Add Question
                    </button>
                </div>

                <draggable v-model="questions" item-key="key" handle=".drag-handle" class="space-y-3" animation="250">
                    <template #item="{ element: q, index }">
                        <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-all overflow-hidden">
                            <div class="p-5">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center space-x-3 flex-1 min-w-0">
                                        <span class="drag-handle cursor-grab flex-shrink-0 w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-xl flex items-center justify-center text-sm font-bold shadow-sm">
                                            {{ index + 1 }}
                                        </span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ q.question_text || 'Untitled Question' }}</p>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <span class="text-xs px-2 py-0.5 rounded-full font-medium" :class="typeBadge(q.type)">
                                                    {{ typeLabel(q.type) }}
                                                </span>
                                                <span v-if="q.is_required" class="text-xs text-red-500">* Required</span>
                                                <span v-if="hasCondition(q)" class="text-xs text-amber-500 flex items-center"><svg class="w-3 h-3 mr-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg> Conditional</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-1 ml-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button @click="editQuestion(index)" type="button"
                                            class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button @click="removeQuestion(index)" type="button"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Question Preview -->
                                <div class="mt-3 ml-11">
                                    <div v-if="q.type === 'short_answer'" class="border-b-2 border-dashed border-gray-300 dark:border-gray-600 pb-1 w-full max-w-xs">
                                        <span class="text-sm text-gray-400">Short answer text</span>
                                    </div>
                                    <div v-else-if="q.type === 'paragraph'" class="border-b-2 border-dashed border-gray-300 dark:border-gray-600 pb-1">
                                        <span class="text-sm text-gray-400">Long answer text</span>
                                    </div>
                                    <div v-else-if="q.type === 'multiple_choice'" class="space-y-1.5">
                                        <div v-for="(opt, oi) in q.options" :key="oi" class="flex items-center space-x-2">
                                            <div class="w-4 h-4 rounded-full border-2 border-gray-400 dark:border-gray-500"></div>
                                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ opt || `Option ${oi + 1}` }}</span>
                                        </div>
                                    </div>
                                    <div v-else-if="q.type === 'checkboxes'" class="space-y-1.5">
                                        <div v-for="(opt, oi) in q.options" :key="oi" class="flex items-center space-x-2">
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
                                    <div v-else-if="q.type === 'rating'" class="flex space-x-1">
                                        <template v-for="n in 5" :key="n">
                                            <svg class="w-6 h-6 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </template>
                                    </div>
                                    <div v-else-if="q.type === 'yes_no'" class="flex space-x-4">
                                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">● Yes</span>
                                        <span class="text-sm text-gray-400">○ No</span>
                                    </div>
                                    <div v-if="hasCondition(q)" class="mt-2 flex items-center text-xs text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20 px-3 py-1.5 rounded-lg">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                        Show if "{{ getConditionPreview(q) }}"
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </draggable>

                <div v-if="questions.length === 0" class="text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400 mb-4">No questions yet.</p>
                    <button @click="openTypeSelector" type="button"
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                        Add First Question
                    </button>
                </div>

                <div v-if="questions.length > 0" class="flex justify-end mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button @click="saveQuestions" :disabled="savingQuestions"
                        class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 disabled:opacity-50 shadow-lg">
                        {{ savingQuestions ? 'Saving...' : 'Save All Questions' }}
                    </button>
                </div>
            </div>
        </template>

        <!-- Question Type Selector Modal (Google Forms style) -->
        <Teleport to="body">
            <transition name="modal">
                <div v-if="showTypeSelector" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showTypeSelector = false">
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
                    <div class="relative bg-white dark:bg-gray-800 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Choose Question Type</h3>
                                <button @click="showTypeSelector = false" type="button" class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Select a question type to add</p>
                        </div>

                        <div v-if="!modalSelectedType" class="p-6">
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <button v-for="qt in questionTypes" :key="qt.value" @click="modalSelectedType = qt.value"
                                    type="button"
                                    class="flex flex-col items-center p-5 rounded-2xl border-2 border-gray-200 dark:border-gray-600 hover:border-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-all group">
                                    <span class="text-3xl mb-2">{{ qt.icon }}</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">{{ qt.label }}</span>
                                    <span class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ qt.desc }}</span>
                                </button>
                            </div>
                        </div>

                        <div v-else class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-2">
                                    <button @click="modalSelectedType = null" type="button" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </button>
                                    <div>
                                        <span class="text-lg mr-2">{{ currentTypeDef?.icon }}</span>
                                        <span class="text-lg font-semibold text-gray-900 dark:text-white">{{ currentTypeDef?.label }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Question</label>
                                    <input v-model="modalQuestion.question_text" type="text" required
                                        class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition text-lg"
                                        placeholder="Enter your question...">
                                </div>

                                <div v-if="['multiple_choice', 'checkboxes', 'dropdown'].includes(modalSelectedType)">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Options</label>
                                    <div v-for="(opt, oi) in modalQuestion.options" :key="oi" class="flex items-center space-x-2 mb-2">
                                        <span v-if="modalSelectedType === 'multiple_choice'" class="w-4 h-4 rounded-full border-2 border-gray-400 flex-shrink-0"></span>
                                        <span v-else-if="modalSelectedType === 'checkboxes'" class="w-4 h-4 rounded border-2 border-gray-400 flex-shrink-0"></span>
                                        <span v-else class="text-sm text-gray-400">○</span>
                                        <input v-model="modalQuestion.options[oi]" type="text" required
                                            class="flex-1 px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                                            :placeholder="`Option ${oi + 1}`">
                                        <button @click="modalQuestion.options.splice(oi, 1)" type="button"
                                            class="text-red-400 hover:text-red-600 dark:hover:text-red-400 p-1 flex-shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                    <button @click="modalQuestion.options.push('')" type="button"
                                        class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 font-medium mt-1">
                                        + Add Option
                                    </button>
                                </div>

                                <!-- Conditions Builder -->
                                <div class="border border-gray-200 dark:border-gray-600 rounded-2xl p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center">
                                            <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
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
                                            <select v-model="modalCondition.question_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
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
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                                            <select v-else v-model="modalCondition.value"
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                                                <option value="">Select value</option>
                                                <option v-if="conditionRefQuestion?.type === 'yes_no'" value="Yes">Yes</option>
                                                <option v-if="conditionRefQuestion?.type === 'yes_no'" value="No">No</option>
                                                <option v-for="opt in conditionRefQuestion?.options || []" :key="opt" :value="opt">{{ opt }}</option>
                                            </select>
                                        </div>
                                        <p v-if="!modalCondition.question_id" class="text-xs text-gray-400">Choose which previous question controls visibility</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-gray-200 dark:border-gray-700">
                                    <label class="text-sm text-gray-700 dark:text-gray-300 font-medium">Required</label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" v-model="modalQuestion.is_required" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 dark:bg-gray-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                    </label>
                                </div>

                                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-5 border border-gray-200 dark:border-gray-600">
                                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Preview</p>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white mb-3">{{ modalQuestion.question_text || 'Your question will appear here' }}</p>
                                    <div v-if="modalSelectedType === 'short_answer'">
                                        <div class="border-b-2 border-gray-300 dark:border-gray-500 pb-1 max-w-xs"><span class="text-sm text-gray-400">Short answer text</span></div>
                                    </div>
                                    <div v-else-if="modalSelectedType === 'paragraph'">
                                        <div class="border-b-2 border-gray-300 dark:border-gray-500 pb-1"><span class="text-sm text-gray-400">Long answer text</span></div>
                                    </div>
                                    <div v-else-if="modalSelectedType === 'multiple_choice'" class="space-y-1.5">
                                        <div v-for="(opt, oi) in modalQuestion.options.filter(o => o)" :key="oi" class="flex items-center space-x-2">
                                            <div class="w-4 h-4 rounded-full border-2 border-gray-400"></div>
                                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ opt }}</span>
                                        </div>
                                    </div>
                                    <div v-else-if="modalSelectedType === 'checkboxes'" class="space-y-1.5">
                                        <div v-for="(opt, oi) in modalQuestion.options.filter(o => o)" :key="oi" class="flex items-center space-x-2">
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
                                    <div v-else-if="modalSelectedType === 'rating'" class="flex space-x-1">
                                        <template v-for="n in 5" :key="n">
                                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </template>
                                    </div>
                                    <div v-else-if="modalSelectedType === 'yes_no'" class="flex space-x-4">
                                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">● Yes</span>
                                        <span class="text-sm text-gray-400">○ No</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <button @click="modalSelectedType = null" type="button"
                                    class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                                    Back
                                </button>
                                <button @click="confirmAddQuestion" type="button"
                                    class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                                    {{ modalEditingIndex !== null ? 'Save Changes' : 'Add Question' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </transition>
        </Teleport>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, computed } from 'vue';
import { useRoute } from 'vue-router';
import { useSurveyStore } from '../../stores/survey';
import draggable from 'vuedraggable';

const route = useRoute();
const surveyStore = useSurveyStore();
const survey = ref(null);
const loading = ref(true);
const updating = ref(false);
const savingQuestions = ref(false);
const form = reactive({ title: '', description: '' });
const questions = ref([]);
let keyCounter = 1000;

// Modal state
const showTypeSelector = ref(false);
const modalSelectedType = ref(null);
const modalQuestion = reactive({ question_text: '', type: 'short_answer', is_required: false, options: [''] });
const modalCondition = reactive({ question_id: '', value: '' });
const modalEditingIndex = ref(null);
const hasConditionEnabled = ref(false);

const questionTypes = [
    { value: 'short_answer', label: 'Short Answer', icon: '📝', desc: 'Brief text response' },
    { value: 'paragraph', label: 'Paragraph', icon: '📄', desc: 'Long text response' },
    { value: 'multiple_choice', label: 'Multiple Choice', icon: '🔘', desc: 'Single selection' },
    { value: 'checkboxes', label: 'Checkboxes', icon: '✅', desc: 'Multiple selection' },
    { value: 'dropdown', label: 'Dropdown', icon: '📋', desc: 'Dropdown list' },
    { value: 'rating', label: 'Rating (1-5)', icon: '⭐', desc: 'Star rating' },
    { value: 'yes_no', label: 'Yes/No', icon: '👍', desc: 'Binary choice' },
];

const currentTypeDef = computed(() => questionTypes.find(t => t.value === modalSelectedType.value));

const availableConditionQuestions = computed(() =>
    questions.value.filter((_, i) => i < questions.value.indexOf(questions.value.find(q => q.key === modalQuestion.key)))
);

const conditionRefQuestion = computed(() =>
    questions.value.find(q => q.key.toString() === modalCondition.question_id)
);

function typeLabel(type) {
    return questionTypes.find(t => t.value === type)?.label || type.replace(/_/g, ' ');
}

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

function editQuestion(index) {
    const q = questions.value[index];
    modalEditingIndex.value = index;
    modalQuestion.key = q.key;
    modalQuestion.question_text = q.question_text;
    modalQuestion.type = q.type;
    modalQuestion.is_required = q.is_required;
    modalQuestion.options = [...(q.options || [])];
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

function removeQuestion(index) {
    questions.value.splice(index, 1);
}

function confirmAddQuestion() {
    const condition = hasConditionEnabled.value && modalCondition.question_id
        ? { question_id: parseInt(modalCondition.question_id), value: modalCondition.value }
        : null;

    const q = {
        key: ++keyCounter,
        id: questions.value[modalEditingIndex.value]?.id || null,
        question_text: modalQuestion.question_text,
        type: modalSelectedType.value,
        is_required: modalQuestion.is_required,
        options: ['multiple_choice', 'checkboxes', 'dropdown'].includes(modalSelectedType.value)
            ? modalQuestion.options.filter(o => o.trim())
            : [],
        conditions: condition,
    };

    if (modalEditingIndex.value !== null) {
        questions.value[modalEditingIndex.value] = q;
    } else {
        questions.value.push(q);
    }
    showTypeSelector.value = false;
}

async function handleUpdate() {
    updating.value = true;
    try {
        const data = await surveyStore.updateSurvey(route.params.id, form);
        window.__toast?.(data.message, 'success');
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Update failed.', 'error');
    } finally { updating.value = false; }
}

async function handlePublish() {
    try {
        const data = await surveyStore.publishSurvey(route.params.id);
        window.__toast?.(data.message, 'success');
        survey.value.status = 'published';
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Publish failed.', 'error');
    }
}

async function handleClose() {
    try {
        const data = await surveyStore.closeSurvey(route.params.id);
        window.__toast?.(data.message, 'success');
        survey.value.status = 'closed';
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to close survey.', 'error');
    }
}

async function handleReopen() {
    try {
        const data = await surveyStore.reopenSurvey(route.params.id);
        window.__toast?.(data.message, 'success');
        survey.value.status = 'published';
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to reopen survey.', 'error');
    }
}

async function handleDuplicate() {
    try {
        const data = await surveyStore.duplicateSurvey(route.params.id);
        window.__toast?.(data.message, 'success');
        survey.value = data.survey;
        form.title = data.survey.title;
        form.description = data.survey.description || '';
        questions.value = data.survey.questions.map((q, i) => ({
            key: ++keyCounter,
            id: q.id,
            question_text: q.question_text,
            type: q.type,
            is_required: q.is_required,
            options: q.options || [],
            conditions: q.conditions,
        }));
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to duplicate survey.', 'error');
    }
}

async function handleToggleAnonymous() {
    try {
        const data = await surveyStore.toggleAnonymous(route.params.id);
        window.__toast?.(data.message, 'success');
        survey.value.allow_anonymous = !survey.value.allow_anonymous;
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to toggle anonymous access.', 'error');
    }
}

function exportExcel() {
    window.open(`/api/surveyer/surveys/${survey.value.id}/export-excel`, '_blank');
}

function exportPdf() {
    window.open(`/api/surveyer/surveys/${survey.value.id}/export-pdf`, '_blank');
}

async function saveQuestions() {
    savingQuestions.value = true;
    try {
        const payload = questions.value.map((q, i) => ({
            id: q.id,
            question_text: q.question_text,
            type: q.type,
            is_required: q.is_required,
            options: ['multiple_choice', 'checkboxes', 'dropdown'].includes(q.type) ? q.options.filter(o => o.trim()) : null,
            conditions: q.conditions,
            order: i,
        }));
        const data = await surveyStore.updateQuestions(route.params.id, payload);
        window.__toast?.(data.message, 'success');
        questions.value = data.survey.questions.map((q, i) => ({
            key: ++keyCounter,
            id: q.id,
            question_text: q.question_text,
            type: q.type,
            is_required: q.is_required,
            options: q.options || [],
            conditions: q.conditions,
        }));
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to save questions.', 'error');
    } finally {
        savingQuestions.value = false;
    }
}

onMounted(async () => {
    const s = await surveyStore.fetchSurvey(route.params.id);
    survey.value = s;
    form.title = s.title;
    form.description = s.description || '';
    questions.value = (s.questions || []).map((q, i) => ({
        key: ++keyCounter,
        id: q.id,
        question_text: q.question_text,
        type: q.type,
        is_required: q.is_required,
        options: q.options || [],
        conditions: q.conditions,
    }));
    loading.value = false;
});
</script>

<style>
.modal-enter-active, .modal-leave-active { transition: all 0.3s ease; }
.modal-enter-from { opacity: 0; }
.modal-leave-to { opacity: 0; }
</style>
