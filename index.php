<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geometric Chaos | Random Shape Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --card: rgba(30, 41, 59, 0.7);
            --accent: #38bdf8;
            --text: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            overflow: hidden;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .shape {
            position: absolute;
            opacity: 0.6;
            animation: float 20s infinite linear;
            filter: blur(1px);
        }

        @keyframes float {
            from { transform: translateY(0) rotate(0deg); }
            to { transform: translateY(-1000px) rotate(360deg); }
        }

        .ui-panel {
            position: relative;
            z-index: 10;
            background: var(--card);
            backdrop-filter: blur(12px);
            padding: 2.5rem;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            max-width: 400px;
            width: 90%;
        }

        h1 {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 2rem;
            letter-spacing: -0.025em;
        }

        p {
            color: #94a3b8;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .btn {
            background: var(--accent);
            color: #0c4a6e;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(56, 189, 248, 0.6);
            background: #7dd3fc;
        }

        .btn:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <div id="canvas">
        <?php
        $shapes = ['circle', 'square', 'triangle', 'oval', 'rectangle'];
        
        // Map shapes to their respective environment variables
        $colorMap = [
            'circle'    => getenv('CIRCLE_COLOR') ?: '#38bdf8',
            'square'    => getenv('SQUARE_COLOR') ?: '#818cf8',
            'triangle'  => getenv('TRIANGLE_COLOR') ?: '#c084fc',
            'oval'      => getenv('OVAL_COLOR') ?: '#f472b6',
            'rectangle' => getenv('RECTANGLE_COLOR') ?: '#fb7185'
        ];

        // Special logic for ArgoCD Degraded Demo
        $isDegraded = (getenv('TRIANGLE_COLOR') === 'white');
        
        for ($i = 0; $i < 30; $i++) {
            $type = $shapes[array_rand($shapes)];
            $color = $colorMap[$type];
            $size = rand(40, 150);
            $left = rand(0, 100);
            $top = rand(100, 120); 
            $delay = rand(0, 15);
            $duration = rand(15, 30);
            
            $style = "left: {$left}%; top: {$top}%; width: {$size}px; height: {$size}px; animation-delay: {$delay}s; animation-duration: {$duration}s; ";
            
            if ($type === 'circle') {
                $style .= "background-color: $color; border-radius: 50%;";
            } elseif ($type === 'oval') {
                $style .= "background-color: $color; border-radius: 50%; width: ".($size*1.5)."px;";
            } elseif ($type === 'square') {
                $style .= "background-color: $color;";
            } elseif ($type === 'rectangle') {
                $style .= "background-color: $color; width: ".($size*1.8)."px;";
            } elseif ($type === 'triangle') {
                $style .= "width: 0; height: 0; border-left: ".($size/2)."px solid transparent; border-right: ".($size/2)."px solid transparent; border-bottom: ".$size."px solid $color; background-color: transparent;";
            }

            echo "<div class='shape' style='$style'></div>";
        }
        ?>
    </div>

    <div class="ui-panel">
        <h1>Geometric Chaos</h1>
        <p>A procedural background generation experiment.</p>
        <?php if ($isDegraded): ?>
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; padding: 0.5rem; border-radius: 8px; margin-bottom: 1rem; color: #fca5a5;">
                ⚠️ DEGRADED MODE: White Triangles Detected
            </div>
        <?php endif; ?>
        <form method="post">
            <button type="submit" class="btn">Shuffle Shapes</button>
        </form>
    </div>

</body>
</html>
