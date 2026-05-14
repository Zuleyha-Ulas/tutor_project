<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'student') {
    die("Bu sayfaya sadece öğrenciler erişebilir.");
}

// Müsait seansları, hoca bilgileri ve BÖLÜM (major) bilgisiyle beraber getiriyoruz
$sql = "SELECT s.session_id, u.email, s.session_date, s.start_time, m.major_name 
        FROM session s
        JOIN tutor t ON s.tutor_id = t.tutor_id
        JOIN users u ON t.user_id = u.user_id
        JOIN major m ON t.major_id = m.major_id
        WHERE s.status = 'available'";

$sorgu = $db->query($sql);
$seanslar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Randevu Al</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .session-card { background: white; padding: 15px; margin-bottom: 10px; border-left: 5px solid #28a745; border-radius: 5px; }
        .btn-reserve { background: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 3px; float: right; }
    </style>
</head>
<body>
    <h2>Müsait Seanslar</h2>
    <a href="dashboard.php">← Panele Dön</a>
    <hr>
<?php foreach ($seanslar as $seans): ?>
    <div class="session-card">
        <strong>Eğitmen:</strong> <?php echo $seans['email']; ?> 
        <span style="color: #666; font-style: italic;"> (<?php echo $seans['major_name']; ?>)</span> <br>
        
        <strong>Tarih:</strong> <?php echo $seans['session_date']; ?> | 
        <strong>Saat:</strong> <?php echo $seans['start_time']; ?>
        
        <!-- DİKKAT: Ödeme sistemine geçeceğimiz için linki şimdilik odeme.php yapıyoruz -->
        <a href="odeme.php?session_id=<?php echo $seans['session_id']; ?>" class="btn-reserve">Randevu Al</a>
        
        <div style="clear:both;"></div>
    </div>
<?php endforeach; ?>
</body>
</html>