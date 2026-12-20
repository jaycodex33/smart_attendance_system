<?php
/**
 * Face Recognition Live Scanning Terminal View (Kiosk Mode)
 */

$pageTitle = 'Real-Time Face Scanner';
$pageSubtitle = '';
?>

<style>
/* ==========================================================================
   Face Scanner - Clean Kiosk Layout
   ========================================================================== */
.content-body {
    padding: 20px 24px;
}

.scanner-page {
    width: 100%;
}

.scanner-body {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 365px;
    gap: 22px;
    align-items: stretch;
}

.scanner-main {
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.scanner-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

@media (max-width: 1199px) {
    .scanner-body {
        grid-template-columns: 1fr;
        gap: 20px;
        align-items: start;
    }
}

@media (max-width: 767px) {
    .content-body {
        padding: 16px;
    }
    .scanner-body {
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
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    flex: 1;
    height: 100%;
    overflow: hidden;
}

/* Viewport */
.scanner-viewport-wrapper {
    position: relative;
    width: 100%;
    max-width: 820px;
    flex: 1;
    min-height: 340px;
    height: clamp(340px, calc(100vh - 330px), 445px);
    margin: 0 auto;
}

@media (max-width: 1199px) {
    .scanner-viewport-wrapper {
        height: auto;
        min-height: 0;
        aspect-ratio: 4 / 3;
        max-width: 100%;
    }
}

.scanner-viewport {
    width: 100%;
    height: 100%;
    max-width: none;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #000;
    border-radius: 16px;
    overflow: hidden;
    border: 2px solid var(--border-color);
    box-shadow: var(--shadow-md);
    animation: none;
}

.scanner-video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scaleX(-1);
}

.scanner-canvas {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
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
    padding: 18px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

.scanner-hud-status {
    align-self: center;
    background: rgba(15, 23, 42, 0.82);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border-color);
    padding: 10px 18px;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    font-weight: 500;
    color: #fff;
    max-width: fit-content;
    margin: 0 auto;
    box-shadow: var(--shadow-sm);
}

.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--text-secondary);
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.status-dot.active {
    background: var(--success);
    box-shadow: 0 0 12px var(--success);
    animation: statusPulse 1.5s ease-in-out infinite;
}

.scanner-corners {
    position: absolute;
    inset: 16px;
    pointer-events: none;
    z-index: 19;
}

.scanner-corners .corner {
    position: absolute;
    width: 32px;
    height: 32px;
    border: 3px solid var(--accent);
    opacity: 0.7;
    filter: drop-shadow(0 0 8px var(--accent-glow));
    transition: opacity 0.3s ease;
}

.scanner-corners .corner.tl { top: 0; left: 0; border-right: 0; border-bottom: 0; border-top-left-radius: 10px; }
.scanner-corners .corner.tr { top: 0; right: 0; border-left: 0; border-bottom: 0; border-top-right-radius: 10px; }
.scanner-corners .corner.bl { bottom: 0; left: 0; border-top: 0; border-right: 0; border-bottom-left-radius: 10px; }
.scanner-corners .corner.br { bottom: 0; right: 0; border-top: 0; border-left: 0; border-bottom-right-radius: 10px; }

.scanner-viewport.scanning .scanner-corners .corner {
    opacity: 1;
    animation: bracketPulse 1.8s ease-in-out infinite;
}
.scanner-viewport.scanning .scanner-corners .corner.tl { animation-delay: 0s; }
.scanner-viewport.scanning .scanner-corners .corner.tr { animation-delay: 0.2s; }
.scanner-viewport.scanning .scanner-corners .corner.bl { animation-delay: 0.4s; }
.scanner-viewport.scanning .scanner-corners .corner.br { animation-delay: 0.6s; }

.scanner-viewport.scanning {
    border-color: var(--accent);
    box-shadow: 0 0 28px var(--accent-glow);
}

.scanner-viewport.scanning .scanner-hud-status {
    border-color: rgba(16, 185, 129, 0.5);
    box-shadow: 0 0 14px rgba(16, 185, 129, 0.2);
}

/* Success / Duplicate Flash */
.scanner-viewport.scan-success::after,
.scanner-viewport.scan-duplicate::after {
    content: "";
    position: absolute;
    inset: 10px;
    border-radius: 12px;
    border: 3px solid currentColor;
    pointer-events: none;
    animation: successRing 0.7s ease-out forwards;
}

