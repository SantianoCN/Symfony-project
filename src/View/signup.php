<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/registration.js" defer></script>
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>Sign up</h2>
            <form class="register-form" action="/register" method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>First name</label>
                        <input name="firstname" type="text" placeholder="Ivan">
                    </div>
                    <div class="form-group">
                        <label>Middle name</label>
                        <input name="middlename" type="text" placeholder="Ivanov">
                    </div>
                    <div class="form-group">
                        <label>Last name</label>
                        <input name="lastname" type="text" placeholder="Ivanovich">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">— choice —</option>
                            <option>Man</option>
                            <option>Woman</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Birthday</label>
                        <input name="birthday" type="date">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input name="email" type="email" placeholder="ivan@example.com">
                    </div>
                    <div class="form-group">
                        <label>Phone <span class="optional">additional</span></label>
                        <input name="phone" type="tel" placeholder="+7 (999) 123-45-67">
                    </div>
                    <div class="form-group">
                        <label>Avatar <span class="optional">additional</span></label>
                        <input name="avatar" type="file" accept="image/png, image/jpeg, image/gif" placeholder="upload file (.png)">
                    </div>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="ti ti-user-plus"></i> Register
                </button>
            </form>
        </div>
    </div>
</body>

</html>