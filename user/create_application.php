<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";
require_once "../includes/portal_data.php";

$user_id = (int) $_SESSION["user_id"];
$message = "";
$message_type = "success";
$today = date("Y-m-d");
$venue_types = get_venue_types();
$payment_methods = get_payment_methods();
$errors = [];
$form_data = [
    "venue_type" => $venue_types[0],
    "event_date" => "",
    "payment_method" => $payment_methods[0],
];

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $form_data["venue_type"] = trim($_POST["venue_type"] ?? "");
    $form_data["event_date"] = trim($_POST["event_date"] ?? "");
    $form_data["payment_method"] = trim($_POST["payment_method"] ?? "");

    if(!in_array($form_data["venue_type"], $venue_types, true)){
        $errors["venue_type"] = "Выберите помещение из списка.";
    }

    $parsed_event_date = parse_application_date($form_data["event_date"]);

    if($parsed_event_date === null){
        $errors["event_date"] = "Укажите дату в формате ДД.ММ.ГГГГ.";
    }elseif($parsed_event_date < $today){
        $errors["event_date"] = "Укажите сегодняшнюю или будущую дату начала конференции.";
    }

    if(!in_array($form_data["payment_method"], $payment_methods, true)){
        $errors["payment_method"] = "Выберите способ оплаты из списка.";
    }

    if(count($errors) === 0){
        $venue_type = mysqli_real_escape_string($conn, $form_data["venue_type"]);
        $event_date = mysqli_real_escape_string($conn, $parsed_event_date);
        $payment_method = mysqli_real_escape_string($conn, $form_data["payment_method"]);

        mysqli_query(
            $conn,
            "INSERT INTO applications (user_id,venue_type,event_date,payment_method)
             VALUES ('$user_id','$venue_type','$event_date','$payment_method')"
        );

        $message = "Заявка на бронирование отправлена администратору.";
        $form_data = [
            "venue_type" => $venue_types[0],
            "event_date" => "",
            "payment_method" => $payment_methods[0],
        ];
    }else{
        $message = "Проверьте данные в форме.";
        $message_type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Оформление заявки</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="app-page">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-2">Оформление заявки</h1>
                    <p class="text-muted mb-4">Выберите помещение, дату начала конференции и удобный способ оплаты.</p>

                    <?php if($message !== ""): ?>
                    <div class="alert alert-<?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Помещение</label>
                            <select name="venue_type" class="form-select <?= isset($errors["venue_type"]) ? "is-invalid" : "" ?>" required>
                                <?php foreach($venue_types as $venue_type): ?>
                                <option value="<?= htmlspecialchars($venue_type) ?>" <?= $form_data["venue_type"] === $venue_type ? "selected" : "" ?>><?= htmlspecialchars($venue_type) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($errors["venue_type"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors["venue_type"]) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Дата начала конференции</label>
                            <input type="text" name="event_date" class="form-control <?= isset($errors["event_date"]) ? "is-invalid" : "" ?>" value="<?= htmlspecialchars($form_data["event_date"]) ?>" placeholder="ДД.ММ.ГГГГ" inputmode="numeric" required>
                            <div class="form-text">Введите дату в формате ДД.ММ.ГГГГ.</div>
                            <?php if(isset($errors["event_date"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors["event_date"]) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Способ оплаты</label>
                            <select name="payment_method" class="form-select <?= isset($errors["payment_method"]) ? "is-invalid" : "" ?>" required>
                                <?php foreach($payment_methods as $payment_method): ?>
                                <option value="<?= htmlspecialchars($payment_method) ?>" <?= $form_data["payment_method"] === $payment_method ? "selected" : "" ?>><?= htmlspecialchars($payment_method) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($errors["payment_method"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors["payment_method"]) ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Отправить заявку</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
