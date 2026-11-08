// Простой локальный rich text редактор без внешних зависимостей

class SimpleEditor {
    constructor(textarea) {
        this.textarea = textarea;
        this.editor = null;
        this.toolbar = null;
        this.init();
    }
    
    init() {
        this.createEditor();
        this.setupToolbar();
        this.setupEventListeners();
        this.loadContent();
    }
    
    createEditor() {
        // Создаем контейнер редактора
        const wrapper = document.createElement('div');
        wrapper.className = 'simple-editor-wrapper';
        
        // Создаем тулбар
        this.toolbar = document.createElement('div');
        this.toolbar.className = 'simple-editor-toolbar';
        
        // Создаем редактируемую область
        this.editor = document.createElement('div');
        this.editor.className = 'simple-editor-content';
        this.editor.contentEditable = false;
        this.editor.setAttribute('data-placeholder', this.textarea.placeholder || 'Введите текст...');
        
        // Создаем счетчик символов
        const counter = document.createElement('div');
        counter.className = 'simple-editor-counter';
        counter.textContent = '0 символов';
        
        // Собираем редактор
        wrapper.appendChild(this.toolbar);
        wrapper.appendChild(this.editor);
        wrapper.appendChild(counter);
        
        // Заменяем textarea на редактор
        this.textarea.style.display = 'none';
        this.textarea.parentNode.insertBefore(wrapper, this.textarea.nextSibling);
        
        this.counter = counter;
        this.wrapper = wrapper;
    }
    
    setupToolbar() {
        const buttons = [
            { command: 'bold', icon: 'B', title: 'Жирный' },
            { command: 'italic', icon: 'I', title: 'Курсив' },
            { command: 'underline', icon: 'U', title: 'Подчеркнутый' },
            { command: 'separator' },
            { command: 'insertUnorderedList', icon: '•', title: 'Маркированный список' },
            { command: 'insertOrderedList', icon: '1.', title: 'Нумерованный список' },
            { command: 'separator' },
            { command: 'justifyLeft', icon: '⬅', title: 'По левому краю' },
            { command: 'justifyCenter', icon: '⬌', title: 'По центру' },
            { command: 'justifyRight', icon: '➡', title: 'По правому краю' },
            { command: 'separator' },
            { command: 'removeFormat', icon: '✗', title: 'Очистить форматирование' }
        ];
        
        buttons.forEach(btn => {
            if (btn.command === 'separator') {
                const separator = document.createElement('div');
                separator.className = 'toolbar-separator';
                this.toolbar.appendChild(separator);
            } else {
                const button = document.createElement('button');
                button.type = 'button';
                button.disabled = true;
                button.className = 'toolbar-btn';
                button.innerHTML = btn.icon;
                button.title = btn.title;
                button.setAttribute('data-command', btn.command);
                
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.execCommand(btn.command);
                });
                
                this.toolbar.appendChild(button);
            }
        });
    }
    
    setupEventListeners() {
        // Обновление счетчика символов
        this.editor.addEventListener('input', () => {
            this.updateCounter();
            this.syncToTextarea();
        });
        
        // Обновление состояния кнопок
        this.editor.addEventListener('keyup', () => this.updateToolbarState());
        this.editor.addEventListener('mouseup', () => this.updateToolbarState());
        
        // Предотвращение потери фокуса при клике на тулбар
        this.toolbar.addEventListener('mousedown', (e) => {
            e.preventDefault();
        });
        
        // Обработка Enter для создания параграфов
        this.editor.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.execCommand('insertHTML', false, '<br><br>');
            }
        });
    }
    
    execCommand(command) {
        this.editor.focus();
        document.execCommand(command, false, null);
        this.updateToolbarState();
        this.syncToTextarea();
    }
    
    updateToolbarState() {
        const buttons = this.toolbar.querySelectorAll('.toolbar-btn');
        buttons.forEach(btn => {
            const command = btn.getAttribute('data-command');
            if (document.queryCommandState(command)) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }
    
    updateCounter() {
        const text = this.editor.textContent || '';
        const count = text.length;
        this.counter.textContent = `${count} символов`;
        
        // Цветовая индикация для разных типов редакторов
        if (this.textarea.classList.contains('short-description-editor')) {
            if (count < 100) {
                this.counter.className = 'simple-editor-counter error';
                this.counter.textContent += ' (минимум 100)';
            } else if (count > 1000) {
                this.counter.className = 'simple-editor-counter error';
                this.counter.textContent += ' (максимум 1000)';
            } else if (count < 300 || count > 600) {
                this.counter.className = 'simple-editor-counter warning';
                this.counter.textContent += ' (рекомендуется 300-600)';
            } else {
                this.counter.className = 'simple-editor-counter success';
            }
        } else {
            if (count < 200) {
                this.counter.className = 'simple-editor-counter error';
                this.counter.textContent += ' (минимум 200)';
            } else if (count > 2000) {
                this.counter.className = 'simple-editor-counter warning';
                this.counter.textContent += ' (возможно, слишком длинно)';
            } else {
                this.counter.className = 'simple-editor-counter success';
            }
        }
    }
    
    syncToTextarea() {
        this.textarea.value = this.editor.innerHTML;
    }
    
    loadContent() {
        if (this.textarea.value) {
            this.editor.textContent = this.textarea.value;
        }
        this.updateCounter();
    }
    
    getContent() {
        return this.editor.innerHTML;
    }
    
    setContent(content) {
        this.editor.textContent = content;
        this.syncToTextarea();
        this.updateCounter();
    }
}

// Инициализация редакторов
function initSimpleEditors() {
    // Инициализация для коротких описаний
    document.querySelectorAll('.short-description-editor').forEach(textarea => {
        new SimpleEditor(textarea);
    });
    
    // Инициализация для детальных описаний
    document.querySelectorAll('.full-description-editor').forEach(textarea => {
        new SimpleEditor(textarea);
    });
}

// Автоинициализация
document.addEventListener('DOMContentLoaded', initSimpleEditors);
