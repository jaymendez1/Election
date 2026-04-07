<?php
include "connect.php";
include "includes/header.php";
include "includes/helpers.php";

$positions = $conn->query("SELECT * FROM positions ORDER BY posName ASC");
?>

<h3 class="mb-3">Election Winners</h3>

<?php while ($p = $positions->fetch_assoc()): ?>
    <?php
    $posID = (int)$p["posID"];
    $slots = (int)$p["numOfPositions"];

    $winners = $conn->query("
        SELECT c.candID, c.candFName, c.candMName, c.candLName, COUNT(v.candID) AS voteCount
        FROM candidates c
        LEFT JOIN votes v ON c.candID = v.candID AND v.posID = $posID
        WHERE c.posID = $posID
        GROUP BY c.candID, c.candFName, c.candMName, c.candLName
        ORDER BY voteCount DESC, c.candLName ASC
        LIMIT $slots
    ");
    ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5><?php echo htmlspecialchars($p["posName"]); ?> (<?php echo $slots; ?> winner<?php echo $slots > 1 ? "s" : ""; ?>)</h5>
            <table class="table table-bordered table-sm">
                <thead>
                <tr>
                    <th>Rank</th>
                    <th>Candidate</th>
                    <th>Total Votes</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $rank = 1;
                while ($w = $winners->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $rank; ?></td>
                        <td><?php echo htmlspecialchars(full_name($w["candFName"], $w["candMName"], $w["candLName"])); ?></td>
                        <td><?php echo (int)$w["voteCount"]; ?></td>
                    </tr>
                    <?php $rank++; ?>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endwhile; ?>

<?php include "includes/footer.php"; ?>
