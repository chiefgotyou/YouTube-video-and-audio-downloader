<?php
error_reporting(0);
header("Content-Type: text/html; charset=UTF-8");

//not imp

$ua_list = [
    "Mozilla/5.0 (Linux; Android 13; SM-A146P) AppleWebKit/537.36 Chrome/120.0 Mobile Safari/537.36",
    "Mozilla/5.0 (Linux; Android 12; Redmi Note 10) AppleWebKit/537.36 Chrome/119.0 Mobile Safari/537.36",
    "Mozilla/5.0 (Linux; Android 11; Pixel 5) AppleWebKit/537.36 Chrome/118.0 Mobile Safari/537.36",
    "Mozilla/5.0 (Linux; Android 10; vivo 1906) AppleWebKit/537.36 Chrome/117.0 Mobile Safari/537.36",
    "Mozilla/5.0 (Linux; Android 13; Samsung S23) AppleWebKit/537.36 Chrome/121.0 Mobile Safari/537.36",
    "Mozilla/5.0 (Linux; Android 12; OnePlus 9R) AppleWebKit/537.36 Chrome/120.0 Mobile Safari/537.36",
    "Mozilla/5.0 (Linux; Android 11; Realme RMX3081) AppleWebKit/537.36 Chrome/118.0 Mobile Safari/537.36"
];

function random_headers() {
    global $ua_list;
    return [
        "User-Agent: ".$ua_list[array_rand($ua_list)],
        "Accept: */*",
        "Content-Type: application/json",
        "Origin: https://vidssave.com",
        "Referer: https://vidssave.com/yt"
    ];
}

//shortner

function shorten_url($long_url) {
    if (!$long_url) return null;

    $headers = [
        "User-Agent: Mozilla/5.0 (Linux; Android 10)",
        "Content-Type: application/x-www-form-urlencoded",
        "Referer: https://freelyshrink.com/"
    ];

    $ch = curl_init("https://freelyshrink.com/shorten.php");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(["long_url"=>$long_url]),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30
    ]);

    $res = curl_exec($ch);
    $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);

    if (preg_match("/code=([a-zA-Z0-9]+)/", $final.$res, $m)) {
        return "https://hosturl.link/".$m[1];
    }
    return $long_url;
}

//config

$data = null;
$error = null;

