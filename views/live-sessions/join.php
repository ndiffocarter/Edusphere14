<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($session['title']) ?> - Edusphere Live</title>
    <script src="https://<?= $jitsiDomain ?>/external_api.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f0f0f;
            color: white;
            height: 100vh;
            overflow: hidden;
        }
        #jitsi-container {
            width: 100%;
            height: 100vh;
        }
        .loading-screen {
            position: fixed;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            z-index: 100;
        }
        .loading-screen.hidden {
            display: none;
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255,255,255,0.1);
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .loading-text {
            margin-top: 20px;
            font-size: 18px;
            color: rgba(255,255,255,0.8);
        }
        .exit-button {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: background 0.3s;
        }
        .exit-button:hover {
            background: rgba(239, 68, 68, 0.8);
        }
    </style>
</head>
<body>
    <div class="loading-screen" id="loading">
        <div class="spinner"></div>
        <p class="loading-text">Connexion à la session...</p>
    </div>

    <button class="exit-button" onclick="leaveSession()">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Quitter
    </button>

    <div id="jitsi-container"></div>

    <script>
        const domain = '<?= $jitsiDomain ?>';
        const options = {
            roomName: '<?= htmlspecialchars($session['room_id']) ?>',
            width: '100%',
            height: '100%',
            parentNode: document.querySelector('#jitsi-container'),
            userInfo: {
                displayName: '<?= htmlspecialchars($_SESSION['user']['full_name'] ?? 'Participant') ?>',
                email: '<?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?>'
            },
            configOverwrite: {
                startWithAudioMuted: true,
                startWithVideoMuted: true,
                prejoinPageEnabled: false,
                disableDeepLinking: true,
                <?php if (!$isProfessor): ?>
                toolbarButtons: [
                    'microphone', 'camera', 'desktop', 'chat',
                    'raisehand', 'tileview', 'fullscreen'
                ],
                <?php endif; ?>
            },
            interfaceConfigOverwrite: {
                SHOW_JITSI_WATERMARK: false,
                SHOW_WATERMARK_FOR_GUESTS: false,
                DEFAULT_BACKGROUND: '#1a1a2e',
                TOOLBAR_BUTTONS: [
                    'microphone', 'camera', 'closedcaptions', 'desktop', 
                    'fullscreen', 'fodeviceselection', 'hangup', 'chat', 
                    'raisehand', 'tileview', 'videoquality', 'filmstrip',
                    <?php if ($isProfessor): ?>
                    'recording', 'mute-everyone', 'security'
                    <?php endif; ?>
                ],
            }
        };

        const api = new JitsiMeetExternalAPI(domain, options);

        api.addEventListener('videoConferenceJoined', () => {
            document.getElementById('loading').classList.add('hidden');
        });

        api.addEventListener('videoConferenceLeft', () => {
            window.location.href = '/live-sessions';
        });

        function leaveSession() {
            api.executeCommand('hangup');
        }

        // Handle page unload
        window.addEventListener('beforeunload', () => {
            api.dispose();
        });
    </script>
</body>
</html>
