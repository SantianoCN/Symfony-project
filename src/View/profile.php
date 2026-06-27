<?php
/**
 * @var \App\Model\User|null $user
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Profile</h2>
            
            <?php if ($user): ?>
                <div class="user-profile">
                    <div class="avatar">
                        <?php if ($user->getAvatarPath()): ?>
                            <img src="<?php echo htmlspecialchars($user->getAvatarPath()); ?>" 
                                 alt="Avatar" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
                        <?php else: ?>
                            <?php echo htmlspecialchars(substr($user->getFirstName(), 0, 1) . substr($user->getLastName(), 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3><?php echo htmlspecialchars($user->getFirstName() . ' ' . $user->getLastName()); ?></h3>
                        <p class="id">ID: <?php echo htmlspecialchars($user->getId()); ?></p>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">First name</span>
                        <p><?php echo htmlspecialchars($user->getFirstName()); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Middle name</span>
                        <p><?php echo htmlspecialchars($user->getMiddleName() ?: '—'); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Last name</span>
                        <p><?php echo htmlspecialchars($user->getLastName()); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Gender</span>
                        <p><?php echo htmlspecialchars($user->getGender()); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Birthday</span>
                        <p><?php echo htmlspecialchars(date('d.m.Y', strtotime($user->getBirthday()))); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Email</span>
                        <p><?php echo htmlspecialchars($user->getEmail()); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Phone</span>
                        <p><?php echo htmlspecialchars($user->getPhone() ?: '—'); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="label">Avatar path</span>
                        <p><?php echo htmlspecialchars($user->getAvatarPath() ?: '—'); ?></p>
                    </div>
                </div>

                <a href="/signup" class="btn-primary" style="text-align:center;display:block;text-decoration:none;">
                    ← Back
                </a>
            <?php else: ?>
                <div style="text-align:center;padding:20px;color:var(--color-text-secondary);">
                    <p>User not found</p>
                    <a href="/signup" class="btn-primary" style="text-align:center;display:block;text-decoration:none;margin-top:20px;">
                        ← Back
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>