if (isset($_POST['url'])) {

    $payload = json_encode([
        "url" => "/media/parse",
        "data" => [
            "origin" => "source",
            "link" => trim($_POST['url'])
        ],
        "token" => ""
    ]);

    $ch = curl_init("https://vidssave.com/api/proxy");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => random_headers(),
        CURLOPT_TIMEOUT => 30
    ]);

    $res = curl_exec($ch);
    curl_close($ch);

    $json = json_decode($res, true);

    if ($json && $json['status'] == 1) {
        $video = $json['data'];
        $video['thumbnail'] = shorten_url($video['thumbnail']);
        foreach ($video['resources'] as &$r) {
            if ($r['download_url']) {
                $r['download_url'] = shorten_url($r['download_url']);
            }
        }
        $data = $video;
    } else {
        $error = "Failed to fetch video data.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube Video Downloader</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00c6ff;
            --secondary: #0072ff;
            --success: #00ff9d;
            --dark: #0f172a;
            --darker: #0a0f1c;
            --light: #f8fafc;
            --gray: #64748b;
            --card-bg: rgba(15, 23, 42, 0.8);
            --border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, var(--darker), var(--dark));
            min-height: 100vh;
            color: var(--light);
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .logo-icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 8px 20px rgba(0, 198, 255, 0.3);
        }

        .logo-text {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .tagline {
            color: var(--gray);
            font-size: 14px;
            font-weight: 400;
            margin-top: 5px;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .form-group {
            position: relative;
            margin-bottom: 20px;
        }

        .url-input {
            width: 100%;
            padding: 18px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid var(--border);
            border-radius: 14px;
            color: var(--light);
            font-size: 16px;
            font-weight: 400;
            transition: all 0.3s ease;
        }

        .url-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(0, 198, 255, 0.1);
        }

        .url-input::placeholder {
            color: var(--gray);
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 14px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 198, 255, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 30px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            color: var(--gray);
            font-size: 16px;
            font-weight: 500;
        }

        .result-card {
            display: none;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .video-thumbnail {
            width: 100%;
            border-radius: 14px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .video-thumbnail:hover {
            transform: scale(1.02);
        }

        .video-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 25px;
            line-height: 1.4;
            color: var(--light);
        }

        .quality-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .quality-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .quality-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary);
            transform: translateX(5px);
        }

        .quality-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .quality-text {
            font-size: 16px;
            font-weight: 600;
        }

        .format-text {
            font-size: 13px;
            color: var(--gray);
        }

        .download-btn {
            background: var(--success);
            color: #000;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .download-btn:hover {
            background: #00e689;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 157, 0.3);
        }

        .error-message {
            background: rgba(255, 50, 50, 0.1);
            border: 1px solid rgba(255, 50, 50, 0.3);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            margin-top: 20px;
            color: #ff6b6b;
            font-weight: 500;
            display: none;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: var(--gray);
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .card {
                padding: 20px;
            }
            
            .logo-text {
                font-size: 24px;
            }
            
            .url-input, .submit-btn {
                padding: 16px;
            }
        }

       
        <?php if(isset($_POST['url']) && !$data && !$error): ?>
        .loading-spinner { display: block; }
        .result-card, .error-message { display: none; }
        <?php elseif($error): ?>
        .error-message { display: block; }
        .loading-spinner, .result-card { display: none; }
        <?php elseif($data): ?>
        .result-card { display: block; }
        .loading-spinner, .error-message { display: none; }
        <?php endif; ?>
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="logo-text">VidDownloader</div>
            </div>
            <div class="tagline">Download YouTube videos in high quality</div>
        </div>

        <div class="card">
            <form method="post" id="downloadForm">
                <div class="form-group">
                    <input type="url" 
                           name="url" 
                           class="url-input" 
                           placeholder="Paste YouTube link here..."
                           required
                           value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : ''; ?>">
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-download"></i>
                    Fetch Download Links
                </button>
            </form>
        </div>

        <div class="loading-spinner" id="loadingSpinner">
            <div class="spinner"></div>
            <div class="loading-text">Processing your video...</div>
        </div>

        <div class="error-message" id="errorMessage">
            <?php if($error): ?>
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            <?php endif; ?>
        </div>

        <?php if($data): ?>
        <div class="card result-card" id="resultCard">
            <img src="<?php echo htmlspecialchars($data['thumbnail']); ?>" 
                 alt="Video thumbnail" 
                 class="video-thumbnail"
                 onerror="this.src='https://via.placeholder.com/500x280/0f172a/64748b?text=Thumbnail+Not+Available'">
            
            <div class="video-title">
                <?php echo htmlspecialchars($data['title']); ?>
            </div>

            <div class="quality-list">
                <?php foreach($data['resources'] as $r): ?>
                    <?php if($r['download_url']): ?>
                    <div class="quality-item">
                        <div class="quality-info">
                            <div class="quality-text"><?php echo htmlspecialchars($r['quality']); ?></div>
                            <div class="format-text">Format: <?php echo htmlspecialchars($r['format']); ?></div>
                        </div>
                        <a href="<?php echo htmlspecialchars($r['download_url']); ?>" 
                           target="_blank" 
                           class="download-btn">
                            <i class="fas fa-download"></i>
                            Download
                        </a>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="footer">
            <p>Simple & Fast YouTube Video Downloader By Krish 🇮🇳</p>
            <p style="margin-top: 5px; font-size: 12px;">Supports all formats and qualities</p>
        </div>
    </div>

    <script>
        document.getElementById('downloadForm').addEventListener('submit', function() {
            document.getElementById('loadingSpinner').style.display = 'block';
            document.getElementById('resultCard').style.display = 'none';
            document.getElementById('errorMessage').style.display = 'none';
        });

     
        const submitBtn = document.querySelector('.submit-btn');
        if (submitBtn) {
            submitBtn.addEventListener('click', function() {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        }

       
        window.addEventListener('DOMContentLoaded', () => {
            const urlInput = document.querySelector('.url-input');
            if (urlInput && !urlInput.value) {
                urlInput.focus();
            }
        });
    </script>
</body>
</html>