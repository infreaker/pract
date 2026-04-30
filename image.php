<?php
session_start();
    $user_id = $_SESSION["user_id"] ?? false;
    $photo_id = intval($_GET["id"]);
    require "vendor/autoload.php";
    $db = new \Photos\DB();
    $photo = $db->get_photo_by_id($photo_id);
    $comments = $db->get_photo_comments($photo_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
    content="width=device-width, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Фото</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "header.php"; ?>

    <div id="image">

    <img src="<?= $photo["image"] ?>" alt="">
    <h1><?= $photo["text"] ?></h1>
    <p><?= $photo["name"] ?></p>
    </div>
    <div class="comments">
        <div class="form">
            <textarea id="text" rows="5"></textarea>
            <button id="add_comment">Добавить комментарий</button>
        </div>
        <h2>Комментарии</h2>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <p class="author"><?= $comment["name"] ?></p>
                <p class="text"><?= $comment["text"] ?></p>
                <p class="date"><?= $comment["post date"] ?></p>
            </div>
        <?php endforeach; ?>

    </div>
    <?php include "add_form.php"; ?>
      <div id="popup_photo">
        <img src="" alt="">
    </div>
    <script src="script.js"></script>
    <script src="image.js"></script>
</body>
</html>