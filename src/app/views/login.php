<?php
/** @var string $loginMessage */
/** @var string $loginMessageType */
/** @var array|null $loggedUser */
?>

<section class="login-section">
    <br>
    <br>
    <h2>Logowanie</h2>
    <br>

    <?php if ($loginMessage !== ''): ?>
        <p class="<?= htmlspecialchars($loginMessageType) ?>">
            <?= htmlspecialchars($loginMessage) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="index.php?page=login">
        <label for="username">Login:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <br>

        <label for="password">Hasło:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <br>

        <button type="submit">Zaloguj się</button>
    </form>
</section>