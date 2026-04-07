<?php
include "connect.php";
include "includes/helpers.php";
include "includes/header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_position"])) {
    $posName = clean_input($_POST["posName"]);
    $numOfPositions = (int)$_POST["numOfPositions"];
    $posStat = clean_input($_POST["posStat"]);

    if ($posName !== "" && $numOfPositions > 0) {
        $stmt = $conn->prepare("INSERT INTO positions (posName, numOfPositions, posStat) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $posName, $numOfPositions, $posStat);
        $stmt->execute();
        $stmt->close();
        $message = "Position added.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_position"])) {
    $posID = (int)$_POST["posID"];
    $posName = clean_input($_POST["posName"]);
    $numOfPositions = (int)$_POST["numOfPositions"];
    $posStat = clean_input($_POST["posStat"]);

    $stmt = $conn->prepare("UPDATE positions SET posName = ?, numOfPositions = ?, posStat = ? WHERE posID = ?");
    $stmt->bind_param("sisi", $posName, $numOfPositions, $posStat, $posID);
    $stmt->execute();
    $stmt->close();
    $message = "Position updated.";
}

$positions = $conn->query("SELECT * FROM positions ORDER BY posName ASC");
?>

<h3 class="mb-3">Positions Management</h3>
<?php if ($message !== ""): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <h5>Add Position</h5>
        <form method="post" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="posName" class="form-control" placeholder="Position Name" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="numOfPositions" class="form-control" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <select name="posStat" class="form-select">
                    <option value="Open">Open</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_position" class="btn btn-primary w-100">Add</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Positions List</h5>
        <table class="table table-bordered table-sm">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slots</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $positions->fetch_assoc()): ?>
                <tr>
                    <form method="post">
                        <td>
                            <?php echo $row["posID"]; ?>
                            <input type="hidden" name="posID" value="<?php echo $row["posID"]; ?>">
                        </td>
                        <td><input type="text" name="posName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["posName"]); ?>"></td>
                        <td><input type="number" name="numOfPositions" class="form-control form-control-sm" min="1" value="<?php echo $row["numOfPositions"]; ?>"></td>
                        <td>
                            <select name="posStat" class="form-select form-select-sm">
                                <option value="Open" <?php echo $row["posStat"] === "Open" ? "selected" : ""; ?>>Open</option>
                                <option value="Closed" <?php echo $row["posStat"] === "Closed" ? "selected" : ""; ?>>Closed</option>
                            </select>
                        </td>
                        <td><button type="submit" name="update_position" class="btn btn-sm btn-warning">Save</button></td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>
