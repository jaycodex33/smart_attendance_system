<?php
/**
 * Face Recognition Live Scanning Terminal View (Kiosk Mode)
 */

?>
<?php
$pageTitle = 'Real-Time Face Scanner';
$pageSubtitle = '';
?>

<style>
/* ==========================================================================
   Face Scanner - Modern Redesign
   ========================================================================== */
.scanner-page {
    min-height: 100vh;
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    display: block;
}

.scanner-header {
    padding: 12px 20px;
    border-bottom: 1px solid var(--border-color);
    background: rgba(15, 23, 42, 0.4);
    backdrop-filter: blur(12px);
    position: sticky;
    top: 80px;
    z-index: 100;
}

.scanner-header h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 8px;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #fff 0%, #a5b4fc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.scanner-header p {
    margin: 0;
    font-size: 15px;
    color: var(--text-secondary);
    font-weight: 400;
}

.scanner-body {
    padding: 20px;
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 24px;
    align-items: stretch;
}

.scanner-main {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.scanner-card,
.scanner-card-modern {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.scanner-sidebar {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Scanner Layout Grid - handled by .scanner-body */
@media (max-width: 1199px) {
    .scanner-body {
        grid-template-columns: 1fr;
        padding: 16px;
        gap: 20px;
    }
    .scanner-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
}
@media (max-width: 767px) {
    .scanner-body {
        padding: 12px;
        gap: 16px;
    }
    .scanner-sidebar {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
}

/* Camera Card */
.scanner-card {
    background: var(--card-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    box-shadow: var(--shadow-md);
    overflow: hidden;
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.scanner-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, var(--accent), var(--info), var(--success));
    opacity: 0.6;
}

/* Viewport */
.scanner-viewport-wrapper {
    position: relative;
    aspect-ratio: 4 / 3;
    background: #000;
    border-radius: 16px;
    overflow: hidden;
    margin: 0 auto;
    max-width: 800px;
    width: 100%;
    border: 3px solid var(--border-color);
    box-shadow: var(--shadow-md);
}

.scanner-viewport {
    width: 100%;
    height: 100%;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.scanner-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scaleX(-1);
}

.scanner-canvas {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 10;
    pointer-events: none;
    transform: scaleX(-1);
}

/* HUD Overlay */
.scanner-hud {
    position: absolute;
    inset: 0;
    z-index: 20;
    pointer-events: none;
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.scanner-hud-status {
    align-self: center;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border-color);
    padding: 12px 20px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #fff;
    max-width: fit-content;
    margin: 0 auto 24px auto;
    box-shadow: var(--shadow-md);
}

.status-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    background: var(--text-muted);
    transition: all 0.3s ease;
}

.status-dot.active {
    background: var(--success);
    box-shadow: 0 0 12px var(--success);
    animation: statusPulse 1.5s ease-in-out infinite;
}

.scanner-hud-guides {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 68%; height: 68%;
    border: 1.5px dashed rgba(99, 102, 241, 0.25);
    border-radius: 50%;
    box-shadow: inset 0 0 60px rgba(99, 102, 241, 0.06);
    animation: rotateSlow 40s linear infinite;
}

.scanner-corners {
    position: absolute;
    inset: 16px;
    pointer-events: none;
    z-index: 19;
}

.scanner-corners .corner {
    position: absolute;
    width: 36px; height: 36px;
    border: 3px solid var(--accent);
    opacity: 0.7;
    filter: drop-shadow(0 0 8px var(--accent-glow));
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.scanner-corners .corner.tl { top: 0; left: 0; border-right: 0; border-bottom: 0; border-top-left-radius: 12px; }
.scanner-corners .corner.tr { top: 0; right: 0; border-left: 0; border-bottom: 0; border-top-right-radius: 12px; }
.scanner-corners .corner.bl { bottom: 0; left: 0; border-top: 0; border-right: 0; border-bottom-left-radius: 12px; }
.scanner-corners .corner.br { bottom: 0; right: 0; border-top: 0; border-left: 0; border-bottom-right-radius: 12px; }

.scanner-viewport.scanning .scanner-corners .corner {
    opacity: 1;
    animation: bracketPulse 1.8s ease-in-out infinite;
}
.scanner-viewport.scanning .scanner-corners .corner.tl { animation-delay: 0s; }
.scanner-viewport.scanning .scanner-corners .corner.tr { animation-delay: 0.2s; }
.scanner-viewport.scanning .scanner-corners .corner.bl { animation-delay: 0.4s; }
.scanner-viewport.scanning .scanner-corners .corner.br { animation-delay: 0.6s; }

.scanner-scan-line {
    position: absolute;
    left: 12%; right: 12%; height: 3px;
    background: linear-gradient(90deg, transparent, var(--accent), #fff, var(--accent), transparent);
    background-size: 200% 100%;
    border-radius: 2px;
    filter: drop-shadow(0 0 6px var(--accent-glow));
    opacity: 0;
    animation: scanLineMove 2.5s linear infinite, shimmer 1.2s linear infinite;
}

.scanner-viewport.scanning .scanner-scan-line {
    opacity: 1;
}

.scanner-viewport.scanning {
    border-color: var(--accent);
    box-shadow: 0 0 31.25px var(--accent-glow);
}

.scanner-viewport.scanning .scanner-hud-guides {
    border-color: rgba(99, 102, 241, 0.55);
    box-shadow: inset 0 0 50px rgba(99, 102, 241, 0.18), 0 0 31.25px var(--accent-glow);
}

.scanner-viewport.scanning .scanner-hud-status {
    border-color: var(--success);
    box-shadow: 0 0 15px rgba(16, 185, 129, 0.2);
}

/* Success / Duplicate Flash */
.scanner-viewport.scan-success::after,
.scanner-viewport.scan-duplicate::after {
    content: "";
    position: absolute;
    inset: 10px;
    border-radius: 14px;
    border: 3px solid currentColor;
    pointer-events: none;
    animation: successRing 0.7s ease-out forwards;
}
.scanner-viewport.scan-success { color: var(--success); border-color: var(--success); box-shadow: 0 0 37.5px var(--success-glow); }
.scanner-viewport.scan-duplicate { color: var(--warning); border-color: var(--warning); box-shadow: 0 0 37.5px rgba(245, 158, 11, 0.4); }

@keyframes successRing {
    0% { opacity: 0.9; transform: scale(0.96); }
    100% { opacity: 0; transform: scale(1.05); }
}

@keyframes statusPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(0.9); }
}

/* Scanner Controls */
.scanner-controls {
    padding: 24px;
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    background: linear-gradient(180deg, transparent, rgba(0,0,0,0.15));
    border-top: 1px solid var(--border-color);
}

.scanner-controls .btn {
    min-width: 170px;
    padding: 14px 26px;
    font-weight: 600;
    font-size: 15px;
    border-radius: 12px;
    transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.scanner-controls .btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.scanner-controls .btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* Sidebar Cards */
.scanner-sidebar {
    display: flex;
    flex-direction: column;
}

.scanner-card-modern {
    background: var(--card-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.card-header-modern {
    padding: 20px 24px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.card-header-modern .card-icon {
    width: 44px; height: 44px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--accent), #4f46e5);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
}

.card-header-modern h6 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #fff;
    font-family: 'Outfit', sans-serif;
}

.card-header-modern p {
    margin: 2px 0 0;
    font-size: 12px;
    color: var(--text-secondary);
}

/* Verification Card */
.verification-modern {
    text-align: center;
}

.verification-avatar-modern {
    position: relative;
    margin: 24px auto 16px;
    display: inline-block;
}

.verification-avatar-modern img {
    width: 120px; height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--border-color);
    box-shadow: var(--shadow-md);
    background: #000;
}

.verification-pulse-modern {
    position: absolute;
    inset: -6px;
    border-radius: 50%;
    border: 2px solid var(--accent);
    opacity: 0;
    animation: verifyPulse 2s ease-out infinite;
    pointer-events: none;
}

.verification-card.verified .verification-pulse-modern {
    opacity: 1;
}

.hud-name-modern {
    font-size: 26px;
    font-weight: 700;
    color: #fff;
    margin: 12px 0 4px;
    letter-spacing: -0.01em;
    font-family: 'Outfit', sans-serif;
}

.hud-roll-modern {
    font-size: 15px;
    color: var(--text-secondary);
    margin-bottom: 20px;
}

.hud-divider-modern {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--border-color), transparent);
    margin: 0 24px 20px;
}

.hud-details-modern {
    text-align: left;
    padding: 0 24px 24px;
}

.detail-row-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid var(--border-color);
    font-size: 14px;
}

.detail-row-modern:last-child { border-bottom: none; }

.detail-label-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-secondary);
    font-weight: 500;
}

