<?php
require 'connect.php';
require 'layout.php';

$doctors = db_query($conn, "SELECT FirstName, LastName, Specialty FROM Users WHERE Role = 'Doctor'");

page_header('Our doctors');
?>
        <?php if ($doctors->num_rows > 0): ?>
            <ul class="card-grid">
                <?php foreach ($doctors as $doctor): ?>
                    <li class="card">
                        <h2><?= e($doctor['FirstName'] . ' ' . $doctor['LastName']) ?></h2>
                        <p>Specialization: <?= e($doctor['Specialty']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="empty">No doctors available at the moment.</p>
        <?php endif; ?>
<?php
page_footer();
