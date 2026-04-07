<?php
include "connect.php";
include "includes/header.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $voterID = trim($_POST["voterID"]);
    $voterPass = trim($_POST["voterPass"]);

    $stmt = $conn->prepare("SELECT * FROM voters WHERE voterID = ? AND voterPass = ?");
    $stmt->bind_param("ss", $voterID, $voterPass);
    $stmt->execute();
    $result = $stmt->get_result();
    $voter = $result->fetch_assoc();
    $stmt->close();

    if (!$voter) {
        $error = "Invalid voter ID or password.";
    } elseif ($voter["voterStat"] !== "Active") {
        $error = "Your account is inactive.";
    } elseif ($voter["voted"] === "Y") {
        $error = "You already voted.";
    } else {
        $_SESSION["voterID"] = $voter["voterID"];
        header("Location: vote.php");
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">Voter Login</h4>
                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Voter ID</label>
                        <input type="text" name="voterID" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="voterPass" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
