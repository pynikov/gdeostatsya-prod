<?php
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/ui.php';
require_once __DIR__ . '/../../includes/property-progress.php';
require_once dirname(__DIR__, 2) . '/includes/config.php';

// Проверяем авторизацию владельца
$owner_logged_in = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];
if (!$owner_logged_in) {
    http_response_code(403);
    echo '<div class="error">Доступ запрещен</div>';
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

$propertyQuery=trim($_GET['property_q']??'');
$propertyPage=max(1,min(1000,(int)($_GET['property_page']??1)));
$propertyPerPage=12;
$propertyWhere='owner_id = ?';$propertyParams=[$owner_id];
if($propertyQuery!==''){$propertyWhere.=' AND (name LIKE ? OR city LIKE ? OR address LIKE ?)';for($n=0;$n<3;$n++)$propertyParams[]='%'.$propertyQuery.'%';}
$stmt=$pdo->prepare('SELECT COUNT(*) FROM properties WHERE '.$propertyWhere);$stmt->execute($propertyParams);$propertyTotal=(int)$stmt->fetchColumn();$propertyPages=max(1,(int)ceil($propertyTotal/$propertyPerPage));$propertyPage=min($propertyPage,$propertyPages);
$offset=($propertyPage-1)*$propertyPerPage;
$stmt=$pdo->prepare('SELECT * FROM properties WHERE '.$propertyWhere.' ORDER BY created_at DESC,id DESC LIMIT '.$propertyPerPage.' OFFSET '.$offset);$stmt->execute($propertyParams);$properties=$stmt->fetchAll();
if($properties){$ids=array_column($properties,'id');$stmt=$pdo->prepare('SELECT property_id,block_data FROM property_blocks WHERE block_number=10 AND property_id IN ('.implode(',',array_fill(0,count($ids),'?')).')');$stmt->execute($ids);$block10ByProperty=[];foreach($stmt as $blockRow)$block10ByProperty[$blockRow['property_id']]=$blockRow['block_data'];foreach($properties as &$row)if(isset($block10ByProperty[$row['id']]))$row['block_10_data']=$block10ByProperty[$row['id']];unset($row);}

$propertyUrl=fn($page)=>'/owners?'.http_build_query(['tab'=>'profile','property_q'=>$propertyQuery,'property_page'=>$page]);

// Обработка создания нового объекта
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_property') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    
    if ($name && $address) {
        $stmt = $pdo->prepare("INSERT INTO properties (owner_id, name, address, created_at) VALUES (?, ?, ?, NOW())");
        if ($stmt->execute([$owner_id, $name, $address])) {
            $new_property_id = $pdo->lastInsertId();
            header("Location: /property-edit.php?id=" . $new_property_id);
            exit;
        }
    }
}

// Функция для расчета заполненности блока (копия из property-edit.php)
function calculateBlockCompletion($property_data, $block_number) {
    return gde_property_block_completion($property_data, (int)$block_number);
}

// Получаем информацию о заполненных блоках для каждого объекта
$properties_progress = [];
foreach ($properties as $property) {
    $completed_blocks = 0;
    $total_progress = 0;
    
    for ($i = 1; $i <= 10; $i++) {
        $block_completion = calculateBlockCompletion($property, $i);
        if ($block_completion['is_complete']) {
            $completed_blocks++;
        }
        $total_progress += $block_completion['percentage'];
    }
    
    $properties_progress[$property['id']] = [
        'completed_blocks' => $completed_blocks,
        'total_blocks' => 10,
        'overall_percentage' => round($total_progress / 10)
    ];
}

$create_mode = isset($_GET['create']);
?>

