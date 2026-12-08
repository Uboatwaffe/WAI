<?php

/** @var string $message */
/** @var string $messageType */
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przesyłanie zdjęć</title>
</head>
<body>

    <h1>Prześlij zdjęcie do galerii</h1>

    <?php if ($message !== ''): ?>
        <p class="<?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="photo">Wybierz zdjęcie:</label>

        <input
            type="file"
            id="photo"
            name="photo"
            accept=".jpg,.jpeg,.png"
            required
        >

        <button type="submit">Prześlij zdjęcie</button>
    </form>

</body>
</html>