.scanner-viewport.scan-success {
    color: var(--success);
    border-color: var(--success);
    box-shadow: 0 0 32px var(--success-glow);
}

.scanner-viewport.scan-duplicate {
    color: var(--warning);
    border-color: var(--warning);
    box-shadow: 0 0 32px rgba(245, 158, 11, 0.35);
}

@keyframes successRing {
    0% { opacity: 0.9; transform: scale(0.96); }
    100% { opacity: 0; transform: scale(1.04); }
}

@keyframes statusPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(0.9); }
}

@keyframes bracketPulse {
    0%, 100% { opacity: 0.4; }
    50% { opacity: 1; }
}

/* Scanner Controls */
.scanner-controls {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.scanner-controls .btn {
    min-width: 160px;
    padding: 11px 22px;
    font-weight: 600;
    font-size: 14px;
    border-radius: 12px;
    transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.scanner-controls .btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.scanner-controls .btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* Sidebar Verification Card */
.scanner-card-modern {
    background: var(--card-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    box-shadow: var(--shadow-md);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
    height: 100%;
}

.verification-profile-center {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px 20px;
    flex: 1;
}

.card-header-modern {
    padding: 16px 20px 8px;
    display: flex;
    align-items: center;
    gap: 14px;
    text-align: left;
}

.card-header-modern .card-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--accent), #4f46e5);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
    flex-shrink: 0;
}

.card-header-modern h6 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: var(--text-primary);
    font-family: 'Outfit', sans-serif;
}

.card-header-modern p {
    margin: 2px 0 0;
    font-size: 12px;
    color: var(--text-secondary);
}

.verification-modern {
    text-align: center;
}

.verification-avatar-modern {
    position: relative;
    margin: 6px auto 12px;
    display: inline-block;
}

.verification-avatar-modern img {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--border-color);
    box-shadow: var(--shadow-md);
    background: var(--bg-secondary);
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

.verification-modern.verified .verification-pulse-modern {
    opacity: 1;
}

@keyframes verifyPulse {
    0% { transform: scale(0.95); opacity: 0.6; }
    70% { transform: scale(1.08); opacity: 0; }
    100% { transform: scale(1.08); opacity: 0; }
}

.hud-name-modern {
    font-size: 22px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 6px 0 4px;
    letter-spacing: -0.01em;
    font-family: 'Outfit', sans-serif;
}

.hud-roll-modern {
    font-size: 13.5px;
    color: var(--text-secondary);
    margin-bottom: 12px;
}

.hud-details-modern {
    text-align: left;
    padding: 6px 22px 18px;
}

.detail-row-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    font-size: 14px;
}

.detail-label-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-secondary);
    font-weight: 500;
}

.detail-value-modern {
    color: var(--text-primary);
    font-weight: 600;
}

[data-theme="light"] .scanner-hud-status {
    background: rgba(255, 255, 255, 0.9);
    color: #0f172a;
}
</style>

<div class="container-fluid p-0">
    <div class="scanner-page">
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
                            </div>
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

                    <div class="verification-profile-center">
                        <div class="verification-avatar-modern">
                            <img
                                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'%3E%3Crect width='120' height='120' rx='60' fill='%231e293b'/%3E%3Ccircle cx='60' cy='46' r='20' fill='%2364748b'/%3E%3Cpath d='M24 106c6-20 22-30 36-30s30 10 36 30' fill='%2364748b'/%3E%3C/svg%3E"
                                alt="Scanned Student Profile"
                                id="hudPhoto"
                                class="rounded-circle shadow-md"
                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 120 120%27%3E%3Crect width=%27120%27 height=%27120%27 rx=%2760%27 fill=%27%231e293b%27/%3E%3Ccircle cx=%2760%27 cy=%2746%27 r=%2720%27 fill=%27%2364748b%27/%3E%3Cpath d=%27M24 106c6-20 22-30 36-30s30 10 36 30%27 fill=%27%2364748b%27/%3E%3C/svg%3E';"
                            >
                            <div class="verification-pulse-modern" id="verificationPulse"></div>
                        </div>

                        <h3 class="hud-name-modern" id="hudName">Waiting...</h3>
                        <p class="hud-roll-modern" id="hudRoll">-</p>
                    </div>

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
