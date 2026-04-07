<?php
include "connect.php";
include "includes/header.php";
include "includes/helpers.php";

if (!isset($_SESSION["voterID"])) {
    header("Location: voter_login.php");
    exit;
}

$voterID = $_SESSION["voterID"];
$error = "";
$success = "";

$stmt = $conn->prepare("SELECT * FROM voters WHERE voterID = ?");
$stmt->bind_param("s", $voterID);
$stmt->execute();
$voterResult = $stmt->get_result();
$voter = $voterResult->fetch_assoc();
$stmt->close();

if (!$voter || $voter["voterStat"] !== "Active") {
    session_destroy();
    header("Location: voter_login.php");
    exit;
}

if ($voter["voted"] === "Y") {
    $error = "You already voted.";
}

$positions = [];
$posRes = $conn->query("SELECT * FROM positions WHERE posStat = 'Open' ORDER BY posName ASC");
while ($p = $posRes->fetch_assoc()) {
    $positions[] = $p;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $error === "") {
    $conn->begin_transaction();
    try {
        foreach ($positions as $position) {
            $posID = (int)$position["posID"];
            $maxAllowed = (int)$position["numOfPositions"];
            $field = "position_" . $posID;

            $selected = isset($_POST[$field]) ? $_POST[$field] : [];
            if (!is_array($selected)) {
                $selected = [$selected];
            }

            if (count($selected) > $maxAllowed) {
                throw new Exception("Too many selections for " . $position["posName"] . ". Maximum is " . $maxAllowed . ".");
            }

            foreach ($selected as $candID) {
                $candIDInt = (int)$candID;

                $check = $conn->prepare("SELECT candID FROM candidates WHERE candID = ? AND posID = ? AND candStat = 'Active'");
                $check->bind_param("ii", $candIDInt, $posID);
                $check->execute();
                $checkRes = $check->get_result();
                $valid = $checkRes->fetch_assoc();
                $check->close();

                if (!$valid) {
                    throw new Exception("Invalid candidate selected.");
                }

                $insertVote = $conn->prepare("INSERT INTO votes (posID, voterID, candID) VALUES (?, ?, ?)");
                $insertVote->bind_param("isi", $posID, $voterID, $candIDInt);
                $insertVote->execute();
                $insertVote->close();
            }
        }

        $updateVoter = $conn->prepare("UPDATE voters SET voted = 'Y' WHERE voterID = ?");
        $updateVoter->bind_param("s", $voterID);
        $updateVoter->execute();
        $updateVoter->close();

        $conn->commit();
        $success = "Your vote has been submitted.";
    } catch (Exception $e) {
        $conn->rollback();
        $error = $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Voting Page</h4>
        <p><strong>Voter:</strong> <?php echo htmlspecialchars(full_name($voter["voterFName"], $voter["voterMName"], $voter["voterLName"])); ?></p>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success !== ""): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        <?php elseif ($voter["voted"] !== "Y"): ?>
            <form method="post">
                <?php foreach ($positions as $position): ?>
                    <?php
                    $posID = (int)$position["posID"];
                    $maxAllowed = (int)$position["numOfPositions"];
                    $cands = $conn->query("SELECT * FROM candidates WHERE posID = $posID AND candStat = 'Active' ORDER BY candLName, candFName");
                    ?>
                    <div class="border rounded p-3 mb-3 bg-light">
                        <h5><?php echo htmlspecialchars($position["posName"]); ?></h5>
                        <p class="mb-2">Select up to <?php echo $maxAllowed; ?> candidate(s).</p>
                        <?php if ($maxAllowed > 1): ?>
                            <?php while ($c = $cands->fetch_assoc()): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="position_<?php echo $posID; ?>[]" value="<?php echo $c["candID"]; ?>">
                                    <label class="form-check-label"><?php echo htmlspecialchars(full_name($c["candFName"], $c["candMName"], $c["candLName"])); ?></label>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <?php while ($c = $cands->fetch_assoc()): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="position_<?php echo $posID; ?>" value="<?php echo $c["candID"]; ?>">
                                    <label class="form-check-label"><?php echo htmlspecialchars(full_name($c["candFName"], $c["candMName"], $c["candLName"])); ?></label>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary">Submit Vote</button>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>
