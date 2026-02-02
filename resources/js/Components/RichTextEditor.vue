<script setup>
import { ref, watch, onMounted } from 'vue';

const props = defineProps({
    modelValue: String,
});

const emit = defineEmits(['update:modelValue']);

const editor = ref(null);
const activeStates = ref({
    bold: false,
    italic: false,
    underline: false,
    insertOrderedList: false,
    insertUnorderedList: false,
    justifyLeft: false,
    justifyCenter: false,
    justifyRight: false,
    formatBlock: 'p' // For tracking current block type if needed, though simpler specifically for buttons
});

onMounted(() => {
    if (editor.value) {
        editor.value.innerHTML = props.modelValue || '<p><br></p>';
        document.execCommand('defaultParagraphSeparator', false, 'p');
        checkStates();
    }
});

watch(() => props.modelValue, (newVal) => {
    if (editor.value && newVal !== editor.value.innerHTML) {
        editor.value.innerHTML = newVal || '';
    }
});

const updateContent = () => {
    emit('update:modelValue', editor.value.innerHTML);
    checkStates();
};

const execCmd = (command, value = null) => {
    document.execCommand(command, false, value);
    editor.value.focus();
    checkStates();
};

const checkStates = () => {
    const commands = ['bold', 'italic', 'underline', 'insertOrderedList', 'insertUnorderedList', 'justifyLeft', 'justifyCenter', 'justifyRight'];
    
    commands.forEach(cmd => {
        activeStates.value[cmd] = document.queryCommandState(cmd);
    });
    
    // Check for block formatting (H1, H2, etc.) if we wanted to sync the dropdown
    // This is a bit trickier with queryCommandValue but basic buttons are easy
};
</script>

<template>
    <div class="border border-gray-300 rounded-md overflow-hidden bg-white shadow-sm focus-within:ring-1 focus-within:ring-primary focus-within:border-primary">
        <!-- Toolbar -->
        <div class="flex flex-wrap items-center gap-1 p-2 bg-gray-50 border-b border-gray-200">
            <!-- Headers -->
            <select @change="execCmd('formatBlock', $event.target.value)" class="p-1 h-8 text-sm border-gray-300 rounded focus:border-primary focus:ring-primary">
                <option value="p">Paragraphe</option>
                <option value="h1">Titre 1</option>
                <option value="h2">Titre 2</option>
                <option value="h3">Titre 3</option>
            </select>
            
            <div class="h-6 w-px bg-gray-300 mx-1"></div>

            <!-- Basics -->
            <button type="button" @click="execCmd('bold')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.bold, 'hover:bg-gray-200 text-gray-700': !activeStates.bold }" class="p-1 px-2 h-8 rounded font-bold transition-colors" title="Gras">B</button>
            <button type="button" @click="execCmd('italic')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.italic, 'hover:bg-gray-200 text-gray-700': !activeStates.italic }" class="p-1 px-2 h-8 rounded italic transition-colors" title="Italique">I</button>
            <button type="button" @click="execCmd('underline')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.underline, 'hover:bg-gray-200 text-gray-700': !activeStates.underline }" class="p-1 px-2 h-8 rounded underline transition-colors" title="Souligné">U</button>
            
            <div class="h-6 w-px bg-gray-300 mx-1"></div>
            
            <!-- Lists -->
            <button type="button" @click="execCmd('insertOrderedList')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.insertOrderedList, 'hover:bg-gray-200 text-gray-700': !activeStates.insertOrderedList }" class="p-1 px-2 h-8 rounded transition-colors" title="Liste Numérotée">1.</button>
            <button type="button" @click="execCmd('insertUnorderedList')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.insertUnorderedList, 'hover:bg-gray-200 text-gray-700': !activeStates.insertUnorderedList }" class="p-1 px-2 h-8 rounded transition-colors" title="Liste à Puces">•</button>

            <div class="h-6 w-px bg-gray-300 mx-1"></div>

            <!-- Alignment -->
            <button type="button" @click="execCmd('justifyLeft')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.justifyLeft, 'hover:bg-gray-200 text-gray-700': !activeStates.justifyLeft }" class="p-1 px-2 h-8 rounded transition-colors" title="Aligner à gauche">
                <span class="block w-4 h-[2px] bg-current mb-[2px]"></span>
                <span class="block w-3 h-[2px] bg-current mb-[2px]"></span>
                <span class="block w-4 h-[2px] bg-current"></span>
            </button>
            <button type="button" @click="execCmd('justifyCenter')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.justifyCenter, 'hover:bg-gray-200 text-gray-700': !activeStates.justifyCenter }" class="p-1 px-2 h-8 rounded transition-colors" title="Centrer">
                 <span class="block w-3 h-[2px] bg-current mb-[2px] mx-auto"></span>
                <span class="block w-4 h-[2px] bg-current mb-[2px] mx-auto"></span>
                <span class="block w-3 h-[2px] bg-current mx-auto"></span>
            </button>
            <button type="button" @click="execCmd('justifyRight')" :class="{ 'bg-gray-300 text-black shadow-inner': activeStates.justifyRight, 'hover:bg-gray-200 text-gray-700': !activeStates.justifyRight }" class="p-1 px-2 h-8 rounded transition-colors" title="Aligner à droite">
                <span class="block w-4 h-[2px] bg-current mb-[2px] ml-auto"></span>
                <span class="block w-3 h-[2px] bg-current mb-[2px] ml-auto"></span>
                <span class="block w-4 h-[2px] bg-current ml-auto"></span>
            </button>

             <div class="h-6 w-px bg-gray-300 mx-1"></div>

             <!-- Extras -->
             <button type="button" @click="execCmd('formatBlock', 'blockquote')" class="p-1 px-2 h-8 hover:bg-gray-200 rounded text-gray-700 font-serif font-bold text-lg" title="Citation">"</button>
             <button type="button" @click="execCmd('removeFormat')" class="p-1 px-2 h-8 hover:bg-gray-200 rounded text-red-600 font-bold text-xs" title="Effacer le formatage">TX</button>
        </div>

        <!-- Editor Area -->
        <div 
            ref="editor"
            contenteditable="true"
            @input="updateContent"
            @mouseup="checkStates"
            @keyup="checkStates"
            @click="checkStates"
            class="p-4 min-h-[300px] outline-none prose max-w-none text-sm rich-editor-content"
        ></div>
    </div>
</template>

<style>
/* Specific Editor Styles to ensure WYSIWYG */
.rich-editor-content h1 {
    font-size: 2em;
    font-weight: bold;
    margin-bottom: 0.5em;
    line-height: 1.2;
}
.rich-editor-content h2 {
    font-size: 1.5em;
    font-weight: bold;
    margin-bottom: 0.5em;
    line-height: 1.3;
}
.rich-editor-content h3 {
    font-size: 1.17em;
    font-weight: bold;
    margin-bottom: 0.5em;
}
.rich-editor-content ul {
    list-style-type: disc;
    padding-left: 1.5em;
    margin-bottom: 1em;
}
.rich-editor-content ol {
    list-style-type: decimal;
    padding-left: 1.5em;
    margin-bottom: 1em;
}
.rich-editor-content blockquote {
    border-left: 4px solid #e5e7eb;
    padding-left: 1em;
    margin-left: 0;
    margin-right: 0;
    font-style: italic;
    color: #4b5563;
}
.rich-editor-content p {
    margin-bottom: 1em;
}
</style>
