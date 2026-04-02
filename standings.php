<?php 
$pageTitle = "Standings";
include 'includes/header.php'; 
$teams = $pdo->query("SELECT * FROM teams ORDER BY points DESC")->fetchAll();
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h2>Standings</h2>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Team</th>
                    <th>Points</th>
                    <th>Goals For</th>
                    <th>Goals Against</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teams as $index => $team): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($team['class_name']) ?></td>
                    <td><?= $team['points'] ?></td>
                    <td><?= $team['goals_scored'] ?></td>
                    <td><?= $team['goals_conceded'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>