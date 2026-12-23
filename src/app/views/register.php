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

    <form method="POST" action="index.php?page=register">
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
        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            required
        >
        <br>
        <br>

        <button type="submit">Zarejestruj się</button>
    </form>
</section>