<div class="profile-module">
    <div class="module-header">
        <h2>🏨 Профиль объекта</h2>
        <p>Управление объектами размещения</p>
    </div>
    
    <?php if ($create_mode): ?>
        <!-- Форма создания нового объекта -->
        <div class="create-property-form">
            <h3>Добавить новый объект</h3>
            <form method="POST">
                <input type="hidden" name="action" value="create_property">
                
                <div class="form-group">
                    <label for="name">Название объекта *</label>
                    <input type="text" id="name" name="name" required placeholder="Например: Отель Московский">
                </div>
                
                <div class="form-group">
                    <label for="address">Адрес *</label>
                    <input type="text" id="address" name="address" required placeholder="Например: ул. Тверская, д. 15">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Создать объект</button>
                    <a href="<?php echo BASE_URL; ?>/owners.php" class="btn btn-secondary">Отмена</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <form class="property-list-tools" method="get" action="/owners"><input type="hidden" name="tab" value="profile"><label for="owner-property-query">Поиск по объектам<input id="owner-property-query" type="search" name="property_q" value="<?=gde_e($propertyQuery)?>" placeholder="Название, город или адрес"></label><button type="submit" class="btn btn-primary">Найти</button><a class="btn btn-secondary" href="/owners?tab=profile">Сбросить</a></form>
        <p class="ui-result-count">Найдено объектов: <?=$propertyTotal?></p>
        <?php if(!$properties): ?><div class="ui-card"><h3>Объекты не найдены</h3><p>Измените поисковую фразу или сбросьте фильтр.</p></div><?php endif; ?>
        <!-- Список объектов -->
        <div class="properties-grid">
            <?php foreach ($properties as $property): ?>
                <div class="property-card">
                    <div class="property-info">
                        <h4><?php echo htmlspecialchars($property['name']); ?></h4>
                        <p class="property-address"><?php echo htmlspecialchars($property['address']); ?></p>
                        <div class="property-meta">
                            <span class="property-type"><?php echo gde_property_type_label($property['type']??''); ?></span>
                            <?php if ($property['official_stars']): ?>
                                <span class="property-stars">
                                    <?php echo str_repeat('⭐', $property['official_stars']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="property-progress">
                        <div class="progress-info">
                            <span class="progress-text">Заполненность карточки: <?php echo $properties_progress[$property['id']]['overall_percentage']; ?>%</span>
                            <div class="progress-bar-small">
                                <div class="progress-fill-small" style="width: <?php echo $properties_progress[$property['id']]['overall_percentage']; ?>%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="property-actions">
                        <a href="<?php echo BASE_URL; ?>/property-edit.php?id=<?php echo $property['id']; ?>" class="btn btn-primary btn-sm">
                            <?php echo $properties_progress[$property['id']]['completed_blocks'] > 0 ? 'Редактировать' : 'Настроить'; ?>
                        </a>
                        <button class="btn btn-danger btn-sm" data-gde-onclick="deleteProperty(<?php echo $property['id']; ?>, '<?php echo htmlspecialchars($property['name'], ENT_QUOTES); ?>')">Удалить</button>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Карточка добавления нового объекта -->
            <div class="property-card add-property-card">
                <div class="add-property-content">
                    <div class="add-icon">+</div>
                    <h4>Добавить объект</h4>
                    <p>Создайте новый объект размещения</p>
                    <a href="<?php echo BASE_URL; ?>/property-create.php" class="btn btn-primary">Создать</a>
                </div>
            </div>
        </div>
        <?php if($propertyPages>1): ?><nav class="ui-pagination" aria-label="Страницы объектов">
          <?php if($propertyPage>1): ?><a href="<?=gde_e($propertyUrl($propertyPage-1))?>">← Назад</a><?php endif; ?>
          <?php for($page=max(1,$propertyPage-2);$page<=min($propertyPages,$propertyPage+2);$page++): ?>
          <?php if($page===$propertyPage): ?><span aria-current="page"><?=$page?></span><?php else: ?><a href="<?=gde_e($propertyUrl($page))?>"><?=$page?></a><?php endif; ?>
          <?php endfor; ?>
          <?php if($propertyPage<$propertyPages): ?><a href="<?=gde_e($propertyUrl($propertyPage+1))?>">Далее →</a><?php endif; ?>
        </nav><?php endif; ?>
    <?php endif; ?>
</div>

<style>
/* Красивые стили для модуля профиля объекта в стиле my-profile.php */
.profile-module {
    padding: 20px;
    margin: 0;
    background: #f8f9fa;
    min-height: 100vh;
    box-sizing: border-box;
}

.module-header {
    background: white;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.module-header h2 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 28px;
    font-weight: 700;
}

.module-header p {
    margin: 0;
    color: #6c757d;
    font-size: 16px;
}

.properties-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.property-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
}

.property-card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.property-info {
    padding: 20px 20px 15px 20px;
}

.property-info h4 {
    margin: 0 0 8px 0;
    color: #333;
    font-size: 18px;
    font-weight: 600;
    line-height: 1.3;
}

.property-address {
    margin: 0 0 12px 0;
    color: #6c757d;
    font-size: 14px;
}

.property-meta {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.property-type {
    background: #f8f9fa;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    color: #495057;
    border: 1px solid #e9ecef;
}

.property-stars {
    font-size: 14px;
}

.property-progress {
    padding: 0 20px 15px 20px;
}

.progress-info {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.progress-text {
    font-size: 13px;
    color: #6c757d;
    font-weight: 500;
}

.progress-bar-small {
    width: 100%;
    height: 6px;
    background: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill-small {
    height: 100%;
    background: linear-gradient(90deg, #28a745, #20c997);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.property-actions {
    padding: 15px 20px 20px 20px;
    display: flex;
    gap: 10px;
    border-top: 1px solid #f8f9fa;
    background: #fafbfc;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-align: center;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border: 1px solid transparent;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
    border: 1px solid transparent;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #a71e2a);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(220,53,69,0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: 1px solid transparent;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

/* Карточка добавления объекта */
.add-property-card {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 200px;
    border: 2px dashed #dee2e6;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.add-property-card:hover {
    border-color: #007bff;
    background: #f0f8ff;
    transform: translateY(-2px);
}

.add-property-content {
    text-align: center;
    padding: 20px;
}

.add-icon {
    font-size: 48px;
    color: #007bff;
    margin-bottom: 15px;
    font-weight: 300;
}

.add-property-content h4 {
    margin: 0 0 8px 0;
    color: #333;
    font-size: 18px;
    font-weight: 600;
}

.add-property-content p {
    margin: 0 0 15px 0;
    color: #6c757d;
    font-size: 14px;
}

/* Форма создания объекта */
.create-property-form {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.create-property-form h3 {
    margin: 0 0 20px 0;
    color: #333;
    font-size: 20px;
    font-weight: 600;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
    background: white;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
    background: #f8f9ff;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

/* Адаптивность */
@media (max-width: 768px) {
    .profile-module {
        padding: 15px;
    }
    
    .properties-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .property-actions {
        flex-direction: column;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .module-header {
        padding: 20px;
    }
    
    .module-header h2 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .property-info {
        padding: 15px;
    }
    
    .property-actions {
        padding: 15px;
    }
    
    .create-property-form {
        padding: 20px;
    }
}
</style>
