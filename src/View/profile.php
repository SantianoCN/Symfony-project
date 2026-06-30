<?php

/**
 * @var \App\Entity\User|null $user
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/profile.js"></script>
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>Profile</h2>
            <?php if ($user): ?>
                <div class="user-profile" data-user-id="<?=$user->getId()?>">
                    <div class="avatar">
                        <?php if ($user->getAvatarPath()): ?>
                            <img src="/uploads/<?php echo htmlspecialchars($user->getAvatarPath()); ?>"alt="Avatar">
                        <?php else: ?>
                            <?php echo htmlspecialchars(substr($user->getFirstName(), 0, 1) . substr($user->getLastName(), 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3><?php echo htmlspecialchars($user->getFirstName() . ' ' . $user->getLastName()); ?></h3>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">First name</span>
                        <p class="info-item_first-name__p"><?php echo htmlspecialchars($user->getFirstName()); ?></p>
                        <input class="info-item_first-name__input" name="firstname" type="text">
                    </div>
                    <div class="info-item">
                        <span class="label">Middle name</span>
                        <p class="info-item_middle-name__p"><?php echo htmlspecialchars($user->getMiddleName() ?: '—'); ?></p>
                        <input class="info-item_middle-name__input" name="firstname" type="text">
                    </div>
                    <div class="info-item">
                        <span class="label">Last name</span>
                        <p class="info-item_last-name__p"><?php echo htmlspecialchars($user->getLastName()); ?></p>
                        <input class="info-item_last-name__input" name="firstname" type="text">
                    </div>
                    <div class="info-item">
                        <span class="label">Gender</span>
                        <p class="info-item_gender__p"><?php echo htmlspecialchars($user->getGender()); ?></p>
                        <select class="info-item_gender__input" require>
                            <option>Man</option>
                            <option>Woman</option>
                        </select>
                    </div>
                    <div class="info-item">
                        <span class="label">Birthday</span>
                        <p class="info-item_birthday__p"><?php echo htmlspecialchars(date('d-m-Y', strtotime($user->getBirthDate()->format('d-m-Y')))); ?></p>
                        <input class="info-item_birthday__input" name="firstname" type="text">
                    </div>
                    <div class="info-item">
                        <span class="label">Email</span>
                        <p class="info-item_email__p"><?php echo htmlspecialchars($user->getEmail()); ?></p>
                        <input class="info-item_email__input" name="firstname" type="email">
                    </div>
                    <div class="info-item">
                        <span class="label">Phone</span>
                        <p class="info-item_phone__p"><?php echo htmlspecialchars($user->getPhone() ?: '—'); ?></p>
                        <input class="info-item_phone__input" name="firstname" type="tel">
                    </div>
                    <div class="info-item">
                        <span class="label-avatar">Replace avatar</span>
                        <p class="info-item_avatar__p"><?php echo htmlspecialchars($user->getAvatarPath() ?: '—'); ?></p>
                        <input class="info-item_avatar__input" name="avatar" type="file" accept="image/png, image/jpeg, image/gif" placeholder="upload file (.png)">
                    </div>
                </div>

                <div class="btn-group">
                    <a href="/" class="btn-back" style="text-align:center;display:block;text-decoration:none;">← Back</a>
                    <button class="btn-edit">Edit profile</button>
                    <button class="btn-apply">Save changes</button>
                </div>
                <div class="btn-group">
                    <button href="/delete/<?= $user->getId()?>" class="btn-delete">Delete account</button>
                </div>
            <?php else: ?>
                <div style="text-align:center;padding:20px;color:var(--color-text-secondary);">
                    <p>User not found</p>
                    <a href="/" class="btn-primary" style="text-align:center;display:block;text-decoration:none;margin-top:20px;">
                        ← Back
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>