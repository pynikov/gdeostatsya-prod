// Валидация блока 9: Описание и медиа

class Block9Validator {
    constructor() {
        this.init();
    }
    
    init() {
        // Добавляем обработчики валидации при отправке формы
        const form = document.querySelector('#block-9 .block-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                const isValid = this.validateForm(e);
                if (!isValid) {
                    e.preventDefault();
                }
            });
        }
        
        // Валидация в реальном времени для rich text редакторов
        this.setupRealTimeValidation();
    }
    
    setupRealTimeValidation() {
        // Валидация для простого редактора
        setTimeout(() => {
            this.setupSimpleEditorValidation();
        }, 100);
    }
    
    setupSimpleEditorValidation() {
        // Валидация краткого описания
        const shortEditorContent = document.querySelector('#short_description').nextElementSibling?.querySelector('.simple-editor-content');
        if (shortEditorContent) {
            shortEditorContent.addEventListener('input', () => {
                this.validateShortDescription();
            });
        }
        
        // Валидация детального описания
        const fullEditorContent = document.querySelector('#full_description').nextElementSibling?.querySelector('.simple-editor-content');
        if (fullEditorContent) {
            fullEditorContent.addEventListener('input', () => {
                this.validateFullDescription();
            });
        }
    }
    
    validateForm(event) {
        const errors = [];
        
        // Валидация краткого описания
        const shortDescError = this.validateShortDescription();
        if (shortDescError) errors.push(shortDescError);
        
        // Валидация детального описания
        const fullDescError = this.validateFullDescription();
        if (fullDescError) errors.push(fullDescError);
        
        // Валидация галереи
        const galleryError = this.validateGallery();
        if (galleryError) errors.push(galleryError);
        
        if (errors.length > 0) {
            this.showErrors(errors);
            return false;
        }
        
        return true;
    }
    
    validateShortDescription() {
        const shortEditorContent = document.querySelector('#short_description').nextElementSibling?.querySelector('.simple-editor-content');
        if (!shortEditorContent) return 'Редактор краткого описания не найден';
        
        const content = shortEditorContent.textContent || '';
        const charCount = content.length;
        
        if (charCount === 0) {
            this.setFieldError('short_description', 'Краткое описание обязательно для заполнения');
            return 'Краткое описание обязательно для заполнения';
        }
        
        if (charCount < 100) {
            this.setFieldError('short_description', `Краткое описание слишком короткое (${charCount}/100 минимум)`);
            return `Краткое описание слишком короткое (${charCount}/100 минимум)`;
        }
        
        if (charCount > 1000) {
            this.setFieldError('short_description', `Краткое описание слишком длинное (${charCount}/1000 максимум)`);
            return `Краткое описание слишком длинное (${charCount}/1000 максимум)`;
        }
        
        // Рекомендация по длине
        if (charCount < 300) {
            this.setFieldWarning('short_description', `Рекомендуется увеличить до 300-600 символов (сейчас ${charCount})`);
        } else if (charCount > 600) {
            this.setFieldWarning('short_description', `Рекомендуется сократить до 300-600 символов (сейчас ${charCount})`);
        } else {
            this.clearFieldStatus('short_description');
        }
        
        return null;
    }
    
    validateFullDescription() {
        const fullEditorContent = document.querySelector('#full_description').nextElementSibling?.querySelector('.simple-editor-content');
        if (!fullEditorContent) return 'Редактор детального описания не найден';
        
        const content = fullEditorContent.textContent || '';
        const charCount = content.length;
        
        if (charCount === 0) {
            this.setFieldError('full_description', 'Детальное описание обязательно для заполнения');
            return 'Детальное описание обязательно для заполнения';
        }
        
        if (charCount < 200) {
            this.setFieldError('full_description', `Детальное описание слишком короткое (${charCount}/200 минимум)`);
            return `Детальное описание слишком короткое (${charCount}/200 минимум)`;
        }
        
        // Рекомендации
        if (charCount < 500) {
            this.setFieldWarning('full_description', `Рекомендуется добавить больше деталей (сейчас ${charCount} символов)`);
        } else if (charCount > 2000) {
            this.setFieldWarning('full_description', `Возможно, слишком длинное описание (сейчас ${charCount} символов)`);
        } else {
            this.clearFieldStatus('full_description');
        }
        
        return null;
    }
    
    validateGallery() {
        // Отключаем валидацию галереи - всегда проходит
        this.clearGalleryError();
        return null;
    }
    
    setFieldError(fieldId, message) {
        this.clearFieldStatus(fieldId);
        const wrapper = document.querySelector(`#${fieldId}`).closest('.rich-text-wrapper');
        if (wrapper) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'field-error';
            errorDiv.textContent = message;
            wrapper.appendChild(errorDiv);
            wrapper.classList.add('has-error');
        }
    }
    
    setFieldWarning(fieldId, message) {
        this.clearFieldStatus(fieldId);
        const wrapper = document.querySelector(`#${fieldId}`).closest('.rich-text-wrapper');
        if (wrapper) {
            const warningDiv = document.createElement('div');
            warningDiv.className = 'field-warning';
            warningDiv.textContent = message;
            wrapper.appendChild(warningDiv);
            wrapper.classList.add('has-warning');
        }
    }
    
    clearFieldStatus(fieldId) {
        const wrapper = document.querySelector(`#${fieldId}`).closest('.rich-text-wrapper');
        if (wrapper) {
            const existingError = wrapper.querySelector('.field-error');
            const existingWarning = wrapper.querySelector('.field-warning');
            
            if (existingError) existingError.remove();
            if (existingWarning) existingWarning.remove();
            
            wrapper.classList.remove('has-error', 'has-warning');
        }
    }
    
    setGalleryError(message) {
        this.clearGalleryStatus();
        const galleryContainer = document.getElementById('property-gallery');
        if (galleryContainer) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'gallery-error';
            errorDiv.textContent = message;
            galleryContainer.insertBefore(errorDiv, galleryContainer.firstChild);
        }
    }
    
    setGalleryWarning(message) {
        this.clearGalleryStatus();
        const galleryContainer = document.getElementById('property-gallery');
        if (galleryContainer) {
            const warningDiv = document.createElement('div');
            warningDiv.className = 'gallery-warning';
            warningDiv.textContent = message;
            galleryContainer.insertBefore(warningDiv, galleryContainer.firstChild);
        }
    }
    
    clearGalleryStatus() {
        const galleryContainer = document.getElementById('property-gallery');
        if (galleryContainer) {
            const existingError = galleryContainer.querySelector('.gallery-error');
            const existingWarning = galleryContainer.querySelector('.gallery-warning');
            
            if (existingError) existingError.remove();
            if (existingWarning) existingWarning.remove();
        }
    }
    
    showErrors(errors) {
        const errorMessage = 'Пожалуйста, исправьте следующие ошибки:\n\n' + errors.join('\n');
        alert(errorMessage);
        
        // Прокрутка к первому полю с ошибкой
        const firstErrorField = document.querySelector('.has-error, .gallery-error');
        if (firstErrorField) {
            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
}

// Инициализация валидатора
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('block-9')) {
        new Block9Validator();
    }
});
