<?php
$host = 'localhost';
$db   = 'enstgram_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     $profile = [
         'display_name' => 'Bzen',
         'username' => '@bzen12333',
         'bio' => 'Welcome to my digital world ✨',
         'profile_pic' => '587309467_17899918503341790_2049375423033823944_n.jpg',
         'posts_count' => 8,
         'followers_count' => 94,
         'following_count' => 142
     ];
     $links = [
         ['platform_name' => 'YouTube', 'url' => '#', 'icon_class' => 'fab fa-youtube', 'color' => '#ff0000'],
         ['platform_name' => 'Discord', 'url' => '#', 'icon_class' => 'fab fa-discord', 'color' => '#5865F2'],
         ['platform_name' => 'Snapchat', 'url' => '#', 'icon_class' => 'fab fa-snapchat', 'color' => '#FFFC00'],
         ['platform_name' => 'Instagram', 'url' => 'https://instagram.com/bzen12333', 'icon_class' => 'fab fa-instagram', 'color' => '#E1306C']
     ];
}

if (isset($pdo)) {
    $stmt = $pdo->query('SELECT * FROM profile_data LIMIT 1');
    $profile = $stmt->fetch();
    $stmt = $pdo->query('SELECT * FROM social_links');
    $links = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $profile['display_name']; ?> | Enstgram</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --insta-gradient: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            --bg-dark: #050505;
            --card-glass: rgba(255, 255, 255, 0.05);
            --text-primary: #ffffff;
            --text-secondary: #a0a0a0;
            --accent-blue: #0095f6;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .bg-glow {
            position: fixed;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle at 50% 50%, #111 0%, #000 100%);
            z-index: -1;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            text-align: center;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-msg {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 40px;
            background: var(--insta-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .profile-section {
            margin-bottom: 30px;
        }

        .story-ring {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            padding: 3px;
            background: var(--insta-gradient);
            border-radius: 50%;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .story-ring:hover {
            transform: scale(1.08);
        }

        .avatar {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #000;
            background: #111;
        }

        .live-badge {
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            background: #ed4956;
            color: white;
            font-size: 9px;
            font-weight: 900;
            padding: 2px 10px;
            border-radius: 4px;
            border: 2px solid #000;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 30px 0;
            background: var(--card-glass);
            padding: 20px;
            border-radius: 20px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .stat-num { font-size: 20px; font-weight: 800; display: block; }
        .stat-label { font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; }

        .links-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .link-card {
            background: var(--card-glass);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 16px;
            border-radius: 16px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .link-card:hover {
            background: rgba(255,255,255,0.12);
            transform: translateX(8px);
            border-color: rgba(255,255,255,0.2);
        }

        .link-card i { font-size: 22px; width: 40px; }

        #story-modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: #000;
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .story-content {
            width: 100%;
            max-width: 400px;
            height: 85vh;
            background: #000;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .story-img { width: 100%; height: 100%; object-fit: cover; }
        .close-story { position: absolute; top: 25px; right: 25px; color: white; font-size: 30px; cursor: pointer; z-index: 1001; }

        footer {
            margin-top: 50px;
            font-size: 11px;
            color: #444;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <div class="bg-glow"></div>

    <div class="container">
        <div class="welcome-msg">Welcome to my digital world</div>

        <div class="profile-section">
            <div class="story-ring" onclick="openStory()">
                <img src="<?php echo $profile['profile_pic']; ?>" alt="Profile" class="avatar">
                <div class="live-badge">STORY</div>
            </div>
            <h2 style="margin-top: 20px; font-size: 26px; font-weight: 800;"><?php echo $profile['display_name']; ?></h2>
            <p style="color: var(--text-secondary); font-size: 15px; margin-top: 5px;"><?php echo $profile['username']; ?></p>
            <p style="margin-top: 15px; font-size: 14px; line-height: 1.6; color: #ddd;"><?php echo $profile['bio']; ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-num"><?php echo $profile['posts_count']; ?></span>
                <span class="stat-label">Posts</span>
            </div>
            <div class="stat-item">
                <span class="stat-num"><?php echo $profile['followers_count']; ?></span>
                <span class="stat-label">Followers</span>
            </div>
            <div class="stat-item">
                <span class="stat-num"><?php echo $profile['following_count']; ?></span>
                <span class="stat-label">Following</span>
            </div>
        </div>

        <div class="links-list">
            <?php foreach ($links as $link): ?>
            <a href="<?php echo $link['url']; ?>" class="link-card">
                <i class="<?php echo $link['icon_class']; ?>"></i> 
                <?php echo $link['platform_name']; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <footer>
            VERIFIED PROFILE &bull; &copy; 2025
        </footer>
    </div>

    <div id="story-modal">
        <span class="close-story" onclick="closeStory()">&times;</span>
        <div class="story-content">
            <img src="<?php echo $profile['profile_pic']; ?>" class="story-img" alt="Story">
        </div>
    </div>

    <script>
        function openStory() {
            document.getElementById('story-modal').style.display = 'flex';
        }

        function closeStory() {
            document.getElementById('story-modal').style.display = 'none';
        }
    </script>
</body>
</html>
