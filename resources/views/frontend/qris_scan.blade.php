<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>QRIS Scan - Pizza Hut</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html, body {
            width: 100%;
            height: 100%;
            background-color: #000000;
            overflow: hidden;
            touch-action: manipulation;
        }
        .fullscreen-stage {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #000000;
            cursor: pointer;
        }
        .fullscreen-stage img {
            width: 100vw;
            height: 100dvh;
            object-fit: contain;
            display: block;
            user-select: none;
        }
    </style>
</head>
<body>
    <main class="fullscreen-stage" id="fsStage" title="Ketuk layar untuk mode layar penuh">
        <img src="{{ asset('images/owi.png') }}"
             alt="Tampilan hasil scan QRIS"
             width="550"
             height="550"
             fetchpriority="high">
    </main>
    <script>
        (function () {
            const stage = document.getElementById('fsStage');
            if (!stage) return;
            stage.addEventListener('click', function () {
                const el = document.documentElement;
                if (!document.fullscreenElement && el.requestFullscreen) {
                    el.requestFullscreen().catch(function () {});
                }
            });
        })();
    </script>
</body>
</html>
