<?php
session_start();
include 'db.php';

// Güvenlik kontrolü
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$session_id = $_GET['session_id'];

// Ödeme yapılacak seansın bilgilerini çekelim (Özet göstermek için)
$sql = "SELECT s.*, u.email as tutor_name, m.major_name 
        FROM session s
        JOIN tutor t ON s.tutor_id = t.tutor_id
        JOIN users u ON t.user_id = u.user_id
        JOIN major m ON t.major_id = m.major_id
        WHERE s.session_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$session_id]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenli Ödeme - TutorApp</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .pay-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }
        .summary { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #007bff; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .pay-btn { background: #28a745; color: white; border: none; width: 100%; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; }
        .pay-btn:hover { background: #218838; }
    </style>
</head>
<body>

<div class="pay-card">
    <h2>💳 Ödeme Onayı</h2>
    <div class="summary">
        <strong>Eğitmen:</strong> <?php echo $session['tutor_name']; ?> <br>
        <strong>Alan:</strong> <?php echo $session['major_name']; ?> <br>
        <strong>Tarih:</strong> <?php echo $session['session_date']; ?> | <?php echo $session['start_time']; ?> <br>
        <hr>
        <strong>Ücret: 250.00 TL</strong>
    </div>

    <form action="islem_yap.php?action=reserve&session_id=<?php echo $session_id; ?>" method="POST">
        <input type="text" placeholder="Kart Üzerindeki İsim" required>
        <input type="text" placeholder="16 Haneli Kart Numarası" maxlength="16" required>
        <div style="display: flex; gap: 10px;">
            <input type="text" placeholder="AA/YY" maxlength="5" required>
            <input type="text" placeholder="CVV" maxlength="3" required>
        </div>
        <button type="submit" class="pay-btn">Ödemeyi Tamamla ve Kaydet</button>
    </form>
    <p style="text-align: center;"><a href="randevu_al.php" style="color: #666; font-size: 14px;">Vazgeç ve Geri Dön</a></p>
</div>

</body>
</html>