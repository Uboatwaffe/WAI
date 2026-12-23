<?php
/** @var string $registerMessage */
/** @var string $registerMessageType */
?>

<section class="register-section">
    <br>
    <br>

    <h2>Rejestracja</h2>

    <?php if ($registerMessage !== ''): ?>
        <p class="<?= htmlspecialchars($registerMessageType) ?>">
            <?= htmlspecialchars($registerMessage) ?>
        </p>
    <?php endif; ?>

    <br>

    <form method="POST" action="index.php?page=register" enctype="multipart/form-data">
        <label for="username">Login:</label>
        <input
            type="text"
            id="username"
            name="username"
            required
        >

        <br>
        <br>
        <label for="email">E-mail:</label>
        <input
            type="email"
            id="email"
            name="email"
            required
        >
        <br>
        <br>

        <label for="password">Hasło:</label>
        <input type="password" id="password" name="password" minlength="8" required>
<br>
<br>
        <label for="confirm_password">Powtórz hasło:</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>

        <br>
        <br>

        <label for="profile_photo">Zdjęcie profilowe:</label>
        <input
            type="file"
            id="profile_photo"
            name="profile_photo"
            accept="image/jpeg,image/png"
            required
        >
        <br>
        <br>

        <button type="submit">Zarejestruj się</button>
    </form>
</section>
