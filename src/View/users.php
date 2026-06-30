<?php

/**
 * @var \App\Entity\User|null $users
 * @var \App\Entity\User|null $user
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <div class="container">
        <h2>Users</h2>
        <form action="/users" method="get">
            <div class="info-item" style="display: flex; align-content: center;">
                <input class="search-line" name="firstname" type="text" placeholder="select first name..">
                <button class="btn-primary" type="submit">search</button>
            </div>
        </form>
        <br>
        <?php foreach ($users as $user): ?>
            <figure class="user-control">
                <div class="user-profile">
                    <div class="mini-avatar">
                        <img src="/uploads/<?= $user->getAvatarPath() ?>" alt="avatar">
                    </div>
                </div>
                <div class="user-control_group">
                    <a class="user-link" style="width: 16rem; text-wrap: nowrap; overflow:hidden; text-align:left;"
                        href="/profile/<?= $user->getId() ?>"><?= htmlspecialchars($user->getFirstName() . ' ' . $user->getLastName()) ?></a>
                    <a class="btn-delete" href="/profile/<?= $user->getId() ?>/delete">Delete</a>
                </div>
            </figure>
        <?php endforeach; ?>
        <?php if (count($users) === 0): ?>
            <h2>No one users on site</h2>
        <?php endif; ?>
        <a href="/signup" class="btn-primary" style="width: 12rem; text-decoration: none; text-align: center">Login / Signup</a>
    </div>
</body>

</html>