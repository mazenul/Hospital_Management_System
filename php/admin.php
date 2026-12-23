<?php
require 'connect.php';
require 'layout.php';
require_role('Admin');

// Each button on this page sends its name. Every action maps to one statement and its form fields.
const ADMIN_ACTIONS = [
    'add_blood'          => ['INSERT INTO BloodBank (BloodType, UnitsAvailable, CostPerUnit) VALUES (?, ?, ?)', ['blood_type', 'units', 'cost']],
    'update_blood_units' => ['UPDATE BloodBank SET UnitsAvailable = ? WHERE BloodID = ?', ['new_units', 'blood_id']],
    'delete_blood'       => ['DELETE FROM BloodBank WHERE BloodID = ?', ['blood_id']],
    'add_test'           => ['INSERT INTO MedicalTests (TestName, TestPrice) VALUES (?, ?)', ['test_name', 'test_price']],
    'update_test_price'  => ['UPDATE MedicalTests SET TestPrice = ? WHERE TestID = ?', ['new_price', 'test_id']],
    'delete_test'        => ['DELETE FROM MedicalTests WHERE TestID = ?', ['test_id']],
    'delete_user'        => ['DELETE FROM Users WHERE UserID = ?', ['user_id']],
];

foreach (ADMIN_ACTIONS as $action => [$sql, $fields]) {
    if (isset($_POST[$action])) {
        db_query($conn, $sql, array_map(fn($field) => $_POST[$field], $fields));
    }
}

$doctors = db_query($conn, "SELECT * FROM Users WHERE Role = 'Doctor'");
$patients = db_query($conn, "SELECT * FROM Users WHERE Role = 'Patient'");
$bloodbank = db_query($conn, 'SELECT * FROM BloodBank');
$tests = db_query($conn, 'SELECT * FROM MedicalTests');

/** Table of users with a search box and a delete button per row. */
function user_section(string $title, string $id, mysqli_result $users, string $column, string $columnLabel): void
{
    ?>
        <section class="panel">
            <h2><?= e($title) ?></h2>
            <input class="search" type="search" placeholder="Search" aria-label="Search: <?= e($title) ?>" data-table="<?= e($id) ?>">
            <div class="table-wrap">
                <table id="<?= e($id) ?>">
                    <thead><tr><th>ID</th><th>Name</th><th><?= e($columnLabel) ?></th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= e($user['UserID']) ?></td>
                                <td><?= e($user['FirstName'] . ' ' . $user['LastName']) ?></td>
                                <td><?= e($user[$column]) ?></td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="user_id" value="<?= e($user['UserID']) ?>">
                                        <button class="button button-danger button-small" type="submit" name="delete_user">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php
}

page_header('Admin control panel');
user_section('Manage doctors', 'doctorTable', $doctors, 'Specialty', 'Specialty');
user_section('Manage patients', 'patientTable', $patients, 'Gender', 'Gender');
?>
        <section class="panel">
            <h2>Manage blood bank</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Blood type</th><th class="number">Units available</th><th class="number">Cost per unit (BDT)</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bloodbank as $blood): ?>
                            <tr>
                                <td><?= e($blood['BloodType']) ?></td>
                                <td class="number"><?= e($blood['UnitsAvailable']) ?></td>
                                <td class="number"><?= e($blood['CostPerUnit']) ?></td>
                                <td class="actions">
                                    <form method="post">
                                        <input type="hidden" name="blood_id" value="<?= e($blood['BloodID']) ?>">
                                        <input type="number" name="new_units" placeholder="New units" aria-label="New units for <?= e($blood['BloodType']) ?>" required>
                                        <button class="button button-small" type="submit" name="update_blood_units">Update</button>
                                    </form>
                                    <form method="post">
                                        <input type="hidden" name="blood_id" value="<?= e($blood['BloodID']) ?>">
                                        <button class="button button-danger button-small" type="submit" name="delete_blood">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <form class="inline-form" method="post">
                <input type="text" name="blood_type" placeholder="Blood type" aria-label="Blood type" required>
                <input type="number" name="units" placeholder="Units available" aria-label="Units available" required>
                <input type="number" name="cost" placeholder="Cost per unit" aria-label="Cost per unit" required>
                <button class="button" type="submit" name="add_blood">Add blood</button>
            </form>
        </section>

        <section class="panel">
            <h2>Manage medical tests</h2>
            <input class="search" type="search" placeholder="Search" aria-label="Search medical tests" data-table="testTable">
            <div class="table-wrap">
                <table id="testTable">
                    <thead><tr><th>ID</th><th>Test name</th><th class="number">Price (BDT)</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($tests as $test): ?>
                            <tr>
                                <td><?= e($test['TestID']) ?></td>
                                <td><?= e($test['TestName']) ?></td>
                                <td class="number"><?= e($test['TestPrice']) ?></td>
                                <td class="actions">
                                    <form method="post">
                                        <input type="hidden" name="test_id" value="<?= e($test['TestID']) ?>">
                                        <input type="number" name="new_price" placeholder="New price" aria-label="New price for <?= e($test['TestName']) ?>" required>
                                        <button class="button button-small" type="submit" name="update_test_price">Update</button>
                                    </form>
                                    <form method="post">
                                        <input type="hidden" name="test_id" value="<?= e($test['TestID']) ?>">
                                        <button class="button button-danger button-small" type="submit" name="delete_test">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <form class="inline-form" method="post">
                <input type="text" name="test_name" placeholder="Test name" aria-label="Test name" required>
                <input type="number" name="test_price" placeholder="Price" aria-label="Price" required>
                <button class="button" type="submit" name="add_test">Add test</button>
            </form>
        </section>

        <script>
            // Hides the rows that do not contain the search text.
            document.querySelectorAll('.search').forEach((box) => {
                box.addEventListener('input', () => {
                    const text = box.value.toUpperCase();
                    document.querySelectorAll(`#${box.dataset.table} tbody tr`).forEach((row) => {
                        const cells = [...row.cells];
                        row.hidden = !cells.some((cell) => cell.innerText.toUpperCase().includes(text));
                    });
                });
            });
        </script>
<?php
page_footer();
