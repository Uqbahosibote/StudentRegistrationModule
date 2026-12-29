<?php
// Shared menu for every page. It highlights the page you are on.
$current = basename($_SERVER['PHP_SELF']);
$links = [
    'index.php' => '🏠 Home',
    'register.php' => '📝 Register student',
    'students.php' => '🎓 Students',
];
?>
<nav class="sidebar">
    <div class="brand">🏫 Student Portal</div>
    <?php foreach ($links as $file => $text): ?>
        <a href="<?= $file ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= $text ?></a>
    <?php endforeach; ?>
</nav>