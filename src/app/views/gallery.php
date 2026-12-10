<?php

/** @var array $images */
/** @var int $currentPage */
/** @var int $totalPages */

?>

<section>
    <h2>Galeria zdjęć</h2>

    <div class="gallery">
        <?php foreach ($images as $image): ?>
            <div class="gallery-item">
                <img
                        src="images_min/<?= htmlspecialchars($image['thumbnailName']) ?>"
                        alt="<?= htmlspecialchars($image['title']) ?>"
                >

                <h3><?= htmlspecialchars($image['title']) ?></h3>

                <p>Autor: <?= htmlspecialchars($image['author']) ?></p>
            </div>
        <?php endforeach; ?>

    </div>

    <div class="pagination">

        <?php if ($currentPage > 1): ?>
            <a class="pageChange" href="?page=<?= $currentPage - 1 ?>">
                Poprzednia
            </a>
        <?php endif; ?>

        <span>
            Strona <?= $currentPage ?> z <?= $totalPages ?>
        </span>

        <?php if ($currentPage < $totalPages): ?>
            <a class="pageChange" href="?page=<?= $currentPage + 1 ?>">
                Następna
            </a>
        <?php endif; ?>

    </div>
</section>