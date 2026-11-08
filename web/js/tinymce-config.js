// Конфигурация TinyMCE для rich text редакторов

// Базовая конфигурация для коротких описаний
const shortDescriptionConfig = {
    selector: '.short-description-editor',
    height: 200,
    menubar: false,
    plugins: [
        'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
        'insertdatetime', 'media', 'table', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | bold italic underline strikethrough | ' +
             'alignleft aligncenter alignright alignjustify | ' +
             'bullist numlist outdent indent | removeformat | help',
    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px }',
    branding: false,
    elementpath: false,
    statusbar: true,
    resize: false,
    max_chars: 600, // Ограничение для USP
    setup: function (editor) {
        editor.on('keyup', function () {
            const content = editor.getContent({format: 'text'});
            const charCount = content.length;
            const statusbar = editor.getContainer().querySelector('.tox-statusbar__text-container');
            
            if (statusbar) {
                let color = '#666';
                if (charCount < 300) color = '#d63384'; // Мало символов
                else if (charCount > 600) color = '#dc3545'; // Много символов
                else color = '#198754'; // Норма
                
                statusbar.innerHTML = `<span style="color: ${color}">Символов: ${charCount}/600 (рекомендуется 300-600)</span>`;
            }
        });
    }
};

// Расширенная конфигурация для детальных описаний
const fullDescriptionConfig = {
    selector: '.full-description-editor',
    height: 400,
    menubar: false,
    plugins: [
        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
        'insertdatetime', 'media', 'table', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | bold italic underline strikethrough | ' +
             'alignleft aligncenter alignright alignjustify | ' +
             'bullist numlist outdent indent | ' +
             'forecolor backcolor removeformat | ' +
             'link unlink | table | code fullscreen | help',
    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; line-height: 1.6 }',
    branding: false,
    elementpath: false,
    statusbar: true,
    resize: true,
    block_formats: 'Paragraph=p; Header 3=h3; Header 4=h4; Header 5=h5; Header 6=h6',
    setup: function (editor) {
        editor.on('keyup', function () {
            const content = editor.getContent({format: 'text'});
            const charCount = content.length;
            const statusbar = editor.getContainer().querySelector('.tox-statusbar__text-container');
            
            if (statusbar) {
                let recommendation = '';
                if (charCount < 500) recommendation = ' (рекомендуется больше деталей)';
                else if (charCount > 2000) recommendation = ' (возможно, слишком длинно)';
                else recommendation = ' (хорошая длина)';
                
                statusbar.innerHTML = `<span>Символов: ${charCount}${recommendation}</span>`;
            }
        });
    }
};

// Инициализация редакторов
function initRichTextEditors() {
    // Инициализация TinyMCE для коротких описаний
    if (document.querySelector('.short-description-editor')) {
        tinymce.init(shortDescriptionConfig);
    }
    
    // Инициализация TinyMCE для детальных описаний
    if (document.querySelector('.full-description-editor')) {
        tinymce.init(fullDescriptionConfig);
    }
}

// Функция для получения содержимого редакторов
function getRichTextContent(selector) {
    const editor = tinymce.get(selector);
    return editor ? editor.getContent() : '';
}

// Функция для установки содержимого редакторов
function setRichTextContent(selector, content) {
    const editor = tinymce.get(selector);
    if (editor) {
        editor.setContent(content || '');
    }
}

// Автоинициализация при загрузке DOM
document.addEventListener('DOMContentLoaded', function() {
    // Загружаем TinyMCE если его еще нет
    if (typeof tinymce === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js';
        script.onload = initRichTextEditors;
        document.head.appendChild(script);
    } else {
        initRichTextEditors();
    }
});
