<?php
include "connect.php";
include "includes/helpers.php";
include "includes/header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_voter"])) {
    $voterID = clean_input($_POST["voterID"]);
    $pass = clean_input($_POST["voterPass"]);
    $f = clean_input($_POST["voterFName"]);
    $m = clean_input($_POST["voterMName"]);
    $l = clean_input($_POST["voterLName"]);
    $stat = clean_input($_POST["voterStat"]);

    if ($voterID !== "" && $pass !== "" && $f !== "" && $l !== "") {
        $stmt = $conn->prepare("INSERT INTO voters (voterID, voterPass, voterFName, voterMName, voterLName, voterStat, voted) VALUES (?, ?, ?, ?, ?, ?, 'N')");
        $stmt->bind_param("ssssss", $voterID, $pass, $f, $m, $l, $stat);
        $stmt->execute();
        $stmt->close();
        $message = "Voter added.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_voter"])) {
    $voterID = clean_input($_POST["voterID"]);
    $pass = clean_input($_POST["voterPass"]);
    $f = clean_input($_POST["voterFName"]);
    $m = clean_input($_POST["voterMName"]);
    $l = clean_input($_POST["voterLName"]);
    $stat = clean_input($_POST["voterStat"]);
    $voted = clean_input($_POST["voted"]);

    $stmt = $conn->prepare("UPDATE voters SET voterPass = ?, voterFName = ?, voterMName = ?, voterLName = ?, voterStat = ?, voted = ? WHERE voterID = ?");
    $stmt->bind_param("sssssss", $pass, $f, $m, $l, $stat, $voted, $voterID);
    $stmt->execute();
    $stmt->close();
    $message = "Voter updated.";
}

$voters = $conn->query("SELECT * FROM voters ORDER BY voterLName, voterFName");
?>

<h3 class="mb-3">Voters Management</h3>
<?php if ($message !== ""): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <h5>Add Voter</h5>
        <form method="post" class="row g-2">
            <div class="col-md-2"><input type="text" name="voterID" class="form-control" placeholder="Voter ID" required></div>
            <div class="col-md-2"><input type="text" name="voterPass" class="form-control" placeholder="Password" required></div>
            <div class="col-md-2"><input type="text" name="voterFName" class="form-control" placeholder="First Name" required></div>
            <div class="col-md-2"><input type="text" name="voterMName" class="form-control" placeholder="Middle Name"></div>
            <div class="col-md-2"><input type="text" name="voterLName" class="form-control" placeholder="Last Name" required></div>
            <div class="col-md-1">
                <select name="voterStat" class="form-select">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-1"><button type="submit" name="add_voter" class="btn btn-primary w-100">Add</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Voters List</h5>
        <table class="table table-bordered table-sm">
            <thead>
            <tr>
                <th>Voter ID</th><th>Password</th><th>First</th><th>Middle</th><th>Last</th><th>Status</th><th>Voted</th><th>Update</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $voters->fetch_assoc()): ?>
                <tr>
                    <form method="post">
                        <td>
                            <?php echo htmlspecialchars($row["voterID"]); ?>
                            <input type="hidden" name="voterID" value="<?php echo htmlspecialchars($row["voterID"]); ?>">
                        </td>
                        <td><input type="text" name="voterPass" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["voterPass"]); ?>"></td>
                        <td><input type="text" name="voterFName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["voterFName"]); ?>"></td>
                        <td><input type="text" name="voterMName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["voterMName"]); ?>"></td>
                        <td><input type="text" name="voterLName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row["voterLName"]); ?>"></td>
                        <td>
                            <select name="voterStat" class="form-select form-select-sm">
                                <option value="Active" <?php echo $row["voterStat"] === "Active" ? "selected" : ""; ?>>Active</option>
                                <option value="Inactive" <?php echo $row["voterStat"] === "Inactive" ? "selected" : ""; ?>>Inactive</option>
                            </select>
                        </td>
                        <td>
                            <select name="voted" class="form-select form-select-sm">
                                <option value="N" <?php echo $row["voted"] === "N" ? "selected" : ""; ?>>N</option>
                                <option value="Y" <?php echo $row["voted"] === "Y" ? "selected" : ""; ?>>Y</option>
                            </select>
                        </td>
                        <td><button type="submit" name="update_voter" class="btn btn-sm btn-warning">Save</button></td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>
