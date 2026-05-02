<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoops Hub | Stat Tracker</title>
    <meta name="description" content="Track your basketball shooting sessions with Hoops Hub.">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <header class="app-header">
            <h1>Hoops <span>Hub</span></h1>
            <p>Your Personal Shooting Tracker</p>
        </header>

        <main class="app-main">
            <!-- Form Section -->
            <section class="form-section glass-panel">
                <h2>Log a Session</h2>
                <form id="stat-form">
                    <div class="input-group">
                        <label for="player-name">Player Name</label>
                        <input type="text" id="player-name" name="player-name" required placeholder="Enter your name">
                    </div>
                    
                    <div class="input-group">
                        <label for="shot-type">Shot Type</label>
                        <select id="shot-type" name="shot-type">
                            <option value="Free Throws">Free Throws</option>
                            <option value="Three Pointers">Three Pointers</option>
                            <option value="Mid-Range">Mid-Range</option>
                            <option value="Layups">Layups</option>
                        </select>
                    </div>

                    <div class="input-row">
                        <div class="input-group half">
                            <label for="shots-made">Shots Made</label>
                            <input type="number" id="shots-made" name="shots-made" min="0" required placeholder="0">
                        </div>
                        <div class="input-group half">
                            <label for="shots-attempted">Attempts</label>
                            <input type="number" id="shots-attempted" name="shots-attempted" min="1" required placeholder="1">
                        </div>
                    </div>

                    <div class="percentage-display">
                        <span id="live-percentage">0%</span>
                        <small>Current Accuracy</small>
                    </div>

                    <button type="submit" id="submit-btn">Save Session</button>
                    <div id="form-message" class="hidden"></div>
                </form>
            </section>

            <!-- Stats Section -->
            <section class="stats-section glass-panel">
                <h2>Recent Sessions</h2>
                <div id="stats-container" class="stats-list">
                    <?php
                    $file = 'stats.json';
                    if (file_exists($file)) {
                        $current_data = file_get_contents($file);
                        $array_data = json_decode($current_data, true);
                        if (!empty($array_data)) {
                            // Reverse to show newest first
                            $array_data = array_reverse($array_data);
                            foreach ($array_data as $stat) {
                                echo '<div class="stat-card">';
                                echo '  <div class="stat-info">';
                                echo '      <h3>' . htmlspecialchars($stat['name']) . '</h3>';
                                echo '      <span class="shot-type-badge">' . htmlspecialchars($stat['type']) . '</span>';
                                echo '      <small class="date">' . htmlspecialchars($stat['date']) . '</small>';
                                echo '  </div>';
                                echo '  <div class="stat-numbers">';
                                echo '      <div class="ratio">' . htmlspecialchars($stat['made']) . '/' . htmlspecialchars($stat['attempted']) . '</div>';
                                echo '      <div class="percent">' . htmlspecialchars($stat['percentage']) . '%</div>';
                                echo '  </div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="no-stats">No sessions logged yet. Be the first!</p>';
                        }
                    } else {
                        echo '<p class="no-stats">No database found.</p>';
                    }
                    ?>
                </div>
            </section>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
