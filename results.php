<?php
include "connect.php";
include "includes/header.php";
include "includes/helpers.php";

$positions = $conn->query("SELECT * FROM positions ORDER BY posName ASC");
?>

<h3 class="mb-3">Election Results</h3>

<?php while ($p = $positions->fetch_assoc()): ?>
    <?php
    $posID = (int)$p["posID"];

    $totalVotesResult = $conn->query("SELECT COUNT(*) AS totalVotes FROM votes WHERE posID = $posID");
    $totalVotesRow = $totalVotesResult->fetch_assoc();
    $totalVotes = (int)$totalVotesRow["totalVotes"];

    $candidateVotes = $conn->query("
        SELECT c.candID, c.candFName, c.candMName, c.candLName, COUNT(v.candID) AS voteCount
        FROM candidates c
        LEFT JOIN votes v ON c.candID = v.candID AND v.posID = $posID
        WHERE c.posID = $posID
        GROUP BY c.candID, c.candFName, c.candMName, c.candLName
        ORDER BY voteCount DESC, c.candLName ASC
    ");
    ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5><?php echo htmlspecialchars($p["posName"]); ?></h5>
            <table class="table table-bordered table-sm">
                <thead>
                <tr>
                    <th>Candidate</th>
                    <th>Total Votes</th>
                    <th>Voting Percentage</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($c = $candidateVotes->fetch_assoc()): ?>
                    <?php
                    $voteCount = (int)$c["voteCount"];
                    $percent = $totalVotes > 0 ? ($voteCount / $totalVotes) * 100 : 0;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars(full_name($c["candFName"], $c["candMName"], $c["candLName"])); ?></td>
                        <td><?php echo $voteCount; ?></td>
                        <td><?php echo number_format($percent, 2); ?>%</td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endwhile; ?>

<?php include "includes/footer.php"; ?>
