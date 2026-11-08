// Расширенная функциональность поисковой строки
document.addEventListener('DOMContentLoaded', function() {
    const searchBox = document.getElementById('search-input');
    const searchForm = document.querySelector('.search-form');
    const autocomplete = document.querySelector('.search-autocomplete');
    const clearBtn = document.querySelector('.search-clear');
    const voiceBtn = document.querySelector('.voice-search');
    const loadingIndicator = document.querySelector('.search-loading');
    
    let isRecording = false;
    let searchTimeout;
    
    // Показать автодополнение при фокусе
    searchBox.addEventListener('focus', function() {
        showAutocomplete();
        this.classList.add('typing');
    });
    
    // Скрыть автодополнение при потере фокуса (с задержкой для кликов)
    searchBox.addEventListener('blur', function() {
        this.classList.remove('typing');
        setTimeout(() => {
            hideAutocomplete();
        }, 200);
    });
    
    // Обработка ввода текста
    searchBox.addEventListener('input', function() {
        const query = this.value.trim();
        
        // Показать/скрыть кнопку очистки
        if (query.length > 0) {
            clearBtn.style.opacity = '1';
        } else {
            clearBtn.style.opacity = '0';
        }
        
        // Добавить анимацию печати
        this.classList.add('typing');
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            this.classList.remove('typing');
        }, 600);
        
        // Показать индикатор загрузки при поиске
        if (query.length > 2) {
            showLoading();
            // Имитация поиска
            setTimeout(() => {
                hideLoading();
                updateAutocomplete(query);
            }, 800);
        } else {
            hideLoading();
            showDefaultAutocomplete();
        }
    });
    
    // Очистка поля поиска
    clearBtn.addEventListener('click', function() {
        searchBox.value = '';
        searchBox.focus();
        this.style.opacity = '0';
        hideLoading();
        showDefaultAutocomplete();
    });
    
    // Голосовой поиск
    voiceBtn.addEventListener('click', function() {
        if (!isRecording) {
            startVoiceRecording();
        } else {
            stopVoiceRecording();
        }
    });
    
    // Обработка клавиатуры
    searchBox.addEventListener('keydown', function(e) {
        const items = autocomplete.querySelectorAll('.autocomplete-item');
        let activeItem = autocomplete.querySelector('.autocomplete-item.active');
        
        switch(e.key) {
            case 'ArrowDown':
                e.preventDefault();
                if (!activeItem) {
                    items[0]?.classList.add('active');
                } else {
                    activeItem.classList.remove('active');
                    const nextItem = activeItem.nextElementSibling;
                    if (nextItem && nextItem.classList.contains('autocomplete-item')) {
                        nextItem.classList.add('active');
                    } else {
                        items[0]?.classList.add('active');
                    }
                }
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                if (!activeItem) {
                    items[items.length - 1]?.classList.add('active');
                } else {
                    activeItem.classList.remove('active');
                    const prevItem = activeItem.previousElementSibling;
                    if (prevItem && prevItem.classList.contains('autocomplete-item')) {
                        prevItem.classList.add('active');
                    } else {
                        items[items.length - 1]?.classList.add('active');
                    }
                }
                break;
                
            case 'Enter':
                if (activeItem) {
                    e.preventDefault();
                    const text = activeItem.querySelector('.autocomplete-main').textContent;
                    searchBox.value = text;
                    hideAutocomplete();
                    searchForm.submit();
                }
                break;
                
            case 'Escape':
                hideAutocomplete();
                searchBox.blur();
                break;
                
            case 'Tab':
                if (activeItem) {
                    e.preventDefault();
                    const text = activeItem.querySelector('.autocomplete-main').textContent;
                    searchBox.value = text;
                }
                break;
        }
    });
    
    // Клики по элементам автодополнения
    autocomplete.addEventListener('click', function(e) {
        const item = e.target.closest('.autocomplete-item');
        if (item) {
            const text = item.querySelector('.autocomplete-main').textContent;
            searchBox.value = text;
            hideAutocomplete();
            searchForm.submit();
        }
        
        const tag = e.target.closest('.popular-tag');
        if (tag) {
            e.preventDefault();
            const text = tag.textContent;
            searchBox.value = text;
            hideAutocomplete();
            searchForm.submit();
        }
    });
    
    // Функции управления автодополнением
    function showAutocomplete() {
        autocomplete.classList.add('show');
        searchForm.style.borderRadius = '36px 36px 0 0';
    }
    
    function hideAutocomplete() {
        autocomplete.classList.remove('show');
        searchForm.style.borderRadius = '36px';
        // Убрать активные элементы
        autocomplete.querySelectorAll('.autocomplete-item.active').forEach(item => {
            item.classList.remove('active');
        });
    }
    
    function showLoading() {
        loadingIndicator.classList.add('show');
    }
    
    function hideLoading() {
        loadingIndicator.classList.remove('show');
    }
    
    function showDefaultAutocomplete() {
        // Показать стандартные предложения
        const sections = autocomplete.querySelectorAll('.autocomplete-section');
        sections.forEach(section => section.style.display = 'block');
        
        const popularSearches = autocomplete.querySelector('.popular-searches');
        if (popularSearches) popularSearches.style.display = 'block';
    }
    
    function updateAutocomplete(query) {
        // Имитация обновления результатов поиска
        const items = autocomplete.querySelectorAll('.autocomplete-item');
        items.forEach(item => {
            const text = item.querySelector('.autocomplete-main').textContent.toLowerCase();
            if (text.includes(query.toLowerCase())) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    // Голосовой поиск
    function startVoiceRecording() {
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
            alert('Голосовой поиск не поддерживается в вашем браузере');
            return;
        }
        
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new SpeechRecognition();
        
        recognition.lang = 'ru-RU';
        recognition.continuous = false;
        recognition.interimResults = false;
        
        recognition.onstart = function() {
            isRecording = true;
            voiceBtn.classList.add('recording');
            searchBox.placeholder = 'Говорите...';
        };
        
        recognition.onresult = function(event) {
            const transcript = event.results[0][0].transcript;
            searchBox.value = transcript;
            searchBox.dispatchEvent(new Event('input'));
        };
        
        recognition.onerror = function(event) {
            console.error('Ошибка голосового поиска:', event.error);
            stopVoiceRecording();
        };
        
        recognition.onend = function() {
            stopVoiceRecording();
        };
        
        recognition.start();
    }
    
    function stopVoiceRecording() {
        isRecording = false;
        voiceBtn.classList.remove('recording');
        searchBox.placeholder = 'Куда хотите поехать? Город, регион или название отеля';
    }
    
    // Закрытие автодополнения при клике вне области
    document.addEventListener('click', function(e) {
        if (!searchForm.contains(e.target) && !autocomplete.contains(e.target)) {
            hideAutocomplete();
        }
    });
    
    // Анимация появления элементов автодополнения
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationDelay = `${Array.from(entry.target.parentNode.children).indexOf(entry.target) * 50}ms`;
                entry.target.classList.add('animate-in');
            }
        });
    });
    
    autocomplete.querySelectorAll('.autocomplete-item').forEach(item => {
        observer.observe(item);
    });
});

// CSS анимации для JavaScript
const style = document.createElement('style');
style.textContent = `
    .autocomplete-item {
        opacity: 0;
        transform: translateX(-20px);
        transition: all 0.3s ease;
    }
    
    .autocomplete-item.animate-in {
        opacity: 1;
        transform: translateX(0);
    }
    
    .search-box.typing {
        animation: typing-glow 0.6s ease-in-out;
    }
    
    @keyframes typing-glow {
        0%, 100% { box-shadow: none; }
        50% { box-shadow: inset 0 0 0 2px rgba(59, 130, 246, 0.1); }
    }
`;
document.head.appendChild(style);