.detail-value-modern {
    color: #fff;
    font-weight: 600;
}

/* Stats Card */
.stats-modern {
    padding: 24px;
}

.stats-modern .stats-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
}

.stat-item-modern {
    text-align: center;
    padding: 16px 10px;
    background: rgba(0,0,0,0.15);
    border-radius: 14px;
    border: 1px solid var(--border-color);
}

.stat-value-modern {
    display: block;
    font-size: 24px;
    font-weight: 700;
    line-height: 1.2;
    color: #fff;
}

.stat-label-modern {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-secondary);
    margin-top: 4px;
}

/* Guide Card */
.guide-modern {
    padding: 24px;
}

.guide-modern .guide-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.guide-modern .guide-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    font-size: 13px;
    color: var(--text-secondary);
    border-bottom: 1px solid var(--border-color);
    transition: color 0.2s ease;
}

.guide-modern .guide-list li:last-child { border-bottom: none; }
.guide-modern .guide-list li:hover { color: #fff; }

.guide-icon-modern {
    width: 20px; height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent);
    flex-shrink: 0;
    font-size: 10px;
}

/* Animations */
@keyframes rotateSlow {
    to { transform: translate(-50%, -50%) rotate(360deg); }
}
@keyframes bracketPulse {
    0%, 100% { opacity: 0.35; }
    50% { opacity: 1; }
}
@keyframes scanLineMove {
    0% { top: 12%; }
    100% { top: 88%; }
}
@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}
@keyframes verifyPulse {
    0% { transform: scale(0.95); opacity: 0.6; }
    70% { transform: scale(1.08); opacity: 0; }
    100% { transform: scale(1.08); opacity: 0; }
}

