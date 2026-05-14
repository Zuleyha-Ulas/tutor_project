<?php
session_start();
include 'db.php';

// Güvenlik: Giriş yapılmamışsa geri gönder
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];

    try {
        $db->beginTransaction();

        // 1. Önce bu randevunun hangi seansa (session) ait olduğunu bulalım
        // Böylece o seansı tekrar 'available' (müsait) yapabileceğiz
        $sorgu = $db->prepare("SELECT session_id FROM booking WHERE booking_id = ?");
        $sorgu->execute([$booking_id]);
        $booking = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($booking) {
            $session_id = $booking['session_id'];

            // 2. Randevuyu sil (DELETE)
            $sil = $db->prepare("DELETE FROM booking WHERE booking_id = ?");
            $sil->execute([$booking_id]);

            // 3. İlgili seansı tekrar boşa çıkar (UPDATE)
            $guncelle = $db->prepare("UPDATE session SET status = 'available' WHERE session_id = ?");
            $guncelle->execute([$session_id]);

            $db->commit();
            echo "<script>alert('Randevu başarıyla iptal edildi ve seans tekrar boşa çıkarıldı.'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('Randevu bulunamadı!'); window.location.href='dashboard.php';</script>";
        }

    } catch (Exception $e) {
        $db->rollBack();
        die("Hata oluştu: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
}
?>