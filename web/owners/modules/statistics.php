<?php
require_once __DIR__ . '/../../includes/security.php';
require_once dirname(dirname(__DIR__)) . '/includes/config.php';

// Проверяем авторизацию
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    http_response_code(403);
    echo '<div class="error">Доступ запрещен</div>';
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

// Получаем статистику
$stats = [];

// Количество объектов
$stmt = $pdo->prepare("SELECT COUNT(*) as total_properties FROM properties WHERE owner_id = ?");
$stmt->execute([$owner_id]);
$stats['total_properties'] = $stmt->fetchColumn();

$stmt=$pdo->prepare("SELECT COUNT(*) FROM bookings b JOIN properties p ON p.id=b.property_id WHERE p.owner_id=?");$stmt->execute([$owner_id]);$stats['total_bookings']=(int)$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT COALESCE(SUM(b.total_price),0) FROM bookings b JOIN properties p ON p.id=b.property_id WHERE p.owner_id=? AND b.status IN ('confirmed','completed')");$stmt->execute([$owner_id]);$stats['total_revenue']=$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT COALESCE(ROUND(AVG(r.rating),1),0) FROM reviews r JOIN properties p ON p.id=r.property_id WHERE p.owner_id=?");$stmt->execute([$owner_id]);$stats['avg_rating']=$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT b.*,b.total_price AS total_amount,p.name AS property_name FROM bookings b JOIN properties p ON p.id=b.property_id WHERE p.owner_id=? ORDER BY b.created_at DESC LIMIT 5");$stmt->execute([$owner_id]);$recent_bookings=$stmt->fetchAll();
$stmt=$pdo->prepare("SELECT DATE_FORMAT(b.check_in,'%Y-%m') AS month,COUNT(*) AS bookings_count,SUM(b.total_price) AS revenue FROM bookings b JOIN properties p ON p.id=b.property_id WHERE p.owner_id=? GROUP BY DATE_FORMAT(b.check_in,'%Y-%m') ORDER BY month DESC LIMIT 6");$stmt->execute([$owner_id]);$monthly_stats=$stmt->fetchAll();
?>

<div class="statistics-module">
    <div class="module-header">
        <h2>📊 Статистика</h2>
        <p>Обзор показателей вашего бизнеса</p>
    </div>
    
    <!-- Основные показатели -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">🏨</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['total_properties']; ?></div>
                <div class="stat-label">Объектов</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['total_bookings']; ?></div>
                <div class="stat-label">Бронирований</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo number_format($stats['total_revenue'], 0, ',', ' '); ?>₽</div>
                <div class="stat-label">Сумма бронирований</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $stats['avg_rating']; ?></div>
                <div class="stat-label">Средний рейтинг</div>
            </div>
        </div>
    </div>
    
    <!-- Графики и детальная статистика -->
    <div class="stats-details">
        <div class="stats-section">
            <h3>Статистика по месяцам</h3>
            <?php if (!empty($monthly_stats)): ?>
                <div class="monthly-stats">
                    <?php foreach ($monthly_stats as $month): ?>
                        <div class="month-stat">
                            <div class="month-name">
                                <?php 
                                $monthNames = [
                                    '01' => 'Январь', '02' => 'Февраль', '03' => 'Март',
                                    '04' => 'Апрель', '05' => 'Май', '06' => 'Июнь',
                                    '07' => 'Июль', '08' => 'Август', '09' => 'Сентябрь',
                                    '10' => 'Октябрь', '11' => 'Ноябрь', '12' => 'Декабрь'
                                ];
                                $parts = explode('-', $month['month']);
                                echo $monthNames[$parts[1]] . ' ' . $parts[0];
                                ?>
                            </div>
                            <div class="month-data">
                                <span class="bookings"><?php echo $month['bookings_count']; ?> бронирований</span>
                                <span class="revenue"><?php echo number_format($month['revenue'], 0, ',', ' '); ?>₽</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-data">Нет данных за последние 6 месяцев</p>
            <?php endif; ?>
        </div>
        
        <div class="stats-section">
            <h3>Последние бронирования</h3>
            <?php if (!empty($recent_bookings)): ?>
                <div class="recent-bookings">
                    <?php foreach ($recent_bookings as $booking): ?>
                        <div class="booking-item">
                            <div class="booking-info">
                                <div class="property-name"><?php echo htmlspecialchars($booking['property_name']); ?></div>
                                <div class="booking-details">
                                    <?php echo date('d.m.Y', strtotime($booking['check_in'])); ?> - 
                                    <?php echo date('d.m.Y', strtotime($booking['check_out'])); ?>
                                </div>
                            </div>
                            <div class="booking-amount">
                                <?php echo number_format($booking['total_amount'], 0, ',', ' '); ?>₽
                            </div>
                            <div class="booking-status status-<?php echo $booking['status']; ?>">
                                <?php 
                                $statuses = [
                                    'pending' => 'Ожидает',
                                    'confirmed' => 'Подтверждено',
                                    'cancelled' => 'Отменено',
                                    'completed' => 'Завершено'
                                ];
                                echo $statuses[$booking['status']] ?? $booking['status'];
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-data">Пока нет бронирований</p>
            <?php endif; ?>
        </div>
    </div>
</div>