/* Ensure existing globals don't break */
.status-dot { width: 10px; height: 10px; }
</style>

<div class="container-fluid p-0">
    <div class="scanner-page">
        <div class="scanner-header">
        </div>

        <div class="scanner-body">
            <!-- Camera Viewport Column -->
            <div class="scanner-main">
                    <div class="scanner-card">
                        <div class="scanner-viewport-wrapper">
                            <div class="scanner-viewport">
                                <video id="video" class="scanner-video" autoplay muted playsinline></video>
                                <canvas id="canvas" class="scanner-canvas"></canvas>

                                <div class="scanner-corners" aria-hidden="true">
                                    <span class="corner tl"></span>
                                    <span class="corner tr"></span>
                                    <span class="corner bl"></span>
                                    <span class="corner br"></span>
                                </div>

                                <div class="scanner-hud">
                                    <div class="scanner-hud-status">
                                        <span class="status-dot" id="statusDot"></span>
                                        <span id="scannerStatus">Loading models...</span>
                                    </div>
                                    <div class="scanner-hud-guides"></div>
                                </div>

                                <div class="scanner-scan-line"></div>
                            </div>
                        </div>

                        <div class="scanner-controls">
                            <button class="btn btn-glass btn-glass-primary" id="startCameraBtn" disabled>
                                <i class="fas fa-play me-1"></i> Start Scanner
                            </button>
                            <button class="btn btn-glass btn-glass-danger" id="stopCameraBtn" disabled>
                                <i class="fas fa-stop me-1"></i> Stop Scanner
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Verification HUD Column -->
                <div class="scanner-sidebar">
                    <div class="scanner-card-modern verification-modern" id="studentInfoCard">
                        <div class="card-header-modern">
                            <div class="card-icon"><i class="fas fa-id-card"></i></div>
                            <div>
                                <h6>Student Verification</h6>
                                <p>Identify enrolled student</p>
                            </div>
                        </div>

                        <div class="verification-avatar-modern">
                            <img src="public/uploads/profiles/default.png" alt="Scanned Student Profile" id="hudPhoto" class="rounded-circle border border-secondary p-1 shadow-md">
                            <div class="verification-pulse-modern" id="verificationPulse"></div>
                        </div>

                        <h3 class="hud-name-modern" id="hudName">Waiting...</h3>
                        <p class="hud-roll-modern" id="hudRoll">-</p>
                        <div class="hud-divider-modern"></div>

                        <div class="hud-details-modern">
                            <div class="detail-row-modern">
                                <span class="detail-label-modern"><i class="fas fa-building me-1"></i> Department</span>
                                <span class="detail-value-modern" id="hudDept">-</span>
                            </div>
                            <div class="detail-row-modern">
                                <span class="detail-label-modern"><i class="fas fa-clock me-1"></i> Scan Time</span>
                                <span class="detail-value-modern" id="hudTime">-</span>
                            </div>
                            <div class="detail-row-modern">
                                <span class="detail-label-modern"><i class="fas fa-check-circle me-1"></i> Status</span>
                                <span id="hudStatus" class="badge-glass badge-glass-manual">Unverified</span>
                            </div>
                        </div>
                    </div>

                    </div>
            </div>
    </div>
</div>

<!-- Load Scanner Recognition Controller -->
<script src="public/js/face-recognition.js"></script>
