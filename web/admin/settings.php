<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
checkAdminAuth();
$pdo = getDBConnection();

// Обработка сохранения настроек
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    try {
        $pdo->beginTransaction();
        
        $settings = [
            'booking_expiration_hours' => intval($_POST['booking_expiration_hours']),
            'payment_timeout_hours' => intval($_POST['payment_timeout_hours']),
            'default_pagination_limit' => intval($_POST['default_pagination_limit']),
            'max_pagination_limit' => intval($_POST['max_pagination_limit'])
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $pdo->prepare("
                UPDATE system_settings 
                SET setting_value = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE setting_key = ?
            ");
            $stmt->execute([$value, $key]);
        }
        
        $pdo->commit();
        $success_message = "Настройки успешно сохранены!";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = "Ошибка при сохранении настроек: " . 'Ошибка обработки данных';
    }
}

// Получаем текущие настройки
$stmt = $pdo->query("SELECT setting_key, setting_value, description FROM system_settings ORDER BY setting_key");
$settings = [];
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row;
}

// Получаем статистику
$stats = [];

// Общее количество заявок
$stmt = $pdo->query("SELECT COUNT(*) as total FROM booking_requests");
$stats['total_requests'] = $stmt->fetch()['total'];

// Заявки по статусам
$stmt = $pdo->query("
    SELECT status, COUNT(*) as count 
    FROM booking_requests 
    GROUP BY status 
    ORDER BY count DESC
");
$stats['by_status'] = $stmt->fetchAll();

// Просроченные заявки
$stmt = $pdo->query("
    SELECT COUNT(*) as count 
    FROM booking_requests 
    WHERE expires_at IS NOT NULL AND NOW() > expires_at AND status IN ('new', 'in_discussion')
");
$stats['expired_requests'] = $stmt->fetch()['count'];

// Просроченные оплаты
$stmt = $pdo->query("
    SELECT COUNT(*) as count 
    FROM booking_requests 
    WHERE payment_deadline IS NOT NULL AND NOW() > payment_deadline AND status = 'confirmed'
");
$stats['overdue_payments'] = $stmt->fetch()['count'];

// Пользовательские настройки
$stmt = $pdo->query("
    SELECT user_type, COUNT(DISTINCT user_id) as users_count, COUNT(*) as settings_count
    FROM user_settings 
    GROUP BY user_type
");
$stats['user_settings'] = $stmt->fetchAll();
?>

<?php $page_title='Настройки системы — ГдеОстаться'; require __DIR__.'/../includes/header.php'; ?>
<main class="container portfolio-section">
  <div class="ui-page-heading"><div><h1>Настройки системы</h1><p>Параметры бронирования и общая статистика сервиса</p></div><a class="btn btn-secondary" href="/admin/">К обзору сервиса</a></div>
  <?php if(isset($success_message)): ?><div class="alert alert-success"><?=gde_e($success_message)?></div><?php endif; ?>
  <?php if(isset($error_message)): ?><div class="alert alert-error"><?=gde_e($error_message)?></div><?php endif; ?>
  <div class="ui-two-columns">
    <section class="ui-card"><h2>Системные настройки</h2>
      <form method="post"><input type="hidden" name="csrf" value="<?=gde_e($_SESSION['gde_csrf'])?>">
      <?php foreach([
        'booking_expiration_hours'=>['Время жизни заявки, часы',48,1,168,'Срок ожидания подтверждения новой заявки'],
        'payment_timeout_hours'=>['Время на оплату, часы',24,1,72,'Срок оплаты после подтверждения бронирования'],
        'default_pagination_limit'=>['Элементов на странице',10,5,50,'Количество записей, которое отображается по умолчанию'],
        'max_pagination_limit'=>['Максимум элементов на странице',100,10,200,'Верхняя граница размера списка']
      ] as $key=>$field): ?><div class="form-group"><label for="<?=gde_e($key)?>"><?=gde_e($field[0])?></label><input type="number" id="<?=gde_e($key)?>" name="<?=gde_e($key)?>" value="<?=gde_e($settings[$key]['setting_value']??$field[1])?>" min="<?=$field[2]?>" max="<?=$field[3]?>" required><small><?=gde_e($field[4])?></small></div><?php endforeach; ?>
      <div class="ui-actions"><button type="submit" class="btn btn-primary" name="save_settings">Сохранить настройки</button></div></form>
    </section>
    <section class="ui-card"><h2>Статистика системы</h2>
      <div class="ui-stats"><div class="ui-stat"><strong><?=(int)$stats['total_requests']?></strong><span>Всего заявок</span></div><div class="ui-stat"><strong><?=(int)$stats['expired_requests']?></strong><span>Заявок с истёкшим сроком</span></div><div class="ui-stat"><strong><?=(int)$stats['overdue_payments']?></strong><span>Просроченных оплат</span></div></div>
      <h3>Заявки по статусам</h3><ul class="ui-status-list"><?php foreach($stats['by_status'] as $status): ?><li><span class="ui-status ui-status-<?=gde_e($status['status'])?>"><?=gde_e(gde_status_label($status['status']))?></span><strong><?=(int)$status['count']?></strong></li><?php endforeach; ?></ul>
      <?php if($stats['user_settings']): ?><h3>Пользовательские настройки</h3><ul class="ui-status-list"><?php foreach($stats['user_settings'] as $row): ?><li><span><?=gde_e(['guest'=>'Гости','owner'=>'Владельцы','admin'=>'Администраторы'][$row['user_type']]??'Участники')?></span><strong><?=(int)$row['users_count']?></strong></li><?php endforeach; ?></ul><?php endif; ?>
    </section>
  </div>
</main>
<?php require __DIR__.'/../includes/footer.php'; ?>
