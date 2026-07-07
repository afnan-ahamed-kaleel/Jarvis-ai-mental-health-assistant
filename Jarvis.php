<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jarvis – Dashboard</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: "SF Pro Display", "Segoe UI", Inter, sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      background: radial-gradient(circle at center, #306f9f, #f0f7fc),
        linear-gradient(135deg, #063776, #eef3ff);
      color: #211f3d;
      display: flex;
      overflow-x: hidden;
    }

    .dashboard-layout {
      display: flex;
      width: 100vw;
      height: 100vh;
      overflow: hidden;
    }

    .jarvis-sidebar {
      width: 80px;
      height: 100vh;
      position: sticky;
      top: 0;
      background: rgba(255, 255, 255, 0.3);
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      border-right: 1px solid rgba(255, 255, 255, 0.4);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 24px 12px;
      transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
      z-index: 100;
      box-shadow: 10px 0 35px rgba(0, 0, 0, 0.05);
    }

    .jarvis-sidebar:hover {
      width: 260px;
    }

    .sidebar-brand { display: flex; align-items: center; gap: 16px; padding-left: 10px; margin-bottom: 40px; }
    .brand-img { width: 40px; height: 40px; object-fit: contain; }
    .brand-text { font-size: 1.3rem; font-weight: 700; white-space: nowrap; opacity: 0; transition: opacity 0.2s ease; }
    .jarvis-sidebar:hover .brand-text { opacity: 1; }
    .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 12px; flex: 1; }
    
    .sidebar-menu li a, .logout-btn-nav {
      display: flex; align-items: center; gap: 20px; padding: 14px; border-radius: 16px;
      text-decoration: none; color: #34495e; font-size: 0.95rem; font-weight: 500; transition: all 0.2s ease; white-space: nowrap;
    }
    .sidebar-menu li a .icon, .logout-btn-nav .icon { font-size: 1.4rem; display: inline-block; text-align: center; width: 30px; }
    .menu-text { opacity: 0; transition: opacity 0.2s ease; }
    .jarvis-sidebar:hover .menu-text { opacity: 1; }
    .sidebar-menu li a:hover { background: rgba(255, 255, 255, 0.5); transform: translateX(4px); }
    .sidebar-menu li a.active { background: linear-gradient(135deg, #4da3ff, #2c7be5); color: white; box-shadow: 0 8px 20px rgba(44, 123, 229, 0.3); }

    .logout-btn-nav {
      color: #d63031;
      background: rgba(214, 48, 49, 0.08);
      margin-top: auto;
    }
    .logout-btn-nav:hover { background: #d63031 !important; color: white !important; }

    .main-content-area {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
      height: 100vh;
    }

    .premium-dashboard-panel {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(30px) saturate(170%);
      -webkit-backdrop-filter: blur(30px) saturate(170%);
      border-radius: 32px;
      padding: 35px;
      box-shadow: 0 40px 80px rgba(0, 0, 0, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.4);
      min-height: calc(100vh - 60px);
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .app-header { text-align: left; }
    .app-header h1 { font-size: 2.3rem; letter-spacing: -0.5px; }
    .app-header p { margin-top: 4px; font-size: 1rem; color: rgba(31, 45, 61, 0.65); }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 25px;
      align-items: start;
    }

    .dashboard-left-column, .dashboard-right-column {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    /* Individual Dashboard Component Glass Containers */
    .dashboard-card {
      background: rgba(255, 255, 255, 0.4);
      border-radius: 24px;
      padding: 24px;
      border: 1px solid rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(10px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.02);
      /* Enhanced transformation systems handling both sizing and color blending shifts */
      transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), 
                  box-shadow 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), 
                  border-color 0.3s ease;
    }

    /* Pop-up sizing expansion alongside an external glowing ring appearance aura */
    .dashboard-card:hover {
      transform: scale(1.025) translateY(-4px); 
      border-color: rgb(49, 2, 235); 
      box-shadow: 0 20px 45px rgba(6, 55, 118, 0.1), 
                  0 0 25px rgb(99, 97, 97); 
    }

    .moods {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      margin-top: 15px;
    }

    .mood {
      padding: 18px;
      border-radius: 18px;
      border: none;
      background: rgba(255, 255, 255, 0.55);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .mood:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
    .mood:active { transform: scale(0.98); }

    .happy { background: linear-gradient(135deg, #fff6d8, #ffeaa7); }
    .okay { background: linear-gradient(135deg, #e3ecff, #e9ecef); }
    .sad { background: linear-gradient(135deg, #3d3e42, #d0ddff); color: #fff; }
    .sad-text-fix { color: #211f3d; }
    .stressed { background: linear-gradient(135deg, #ffe3e3, #ffb3b3); }

    .quote-box {
      font-style: italic;
      font-size: 1.1rem;
      line-height: 1.5;
      color: #1e272e;
      min-height: 55px;
    }
    .quote-author {
      text-align: right;
      font-size: 0.85rem;
      font-weight: 600;
      color: #57606f;
      margin-top: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .cursor-blink {
      display: inline-block;
      width: 2px;
      background-color: #2c7be5;
      margin-left: 3px;
      animation: blink 0.8s infinite;
    }
    @keyframes blink { 50% { opacity: 0; } }

    .breathing-wrapper {
      position: relative;
      width: 140px;
      height: 140px;
      margin: 10px auto;
    }
    .progress-ring__circle {
      transition: stroke-dashoffset 0.1s linear;
      transform: rotate(-90deg);
      transform-origin: 50% 50%;
    }
    .breathing-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 1rem;
      font-weight: 700;
      color: #2c7be5;
    }

    .water-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 15px;
      justify-content: center;
    }
    .water-glass {
      font-size: 1.8rem;
      cursor: pointer;
      transition: transform 0.2s, filter 0.2s;
      filter: grayscale(100%) opacity(30%);
    }
    .water-glass.active {
      filter: grayscale(0%) opacity(100%);
      transform: scale(1.25) translateY(-2px);
    }
    .water-glass.next-up {
      filter: grayscale(70%) opacity(65%);
    }

    .emergency-fab {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: #d63031;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.6rem;
      text-decoration: none;
      box-shadow: 0 10px 30px rgba(214, 48, 49, 0.4);
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 999;
    }
    .emergency-fab:hover {
      transform: scale(1.1) rotate(12deg);
      background: #ff7675;
      box-shadow: 0 14px 35px rgba(214, 48, 49, 0.5);
    }

    /* Immersive Core Celebration Overlay Screen Blueprint Layout */
    .celebration-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(10, 25, 47, 0.8);
      backdrop-filter: blur(25px) saturate(180%);
      -webkit-backdrop-filter: blur(25px) saturate(180%);
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .celebration-overlay.show {
      opacity: 1;
      pointer-events: auto;
    }
    .celebration-modal {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 32px;
      text-align: center;
      box-shadow: 0 40px 90px rgba(0,0,0,0.3);
      max-width: 460px;
      width: 90%;
      transform: scale(0.7) translateY(40px);
      transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .celebration-overlay.show .celebration-modal {
      transform: scale(1) translateY(0);
    }
    .celebration-badge {
      font-size: 4.5rem;
      margin-bottom: 15px;
      display: inline-block;
      animation: badgePop 0.8s ease infinite alternate;
    }
    @keyframes badgePop {
      0% { transform: scale(1); }
      100% { transform: scale(1.15) rotate(6deg); }
    }

    @media (max-width: 992px) {
      .dashboard-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>

<body>

  <div class="dashboard-layout">
    <?php include 'sidebar.php'; ?>

    <main class="main-content-area">
      <div class="premium-dashboard-panel">

        <header class="app-header">
          <h1>Hello, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></h1>
          <p>Your AI mental wellness companion</p>
        </header>

        <div class="dashboard-grid">
          
          <div class="dashboard-left-column">
            
            <div class="dashboard-card">
              <h3 style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; color: #57606f; margin-bottom: 12px;">Daily Inspiration</h3>
              <div class="quote-box"><span id="quote-text"></span><span class="cursor-blink">|</span></div>
              <div class="quote-author" id="quote-author"></div>
            </div>

            <div class="dashboard-card">
              <h2 style="font-size: 1.2rem; font-weight: 600;">How are you feeling today?</h2>
              <div class="moods">
                <button class="mood happy" onclick="saveMood('Happy')">😊 Happy</button>
                <button class="mood okay" onclick="saveMood('Okay')">😐 Okay</button>
                <button class="mood sad" onclick="saveMood('Sad')"><span class="sad-text-fix">😞 Sad</span></button>
                <button class="mood stressed" onclick="saveMood('Stressed')">😡 Stressed</button>
              </div>

              <div id="ai-insight-card" style="display: none; margin-top: 20px; padding: 20px; background: rgba(255,255,255,0.5); border-radius: 16px; border: 1px solid rgba(255,255,255,0.6);">
                <h3 style="font-size: 1rem; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">🤖 Jarvis Insight</h3>
                <p id="ai-message" style="font-size: 0.95rem; line-height: 1.5; color: #211f3d;"></p>
                <div id="journal-input-zone" style="margin-top: 12px; display: none;">
                  <input type="text" placeholder="Write one sentence about what's on your mind..." style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid rgba(0,0,0,0.1); background: rgba(255,255,255,0.9); font-size: 0.9rem; outline: none;">
                </div>
              </div>
            </div>

          </div>

          <div class="dashboard-right-column">
            
            <div class="dashboard-card" style="text-align: center;">
              <h3 style="font-size: 1.1rem; margin-bottom: 8px;">60-Second Centering Space</h3>
              <p style="font-size: 0.85rem; color: #57606f; margin-bottom: 12px;">Sync your breath with the ring speed arc</p>
              
              <div class="breathing-wrapper">
                <svg width="140" height="140">
                  <circle stroke="rgba(44, 123, 229, 0.15)" stroke-width="10" fill="transparent" r="60" cx="70" cy="70"/>
                  <circle id="breathing-ring" class="progress-ring__circle" stroke="#2c7be5" stroke-width="10" stroke-linecap="round" fill="transparent" r="60" cx="70" cy="70" stroke-dasharray="376.99" stroke-dashoffset="376.99"/>
                </svg>
                <div id="breathing-text" class="breathing-text">Ready</div>
              </div>

              <button id="breath-btn" onclick="startCircularBreathing()" style="margin-top: 15px; padding: 10px 22px; border: none; background: #211f3d; color: white; border-radius: 12px; cursor: pointer; font-weight: 500; transition: background 0.2s;">
                Start Reset
              </button>
            </div>

            <div class="dashboard-card" style="text-align: center;">
              <h3 style="font-size: 1.1rem;">Hydration Monitor</h3>
              <p style="font-size: 0.85rem; color: #57606f; margin-bottom: 4px;">Target: 8 Glasses Today</p>
              <strong style="font-size: 1.2rem; color: #2c7be5;" id="water-counter">0 / 8 Glasses</strong>
              
              <div class="water-grid">
                <span class="water-glass" id="glass-1" onclick="toggleWater(1)">🥛</span>
                <span class="water-glass" id="glass-2" onclick="toggleWater(2)">🥛</span>
                <span class="water-glass" id="glass-3" onclick="toggleWater(3)">🥛</span>
                <span class="water-glass" id="glass-4" onclick="toggleWater(4)">🥛</span>
                <span class="water-glass" id="glass-5" onclick="toggleWater(5)">🥛</span>
                <span class="water-glass" id="glass-6" onclick="toggleWater(6)">🥛</span>
                <span class="water-glass" id="glass-7" onclick="toggleWater(7)">🥛</span>
                <span class="water-glass" id="glass-8" onclick="toggleWater(8)">🥛</span>
              </div>
            </div>

          </div>

        </div>

      </div>
    </main>
  </div>

  <div id="celebration-overlay" class="celebration-overlay">
    <div class="celebration-modal">
      <span class="celebration-badge" id="celebration-emoji">🎉</span>
      <h2 id="celebration-title" style="font-size: 1.8rem; margin-bottom: 10px; color: #063776;">Magnificent Achievement!</h2>
      <p id="celebration-msg" style="color: #57606f; font-size: 1rem; line-height: 1.6;"></p>
    </div>
  </div>

  <a href="emergency.php" class="emergency-fab" title="Immediate Care Help">🚨</a>
</body>

<script>
    let celebrationTimeout;

    // ===== INITIALIZATION =====
    window.addEventListener('DOMContentLoaded', () => {
      fetchInspirationalQuote();
      initializeWaterTracker();
    });

    // ===== CELEBRATION DISPATCH HOOK ENGINE (With auto-expiry system tracking) =====
    function launchCelebration(emoji, title, textMessage) {
      document.getElementById('celebration-emoji').textContent = emoji;
      document.getElementById('celebration-title').textContent = title;
      document.getElementById('celebration-msg').textContent = textMessage;
      
      const overlay = document.getElementById('celebration-overlay');
      overlay.classList.add('show');

      // Safeguard clearance checking if rapidly repeated
      clearTimeout(celebrationTimeout);

      // Automatically dismiss overlay window after exactly 3 seconds
      celebrationTimeout = setTimeout(() => {
        overlay.classList.remove('show');
      }, 3000);
    }

    // ===== ENGINE 1: Fetch API Quote + Typewriter Loop (Original Logic) =====
    async function fetchInspirationalQuote() {
      const quoteTextEl = document.getElementById('quote-text');
      const quoteAuthorEl = document.getElementById('quote-author');
      
      try {
        const response = await fetch('https://api.allorigins.win/raw?url=https://zenquotes.io/api/random');
        if (!response.ok) throw new Error("Network issue");
        
        const data = await response.json();
        const fullQuote = data[0].q;
        const author = data[0].a;

        let characterIndex = 0;
        quoteTextEl.textContent = ""; 
        
        const typeInterval = setInterval(() => {
          if (characterIndex < fullQuote.length) {
            quoteTextEl.textContent += fullQuote.charAt(characterIndex);
            characterIndex++;
          } else {
            clearInterval(typeInterval);
            quoteAuthorEl.textContent = `— ${author}`;
          }
        }, 40); 
        
      } catch (error) {
        quoteTextEl.textContent = "Your mental health is a priority. Your happiness is an essential factor. Your self-care is a necessity.";
        quoteAuthorEl.textContent = "— Jarvis Support";
      }
    }

    // ===== ENGINE 2: Interactive SVG Stopwatch Ring Core Mechanics =====
    let breathingInProgress = false;

    function startCircularBreathing() {
      if (breathingInProgress) return;
      breathingInProgress = true;

      const ring = document.getElementById('breathing-ring');
      const text = document.getElementById('breathing-text');
      const btn = document.getElementById('breath-btn');
      const circumference = 2 * Math.PI * 60; 
      
      btn.disabled = true;
      btn.style.background = "#747d8c";
      btn.textContent = "Running...";

      let phase = 0; 
      let cycleCount = 0;
      const targetTotalCycles = 3; 

      function runBreathPhase() {
        if (cycleCount >= targetTotalCycles) {
          ring.style.strokeDashoffset = circumference;
          text.textContent = "Done";
          btn.disabled = false;
          btn.style.background = "#211f3d";
          btn.textContent = "Start Reset";
          breathingInProgress = false;

          launchCelebration(
            "🧘‍♂️", 
            "Mind Centered!", 
            "Wonderful job! Your 60-second centering cycle is complete. Your focus is completely anchored."
          );
          return;
        }

        if (phase === 0) {
          text.textContent = "Breathe In";
          animateRingOffset(circumference, 0, 4000, () => { phase = 1; runBreathPhase(); });
        } else if (phase === 1) {
          text.textContent = "Hold";
          setTimeout(() => { phase = 2; runBreathPhase(); }, 4000);
        } else if (phase === 2) {
          text.textContent = "Breathe Out";
          animateRingOffset(0, circumference, 4000, () => { phase = 3; runBreathPhase(); });
        } else if (phase === 3) {
          text.textContent = "Hold";
          setTimeout(() => { 
            phase = 0; 
            cycleCount++; 
            runBreathPhase(); 
          }, 4000);
        }
      }

      runBreathPhase();
    }

    function animateRingOffset(fromOffset, toOffset, duration, callback) {
      const ring = document.getElementById('breathing-ring');
      const startTime = performance.now();

      function step(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const currentOffset = fromOffset + (toOffset - fromOffset) * progress;
        
        ring.style.strokeDashoffset = currentOffset;

        if (progress < 1) {
          requestAnimationFrame(step);
        } else if (callback) {
          callback();
        }
      }
      requestAnimationFrame(step);
    }

    // ===== ENGINE 3: Sequential Hydration Metrics Validation Logic System =====
    let currentWaterCount = 0;

    function initializeWaterTracker() {
      const todayKey = 'jarvis_water_' + new Date().toISOString().slice(0, 10);
      const savedCount = localStorage.getItem(todayKey);
      
      if (savedCount) {
        currentWaterCount = parseInt(savedCount, 10);
      }
      updateWaterUIVisuals();
    }

    function toggleWater(glassId) {
      const todayKey = 'jarvis_water_' + new Date().toISOString().slice(0, 10);
      
      // STRICT SEQUENTIAL STEP-BY-STEP CHECK VALIDATION:
      if (glassId === currentWaterCount + 1) {
        currentWaterCount = glassId; // Step forward increment
        
        if (currentWaterCount === 8) {
          launchCelebration(
            "💧", 
            "Hydration Goal Achieved!", 
            "Amazing! You have completed your 8-glass hydration target today. Keep up this incredible velocity."
          );
          setTimeout(() => {
            currentWaterCount = 0;
            localStorage.setItem(todayKey, currentWaterCount);
            updateWaterUIVisuals();
          }, 3000);
        }
      } else if (glassId === currentWaterCount) {
        currentWaterCount = glassId - 1; // Step backward decrement cleanly
      } else {
        return; // Reject arbitrary selections outside current sequence index boundary
      }

      localStorage.setItem(todayKey, currentWaterCount);
      updateWaterUIVisuals();
    }

    function updateWaterUIVisuals() {
      const counterLabel = document.getElementById('water-counter');
      counterLabel.textContent = `${currentWaterCount} / 8 Glasses`;

      for (let i = 1; i <= 8; i++) {
        const glassEl = document.getElementById(`glass-${i}`);
        if (!glassEl) continue;

        glassEl.classList.remove('active', 'next-up');

        if (i <= currentWaterCount) {
          glassEl.classList.add('active');
        } else if (i === currentWaterCount + 1) {
          glassEl.classList.add('next-up'); // Highlighting eligible sequential target glass
        }
      }
    }

    // ===== ENGINE 4: Contextual Mental Wellness Insights =====
    function saveMood(mood) {
      const card = document.getElementById("ai-insight-card");
      const msg = document.getElementById("ai-message");
      const journalZone = document.getElementById("journal-input-zone");

      card.style.display = "block";

      if (mood === 'Happy') {
        msg.textContent = "That's wonderful to hear! Take a quick moment to identify one thing that made you smile today so you can anchor this positive memory.";
        journalZone.style.display = "none";
      } else if (mood === 'Stressed') {
        msg.textContent = "Take a step back. Your nervous system is processing heavy tracking signals right now. Use the 60-Second Centering Space ring directly to your right to reset.";
        journalZone.style.display = "block";
      } else if (mood === 'Sad') {
        msg.textContent = "It is completely valid to have low-energy days. Be incredibly gentle with yourself. If you are comfortable, use the tracking box below to note what's lingering in your mind.";
        journalZone.style.display = "block";
      } else {
        msg.textContent = "A steady, balanced day is an excellent baseline. Let's maintain this calm momentum.";
        journalZone.style.display = "none";
      }
    }
  </script>
</html>