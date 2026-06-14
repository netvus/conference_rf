<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";
require_once "../includes/portal_data.php";

$user_id = (int) $_SESSION["user_id"];
$id = (int) ($_GET["id"] ?? 0);
$message = "";
$message_type = "success";
$review_text = "";
$is_available = false;

$application_result = mysqli_query(
    $conn,
    "SELECT applications.*,
            (SELECT COUNT(*) FROM reviews WHERE reviews.application_id = applications.id AND reviews.user_id = '$user_id') AS review_count
     FROM applications
     WHERE applications.id = '$id' AND applications.user_id = '$user_id'
     LIMIT 1"
);

$application = mysqli_num_rows($application_result) === 1 ? mysqli_fetch_assoc($application_result) : null;

if(!$application){
    $message = "Заявка не найдена.";
    $message_type = "danger";
}elseif($application["status"] !== "finished"){
    $message = "Отзыв можно оставить только после завершения мероприятия.";
    $message_type = "warning";
}elseif((int) $application["review_count"] > 0){
    $message = "Отзыв по этой заявке уже отправлен.";
    $message_type = "info";
}else{
    $is_available = true;
}

if($_SERVER["REQUEST_METHOD"] === "POST" && $is_available){
    $review_text = trim($_POST["review"] ?? "");

    if($review_text === ""){
        $message = "Напишите отзыв перед отправкой.";
        $message_type = "danger";
    }else{
        $review = mysqli_real_escape_string($conn, $review_text);

        mysqli_query(
            $conn,
            "INSERT INTO reviews
            (user_id,application_id,review_text)
            VALUES
            ('$user_id','$id','$review')"
        );

        $message = "Отзыв отправлен.";
        $message_type = "success";
        $is_available = false;
        $review_text = "";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Отзыв</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="app-page">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-2">Отзыв о мероприятии</h1>
                    <p class="text-muted mb-4">Поделитесь впечатлениями о проведенной конференции после завершения мероприятия.</p>

                    <?php if($message !== ""): ?>
                    <div class="alert alert-<?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>

                    <?php if($application): ?>
                    <p class="text-muted mb-3">
                        <strong><?= htmlspecialchars($application["venue_type"]) ?></strong><br>
                        Дата: <?= htmlspecialchars(format_application_date($application["event_date"])) ?>
                    </p>
                    <?php endif; ?>

                    <?php if($is_available): ?>
                    <form method="POST">
                        <textarea name="review" class="form-control mb-3" rows="5" placeholder="Напишите впечатления о проведенной конференции и качестве организации" required><?= htmlspecialchars($review_text) ?></textarea>
                        <button type="submit" class="btn btn-danger w-100">Отправить отзыв</button>
                    </form>
                    <?php else: ?>
                    <a href="profile.php" class="btn btn-outline-dark w-100">Вернуться в личный кабинет</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
