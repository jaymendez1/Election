<?php
include "connect.php";
include "includes/helpers.php";
include "includes/header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_candidate"])) {
    $f = clean_input($_POST["candFName"]);
    $m = clean_input($_POST["candMName"]);
    $l = clean_input($_POST["candLName"]);
    $posID = (int)$_POST["posID"];
    $stat = clean_input($_POST["candStat"]);

    if ($f !== "" && $l !== "" && $posID > 0) {
        $stmt = $conn->prepare("INSERT INTO candidates (candFName, candMName, candLName, posID, candStat) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $f, $m, $l, $posID, $stat);
        $stmt->execute();
        $stmt->close();
        $message = "Candidate added.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_candidate"])) {
    $candID = (int)$_POST["candID"];
    $f = clean_input($_POST["candFName"]);
    $m = clean_input($_POST["candMName"]);
    $l = clean_input($_POST["candLName"]);
    $posID = (int)$_POST["posID"];
    $stat = clean_input($_POST["candStat"]);

    $stmt = $conn->prepare("UPDATE candidates SET candFName = ?, candMName = ?, candLName = ?, posID = ?, candStat = ? WHERE candID = ?");
    $stmt->bind_param("sssisi", $f, $m, $l, $posID, $stat, $candID);
    $stmt->execute();
    $stmt->close();
    $message = "Candidate updated.";
}

$positions = $conn->query("SELECT posID, posName FROM positions ORDER BY posName ASC");
$candidates = $conn->query("SELECT c.*, p.posName FROM candidates c INNER JOIN positions p ON c.posID = p.posID ORDER BY p.posName, c.candLName");
?>

<h3 class="mb-3">Candidates Management</h3>
<?php if ($message !== ""): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <h5>Add Candidate</h5>
        <form method="post" class="row g-2">
            <div class="col-md-2"><input type="text" name="candFName" class="form-control" placeholder="First Name" required></div>
            <div class="col-md-2"><input type="text" name="candMName" class="form-control" placeholder="Middle Name"></div>
            <div class="col-md-2"><input type="text" name="candLName" class="form-control" placeholder="Last Name" required></div>
            <div class="col-md-3">
                <select name="posID" class="form-select" required>
                    <option value="">Select Position</option>
                    <?php while ($p = $positions->fetch_assoc()): ?>
                        <option value="<?php echo $p["posID"]; ?>"><?php echo htmlspecialchars($p["posName"]); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="candStat" class="form-select">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-1"><button type="submit" name="add_candidate" class="btn btn-primary w-100">Add</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Candidates List</h5>
        <table class="table table-bordered table-sm">
            <thead>
            <tr>
                <th>ID</th><th>First</th><th>Middle</th><th>Last</th><th>Position</th><th>Status</th><th>Update</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $candidates->fetch_assoc()): ?>
                <tr>
                    <form method="post">
                        <td>
                            <?php echo $row["candID"]; ?>
                            <input type="hidden" name="candID" value="<?php echo $row["candID"]; ?>">
                        </td>
                        <td><input type="text" name="candFName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["candFName"]); ?>"></td>
                        <td><input type="text" name="candMName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["candMName"]); ?>"></td>
                        <td><input type="text" name="candLName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["candLName"]); ?>"></td>
                        <td>
                            <select name="posID" class="form-select form-select-sm">
                                <?php
                                $posList = $conn->query("SELECT posID, posName FROM positions ORDER BY posName ASC");
                                while ($p2 = $posList->fetch_assoc()):
                                ?>
                                    <option value="<?php echo $p2["posID"]; ?>" <?php echo ((int)$row["posID"] === (int)$p2["posID"]) ? "selected" : ""; ?>>
                                        <?php echo htmlspecialchars($p2["posName"]); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </td>
                        <td>
                            <select name="candStat" class="form-select form-select-sm">
                                <option value="Active" <?php echo $row["candStat"] === "Active" ? "selected" : ""; ?>>Active</option>
                                <option value="Inactive" <?php echo $row["candStat"] === "Inactive" ? "selected" : ""; ?>>Inactive</option>
                            </select>
                        </td>
                        <td><button type="submit" name="update_candidate" class="btn btn-sm btn-warning">Save</button></td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>
