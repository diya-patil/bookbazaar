<?php
// star-rating.php
if (!isset($book) || !isset($book['rating'])) return; // Safety check
?>
<div class="rating-stars mb-2">
    <?php
    $full_stars = floor($book['rating']);
    $half_star = ($book['rating'] - $full_stars) >= 0.5 ? 1 : 0;
    $empty_stars = 5 - $full_stars - $half_star;
    
    for ($i = 0; $i < $full_stars; $i++) {
        echo '<i class="bi bi-star-fill"></i>';
    }
    if ($half_star) {
        echo '<i class="bi bi-star-half"></i>';
    }
    for ($i = 0; $i < $empty_stars; $i++) {
        echo '<i class="bi bi-star"></i>';
    }
    echo ' <span class="text-muted small">(' . number_format($book['rating'], 1) . ')</span>';
    ?>
</div>