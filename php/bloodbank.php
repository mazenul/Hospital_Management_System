<?php
require 'connect.php';
require 'layout.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $units = intval($_POST['units']);
    $change = $_POST['action'] === 'buy' ? -$units : $units;
    db_query(
        $conn,
        'UPDATE BloodBank SET UnitsAvailable = UnitsAvailable + ? WHERE BloodType = ?',
        [$change, $_POST['bloodType']]
    );
    $message = 'Transaction successful!';
}

$stock = db_query($conn, 'SELECT BloodType, UnitsAvailable, CostPerUnit FROM BloodBank');

page_header('Blood bank');
?>
        <?php if ($message): ?>
            <p class="notice" role="status"><?= e($message) ?></p>
        <?php endif; ?>

        <?php if ($stock->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Blood group</th><th class="number">Unit price (BDT)</th><th class="number">Available units</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stock as $row): ?>
                            <tr>
                                <td><?= e($row['BloodType']) ?></td>
                                <td class="number"><?= e($row['CostPerUnit']) ?></td>
                                <td class="number"><?= e($row['UnitsAvailable']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty">No data available.</p>
        <?php endif; ?>

        <section class="panel">
            <h2>Buy or donate blood</h2>
            <form class="form" method="post" action="bloodbank.php">
                <label for="bloodType">Blood group</label>
                <select id="bloodType" name="bloodType" required>
                    <option value="A+">A+</option>
                    <option value="O+">O+</option>
                    <option value="B+">B+</option>
                    <option value="AB+">AB+</option>
                </select>

                <label for="units">Units</label>
                <input type="number" id="units" name="units" required>

                <label for="action">Action</label>
                <select id="action" name="action" required>
                    <option value="buy">Buy</option>
                    <option value="donate">Donate</option>
                </select>

                <button class="button" type="submit">Submit</button>
            </form>
        </section>
<?php
page_footer();
