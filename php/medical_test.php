<?php
require 'connect.php';
require 'layout.php';

$tests = db_query($conn, 'SELECT TestName, TestPrice FROM MedicalTests');

page_header('Available medical tests');
?>
        <?php if ($tests->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Test name</th><th class="number">Price (BDT)</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tests as $test): ?>
                            <tr>
                                <td><?= e($test['TestName']) ?></td>
                                <td class="number"><?= e($test['TestPrice']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty">No tests available.</p>
        <?php endif; ?>
<?php
page_footer();
