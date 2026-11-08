/**
 * Система отображения информации о заполненности блоков
 */

// Переводы названий полей на русский
const fieldTranslations = {
    "phones": "Телефоны",
    "emails": "Электронная почта",
    "address_region": "Регион",
    "address_city": "Город",
    "address_street": "Улица",
    "address_house": "Дом",
    "address_postal_code": "Индекс",
    "distance_to_center": "Расстояние до центра",
    "poi_list": "Ключевые объекты",
    "nearby_list": "Объекты поблизости",
    "parking_data": "Парковка",
    "price_from_rub": "Стоимость проживания",
    "payment_methods": "Способы оплаты",
    "payment_conditions": "Условия оплаты",
    "room_categories": "Категории номеров",
    "outlets": "Рестораны и кафе",
    "breakfast": "Завтрак",
    "room_service": "Обслуживание в номере",
    "services_infrastructure": "Услуги и инфраструктура",
    "checkin_checkout": "Время заезда и выезда",
    "early_late_policy": "Ранний заезд и поздний выезд",
    "children_extra_beds": "Дети и дополнительные места",
    "guest_documents": "Документы гостей",
    "cancellation_prepayment": "Отмена и предоплата",
    "deposits_fees": "Депозиты и сборы",

    // Блок 1
    'name': 'Название объекта',
    'name_en': 'Название на английском',
    'type': 'Тип объекта',
    'official_stars': 'Официальная звёздность',
    'registry_number': 'Реестровый номер',
    'opening_year': 'Год открытия',
    'floors_count': 'Количество этажей',
    'rooms_total': 'Количество номеров',
    'staff_languages': 'Языки персонала',
    'has_reception': 'Наличие ресепшен',
    'reception_hours': 'Часы работы ресепшен',
    'self_checkin_enabled': 'Самостоятельный заезд',
    'self_checkin_instructions': 'Инструкции для самостоятельного заезда',
    
    // Блок 2
    'address': 'Адрес',
    'address_en': 'Адрес на английском',
    'city': 'Город',
    'country': 'Страна',
    'postal_code': 'Почтовый индекс',
    'region': 'Регион',
    'latitude': 'Широта',
    'longitude': 'Долгота',
    'nearest_airport': 'Ближайший аэропорт',
    'airport_distance': 'Расстояние до аэропорта',
    
    // Блок 3
    'phone': 'Телефон',
    'email': 'Электронная почта',
    'website': 'Веб-сайт',
    'booking_phone': 'Телефон для бронирования',
    'booking_email': 'Почта для бронирования',
    'fax': 'Факс',
    'social_media': 'Социальные сети',
    
    // Блок 4-8
    'amenities': 'Удобства',
    'services': 'Услуги',
    'accessibility': 'Доступность',
    'business_services': 'Бизнес-услуги',
    'infrastructure': 'Инфраструктура',
    
    // Блок 9
    'short_description': 'Краткое описание',
    'full_description': 'Полное описание',
    'gallery': 'Фотогалерея',
    
    // Блок 10
    'checkin_time': 'Время заезда',
    'checkout_time': 'Время выезда',
    'early_checkin_policy': 'Политика раннего заезда',
    'late_checkout_policy': 'Политика позднего выезда',
    'children_policy': 'Политика размещения детей',
    'pets_policy': 'Политика размещения животных',
    'guest_documents_policy': 'Документы гостей',
    'cancellation_policy': 'Политика отмены',
    'prepayment_policy': 'Политика предоплаты',
    'deposits_policy': 'Политика депозитов'
};

// Функция для показа подробной информации о блоке
function showBlockDetails(blockNumber, completion) {
    const modal = document.createElement('div');
    modal.className = 'block-details-modal';
    modal.innerHTML = `
        <div class="modal-overlay" data-gde-onclick="closeBlockDetails()"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>Блок ${blockNumber} - Детали заполнения</h3>
                <button data-gde-onclick="closeBlockDetails()" class="modal-close">×</button>
            </div>
            <div class="modal-body">
                <div class="completion-summary">
                    <div class="completion-circle ${getCompletionClass(completion.percentage)}">
                        ${completion.percentage}%
                    </div>
                    <div class="completion-info">
                        <p><strong>Общий прогресс:</strong> ${completion.percentage}%</p>
                        <p><strong>Заполнено необязательных полей:</strong> ${completion.filled_optional} из ${completion.total_optional}</p>
                    </div>
                </div>
                
                ${completion.missing_required.length > 0 ? `
                    <div class="missing-required">
                        <h4>⚠️ Незаполненные обязательные поля:</h4>
                        <ul>
                            ${completion.missing_required.map(field => 
                                `<li>${fieldTranslations[field] || field}</li>`
                            ).join('')}
                        </ul>
                    </div>
                ` : ''}
                
                <div class="completion-tips">
                    <h4>💡 Рекомендации:</h4>
                    <ul>
                        ${getCompletionTips(blockNumber, completion)}
                    </ul>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
}

// Функция для закрытия модального окна
function closeBlockDetails() {
    const modal = document.querySelector('.block-details-modal');
    if (modal) {
        modal.remove();
        document.body.style.overflow = '';
    }
}

// Функция для получения CSS класса по проценту
function getCompletionClass(percentage) {
    if (percentage === 100) return 'completed';
    if (percentage >= 75) return 'mostly-completed';
    if (percentage >= 50) return 'half-completed';
    if (percentage > 0) return 'started';
    return 'empty';
}

// Функция для получения рекомендаций по блоку
function getCompletionTips(blockNumber, completion) {
    const tips = [];
    
    if (completion.missing_required.length > 0) {
        tips.push('Заполните все обязательные поля для завершения блока');
    }
    
    if (completion.percentage < 50) {
        tips.push('Заполните больше полей для улучшения профиля объекта');
    }
    
    switch (blockNumber) {
        case 1:
            if (!completion.missing_required.includes('name')) {
                tips.push('Добавьте название на английском для международных гостей');
            }
            break;
        case 2:
            tips.push('Укажите координаты для точного отображения на карте');
            break;
        case 3:
            tips.push('Добавьте веб-сайт и социальные сети для лучшей видимости');
            break;
        case 9:
            if (completion.percentage < 100) {
                tips.push('Добавьте качественные фотографии - они значительно влияют на бронирования');
            }
            break;
    }
    
    if (tips.length === 0) {
        tips.push('Блок заполнен хорошо! Продолжайте в том же духе.');
    }
    
    return tips.map(tip => `<li>${tip}</li>`).join('');
}

// Добавляем обработчики событий при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Добавляем клики на проценты заполненности
    document.querySelectorAll('.completion-percentage').forEach((element) => {
        element.style.cursor = 'pointer';
        
        element.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Получаем данные из data-атрибутов
            const blockNumber = parseInt(this.dataset.block);
            const percentage = parseInt(this.dataset.percentage);
            const missingRequired = JSON.parse(this.dataset.missingRequired || '[]');
            const filledOptional = parseInt(this.dataset.filledOptional || '0');
            const totalOptional = parseInt(this.dataset.totalOptional || '0');
            
            showBlockDetails(blockNumber, {
                percentage: percentage,
                missing_required: missingRequired,
                filled_optional: filledOptional,
                total_optional: totalOptional
            });
        });
    });
});
