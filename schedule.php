<?php 
$pageTitle = "Schedule";
include 'includes/header.php'; 

$upcoming = $pdo->query("
    SELECT m.*, t1.class_name AS team1, t2.class_name AS team2
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.match_date > NOW()
    ORDER BY m.match_date ASC
")->fetchAll();

$past = $pdo->query("
    SELECT m.*, t1.class_name AS team1, t2.class_name AS team2
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.match_date <= NOW()
    ORDER BY m.match_date DESC
")->fetchAll();
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h2>Match Schedule</h2>
    </div>
    <div class="card-body">
        <h4>Upcoming Matches</h4>
        
        <?php if (count($upcoming) > 0): ?>
            <ul class="list-group mb-4">
                <?php foreach ($upcoming as $m): ?>
                <li class="list-group-item">
                    <?= $m['team1'] ?> vs <?= $m['team2'] ?>
                    <br>
                    <small><?= date('d/m/Y H:i', strtotime($m['match_date'])) ?></small>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="alert alert-info">No upcoming matches</div>
        <?php endif; ?>

        <h4>Past Matches</h4>

        <?php if (count($past) > 0): ?>
            <ul class="list-group">
                <?php foreach ($past as $m): ?>
                <li class="list-group-item">
                    <?= $m['team1'] ?> 
                    <strong><?= $m['team1_goals'] ?></strong> - 
                    <strong><?= $m['team2_goals'] ?></strong> 
                    <?= $m['team2'] ?>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="alert alert-info">No matches yet</div>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>