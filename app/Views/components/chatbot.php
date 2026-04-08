<?php
// Nova — AI Recruitment Assistant Widget v3.0
// 3D Avatar · Cinematic Motion · State-Reactive Animations
// Connects to /api/chatbot/* endpoints
?>
<style>
/* ═══════════════════════════════════════════════════════════
   NOVA CHATBOT v3 — Premium 3D Avatar & Cinematic UI
   Senior Design · Motion Design · Flow Architecture
   ═══════════════════════════════════════════════════════════ */

/* ── CSS Custom Properties ── */
:root {
  --nova-primary: #2563eb;
  --nova-primary-dark: #1d4ed8;
  --nova-primary-deep: #1e3a8a;
  --nova-glow: rgba(37,99,235,0.35);
  --nova-glow-strong: rgba(37,99,235,0.6);
  --nova-surface: #ffffff;
  --nova-surface-dim: #f8fafc;
  --nova-text: #0f172a;
  --nova-text-soft: #64748b;
  --nova-border: rgba(37,99,235,0.08);
  --nova-radius: 24px;
  --nova-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
  --nova-ease: cubic-bezier(0.16, 1, 0.3, 1);
  --nova-smooth: cubic-bezier(0.25, 0.8, 0.25, 1);
}

#chatbot-widget {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 9999;
  font-family: var(--font-body, 'DM Sans'), 'Inter', system-ui, sans-serif;
  -webkit-font-smoothing: antialiased;
}

/* ════════════════════════════════════════════
   3D FLOATING AVATAR — Toggle Button
   ════════════════════════════════════════════ */
#chatbot-toggle {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: linear-gradient(145deg, #2563eb 0%, #1d4ed8 40%, #1e3a8a 100%);
  box-shadow:
    0 0 0 0 rgba(37,99,235,0.4),
    0 8px 32px rgba(37,99,235,0.35),
    0 2px 8px rgba(0,0,0,0.1),
    inset 0 1px 0 rgba(255,255,255,0.15);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  border: 2px solid rgba(255,255,255,0.15);
  color: #fff;
  transition: all 0.5s var(--nova-spring);
  animation: novaFloat 4s ease-in-out infinite, novaPulseRing 3s ease-in-out infinite;
  position: relative;
  overflow: visible;
  padding: 0;
}

/* Floating idle animation */
@keyframes novaFloat {
  0%, 100% { transform: translateY(0); }
  50%      { transform: translateY(-6px); }
}

/* Pulse ring */
@keyframes novaPulseRing {
  0%   { box-shadow: 0 0 0 0 rgba(37,99,235,0.4), 0 8px 32px rgba(37,99,235,0.35), 0 2px 8px rgba(0,0,0,0.1), inset 0 1px 0 rgba(255,255,255,0.15); }
  70%  { box-shadow: 0 0 0 16px rgba(37,99,235,0), 0 8px 32px rgba(37,99,235,0.35), 0 2px 8px rgba(0,0,0,0.1), inset 0 1px 0 rgba(255,255,255,0.15); }
  100% { box-shadow: 0 0 0 0 rgba(37,99,235,0), 0 8px 32px rgba(37,99,235,0.35), 0 2px 8px rgba(0,0,0,0.1), inset 0 1px 0 rgba(255,255,255,0.15); }
}

/* 3D Avatar image inside toggle */
.nova-toggle-avatar {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  object-fit: cover;
  object-position: center 15%;
  transition: transform 0.4s var(--nova-spring);
  filter: drop-shadow(0 2px 8px rgba(0,0,0,0.2));
  pointer-events: none;
}

#chatbot-toggle:hover {
  transform: translateY(-8px) scale(1.1);
  box-shadow:
    0 0 0 0 rgba(37,99,235,0),
    0 16px 48px rgba(37,99,235,0.5),
    0 4px 12px rgba(0,0,0,0.15),
    inset 0 1px 0 rgba(255,255,255,0.2);
  animation: none;
}

#chatbot-toggle:hover .nova-toggle-avatar {
  transform: scale(1.08) rotate(-3deg);
}

/* Orbiting particles around button */
.nova-orbit {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0; left: 0;
  pointer-events: none;
  animation: novaOrbitSpin 12s linear infinite;
}

@keyframes novaOrbitSpin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

.nova-orbit-dot {
  position: absolute;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: rgba(147,197,253,0.7);
  box-shadow: 0 0 8px rgba(147,197,253,0.5);
}

.nova-orbit-dot:nth-child(1) { top: -6px; left: 50%; transform: translateX(-50%); }
.nova-orbit-dot:nth-child(2) { bottom: -6px; left: 50%; transform: translateX(-50%); background: rgba(196,181,253,0.6); }
.nova-orbit-dot:nth-child(3) { left: -6px; top: 50%; transform: translateY(-50%); background: rgba(110,231,183,0.6); }

/* Notification badge */
.nova-badge {
  position: absolute;
  top: -2px;
  right: -2px;
  width: 20px;
  height: 20px;
  background: #ef4444;
  border-radius: 50%;
  border: 2.5px solid #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: 700;
  color: #fff;
  animation: novaBadgePop 0.4s var(--nova-spring);
  box-shadow: 0 2px 8px rgba(239,68,68,0.4);
}

@keyframes novaBadgePop {
  from { transform: scale(0); }
  to   { transform: scale(1); }
}

/* ════════════════════════════════════════════
   CHAT WINDOW — Glassmorphic Container
   ════════════════════════════════════════════ */
#chatbot-window {
  position: absolute;
  bottom: 88px;
  right: 0;
  width: 400px;
  height: 580px;
  max-height: calc(100vh - 128px);
  background: rgba(255,255,255,0.97);
  backdrop-filter: blur(24px) saturate(180%);
  -webkit-backdrop-filter: blur(24px) saturate(180%);
  border: 1px solid rgba(37,99,235,0.08);
  border-radius: var(--nova-radius);
  box-shadow:
    0 32px 80px rgba(15,23,42,0.16),
    0 0 0 1px rgba(37,99,235,0.04),
    0 0 40px rgba(37,99,235,0.05);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  opacity: 0;
  pointer-events: none;
  transform: translateY(32px) scale(0.88) rotateX(4deg);
  transition:
    opacity 0.5s var(--nova-ease),
    transform 0.6s var(--nova-spring);
  transform-origin: bottom right;
  perspective: 800px;
}

#chatbot-window.open {
  opacity: 1;
  pointer-events: auto;
  transform: translateY(0) scale(1) rotateX(0);
}

/* ── Header with 3D Avatar ── */
.cb-header {
  padding: 0;
  background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 40%, #2563eb 80%, #3b82f6 100%);
  color: #fff;
  position: relative;
  overflow: hidden;
  min-height: 80px;
}

/* Animated mesh gradient overlay */
.cb-header::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse at 20% 50%, rgba(99,102,241,0.3) 0%, transparent 60%),
    radial-gradient(ellipse at 80% 20%, rgba(56,189,248,0.2) 0%, transparent 50%),
    radial-gradient(ellipse at 50% 80%, rgba(168,85,247,0.15) 0%, transparent 50%);
  animation: novaHeaderShift 8s ease-in-out infinite alternate;
}

@keyframes novaHeaderShift {
  0%   { opacity: 0.6; }
  100% { opacity: 1; }
}

/* Floating particles in header */
.cb-header::after {
  content: '';
  position: absolute;
  width: 120px;
  height: 120px;
  top: -30px;
  right: -20px;
  background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
  border-radius: 50%;
  animation: novaHeaderOrb 6s ease-in-out infinite alternate;
}

@keyframes novaHeaderOrb {
  0%   { transform: translate(0, 0) scale(1); }
  100% { transform: translate(-20px, 10px) scale(1.3); }
}

.cb-header-content {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 18px 14px;
}

.cb-header-info {
  display: flex;
  align-items: center;
  gap: 14px;
}

/* 3D Avatar in Header */
.cb-avatar-wrap {
  position: relative;
  width: 48px;
  height: 48px;
  flex-shrink: 0;
}

.cb-avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  object-fit: cover;
  object-position: center 15%;
  border: 2.5px solid rgba(255,255,255,0.25);
  box-shadow:
    0 0 16px rgba(147,197,253,0.3),
    0 4px 12px rgba(0,0,0,0.15);
  transition: transform 0.4s var(--nova-spring);
  animation: novaAvatarBreathe 4s ease-in-out infinite;
}

@keyframes novaAvatarBreathe {
  0%, 100% { transform: scale(1); }
  50%      { transform: scale(1.03); }
}

/* Glowing ring around avatar */
.cb-avatar-ring {
  position: absolute;
  inset: -3px;
  border-radius: 50%;
  border: 2px solid transparent;
  background: conic-gradient(from 0deg, rgba(147,197,253,0.6), rgba(167,139,250,0.4), rgba(56,189,248,0.6), rgba(147,197,253,0.6)) border-box;
  mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
  -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
  mask-composite: exclude;
  -webkit-mask-composite: xor;
  animation: novaRingSpin 4s linear infinite;
}

@keyframes novaRingSpin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

/* Status indicator on avatar */
.cb-avatar-status {
  position: absolute;
  bottom: 1px;
  right: 1px;
  width: 12px;
  height: 12px;
  background: #22c55e;
  border-radius: 50%;
  border: 2.5px solid #1d4ed8;
  box-shadow: 0 0 8px rgba(34,197,94,0.5);
  z-index: 3;
}

.cb-avatar-status.thinking {
  background: #fbbf24;
  animation: novaThinkingPulse 0.8s ease-in-out infinite;
  box-shadow: 0 0 8px rgba(251,191,36,0.5);
}

@keyframes novaThinkingPulse {
  0%, 100% { opacity: 1; }
  50%      { opacity: 0.4; }
}

.cb-header-text {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.cb-title {
  font-weight: 800;
  font-size: 16px;
  line-height: 1.2;
  letter-spacing: -0.02em;
  text-shadow: 0 1px 3px rgba(0,0,0,0.15);
}

.cb-status {
  font-size: 11px;
  opacity: 0.85;
  display: flex;
  align-items: center;
  gap: 5px;
  font-weight: 400;
}

.cb-close {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255,255,255,0.1);
  color: rgba(255,255,255,0.8);
  font-size: 16px;
  line-height: 1;
  cursor: pointer;
  transition: all 0.25s var(--nova-smooth);
  padding: 8px 10px;
  border-radius: 10px;
}

.cb-close:hover {
  color: #fff;
  background: rgba(255,255,255,0.2);
  transform: scale(1.05);
}

/* ── Progress Bar ── */
.cb-progress {
  height: 3px;
  background: rgba(30,58,138,0.3);
  position: relative;
  overflow: hidden;
}

.cb-progress-bar {
  height: 100%;
  background: linear-gradient(90deg, #22d3ee, #34d399, #a78bfa);
  background-size: 200% 100%;
  animation: novaProgressShine 3s ease-in-out infinite;
  border-radius: 4px;
  transition: width 0.8s var(--nova-ease);
  width: 0%;
}

@keyframes novaProgressShine {
  0%   { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

/* ════════════════════════════════════════════
   MESSAGE BODY
   ════════════════════════════════════════════ */
.cb-body {
  flex: 1;
  padding: 20px 16px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 14px;
  background: linear-gradient(180deg, #f0f4ff 0%, #f8fafc 30%, #ffffff 100%);
  scroll-behavior: smooth;
}

/* Bot message with mini avatar */
.cb-msg-row {
  display: flex;
  gap: 10px;
  align-items: flex-end;
  animation: cbMsgSlide 0.45s var(--nova-ease) forwards;
  opacity: 0;
}

.cb-msg-row.user-row {
  flex-direction: row-reverse;
}

@keyframes cbMsgSlide {
  from { opacity: 0; transform: translateY(16px) scale(0.97); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}

.cb-msg-mini-avatar {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  object-fit: cover;
  object-position: center 15%;
  flex-shrink: 0;
  border: 1.5px solid #dbeafe;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  align-self: flex-end;
  margin-bottom: 2px;
}

.cb-msg {
  max-width: 82%;
  padding: 13px 17px;
  border-radius: 20px;
  font-size: 13.5px;
  line-height: 1.6;
  word-wrap: break-word;
  position: relative;
}

.cb-msg.bot {
  background: var(--nova-surface);
  color: var(--nova-text);
  border-bottom-left-radius: 6px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 4px rgba(15,23,42,0.04), 0 0 0 1px rgba(37,99,235,0.02);
}

.cb-msg.bot strong, .cb-msg.bot b {
  color: var(--nova-primary);
  font-weight: 600;
}

.cb-msg.user {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 60%, #1e3a8a 100%);
  color: #fff;
  border-bottom-right-radius: 6px;
  box-shadow: 0 4px 16px rgba(37,99,235,0.25), 0 1px 3px rgba(0,0,0,0.1);
}

/* ── Typing Indicator ── */
.cb-msg.typing-indicator {
  display: flex;
  gap: 5px;
  padding: 16px 22px;
  align-items: center;
}

.cb-msg.typing-indicator .dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: linear-gradient(135deg, #93c5fd, #a78bfa);
  animation: typingBounce 1.4s infinite ease-in-out;
}

.cb-msg.typing-indicator .dot:nth-child(2) { animation-delay: 0.16s; }
.cb-msg.typing-indicator .dot:nth-child(3) { animation-delay: 0.32s; }

@keyframes typingBounce {
  0%, 80%, 100% { transform: scale(0.5) translateY(0); opacity: 0.3; }
  40%           { transform: scale(1) translateY(-4px); opacity: 1; }
}

/* ── Quick Reply Buttons ── */
.cb-options {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  padding: 6px 0 2px 38px;
  max-width: 100%;
  animation: cbMsgSlide 0.5s var(--nova-ease) forwards;
  animation-delay: 0.12s;
  opacity: 0;
}

.cb-option-btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 9px 16px;
  background: var(--nova-surface);
  border: 1.5px solid #dbeafe;
  border-radius: 24px;
  font-size: 12.5px;
  font-family: inherit;
  color: var(--nova-primary);
  cursor: pointer;
  transition: all 0.3s var(--nova-smooth);
  white-space: nowrap;
  font-weight: 600;
  letter-spacing: -0.01em;
  box-shadow: 0 1px 3px rgba(37,99,235,0.06);
}

.cb-option-btn:hover {
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: #fff;
  border-color: transparent;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(37,99,235,0.3);
}

.cb-option-btn:active {
  transform: translateY(0) scale(0.97);
}

/* ════════════════════════════════════════════
   FOOTER / INPUT
   ════════════════════════════════════════════ */
.cb-footer {
  padding: 14px 16px 16px;
  border-top: 1px solid rgba(226,232,240,0.8);
  display: flex;
  gap: 10px;
  background: var(--nova-surface);
  align-items: center;
}

.cb-input-wrap {
  flex: 1;
  position: relative;
}

.cb-input {
  width: 100%;
  background: #f1f5f9;
  border: 1.5px solid transparent;
  border-radius: 28px;
  padding: 12px 20px;
  font-size: 13.5px;
  font-family: inherit;
  outline: none;
  transition: all 0.25s var(--nova-smooth);
  color: var(--nova-text);
  box-sizing: border-box;
}

.cb-input::placeholder {
  color: #94a3b8;
  font-weight: 400;
}

.cb-input:focus {
  border-color: var(--nova-primary);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
}

.cb-send {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: #fff;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s var(--nova-spring);
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(37,99,235,0.25);
}

.cb-send:hover {
  transform: scale(1.1) rotate(-5deg);
  box-shadow: 0 6px 20px rgba(37,99,235,0.4);
}

.cb-send:active {
  transform: scale(0.92);
}

.cb-send:disabled {
  opacity: 0.35;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

/* ── Scrollbar ── */
.cb-body::-webkit-scrollbar { width: 5px; }
.cb-body::-webkit-scrollbar-track { background: transparent; }
.cb-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.cb-body::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

/* ── Sound wave animation (when "talking") ── */
.cb-soundwave {
  display: flex;
  align-items: center;
  gap: 2px;
  height: 16px;
  margin-left: 6px;
}

.cb-soundwave .bar {
  width: 2.5px;
  background: rgba(255,255,255,0.6);
  border-radius: 2px;
  animation: novaSound 1.2s ease-in-out infinite;
}

.cb-soundwave .bar:nth-child(1) { height: 40%; animation-delay: 0s; }
.cb-soundwave .bar:nth-child(2) { height: 70%; animation-delay: 0.15s; }
.cb-soundwave .bar:nth-child(3) { height: 100%; animation-delay: 0.3s; }
.cb-soundwave .bar:nth-child(4) { height: 60%; animation-delay: 0.45s; }
.cb-soundwave .bar:nth-child(5) { height: 30%; animation-delay: 0.6s; }

@keyframes novaSound {
  0%, 100% { transform: scaleY(0.4); }
  50%      { transform: scaleY(1); }
}

/* ── Responsive ── */
@media (max-width: 480px) {
  #chatbot-window {
    width: calc(100vw - 24px);
    height: calc(100vh - 108px);
    bottom: 84px;
    right: -12px;
    border-radius: 20px;
  }

  #chatbot-toggle {
    width: 64px;
    height: 64px;
  }

  .nova-toggle-avatar {
    width: 56px;
    height: 56px;
  }
}
</style>

<div id="chatbot-widget">
  <!-- Chat Window -->
  <div id="chatbot-window">
    <!-- Header -->
    <div class="cb-header">
      <div class="cb-header-content">
        <div class="cb-header-info">
          <div class="cb-avatar-wrap">
            <div class="cb-avatar-ring"></div>
            <img src="/images/nova-avatar.png" alt="Nova" class="cb-avatar" id="cb-main-avatar">
            <div class="cb-avatar-status" id="cb-avatar-status"></div>
          </div>
          <div class="cb-header-text">
            <div class="cb-title">Nova</div>
            <div class="cb-status" id="cb-status-text">
              <span>Assistante IA · En ligne</span>
              <div class="cb-soundwave" id="cb-soundwave" style="display:none;">
                <span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span>
              </div>
            </div>
          </div>
        </div>
        <button class="cb-close" id="cb-close-btn" aria-label="Fermer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
    </div>
    <div class="cb-progress"><div class="cb-progress-bar" id="cb-progress-bar"></div></div>

    <!-- Messages -->
    <div class="cb-body" id="cb-body"></div>

    <!-- Input -->
    <div class="cb-footer">
      <div class="cb-input-wrap">
        <input type="text" class="cb-input" id="cb-input" placeholder="Écrivez votre message…" autocomplete="off">
      </div>
      <button class="cb-send" id="cb-send-btn" aria-label="Envoyer">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
      </button>
    </div>
  </div>

  <!-- 3D Floating Avatar Toggle -->
  <button id="chatbot-toggle" aria-label="Discuter avec Nova">
    <div class="nova-orbit">
      <span class="nova-orbit-dot"></span>
      <span class="nova-orbit-dot"></span>
      <span class="nova-orbit-dot"></span>
    </div>
    <img src="/images/nova-avatar.png" alt="Nova" class="nova-toggle-avatar">
    <span class="nova-badge" id="nova-badge">1</span>
  </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  /* ─── DOM refs ─── */
  const toggleBtn    = document.getElementById('chatbot-toggle');
  const closeBtn     = document.getElementById('cb-close-btn');
  const chatWin      = document.getElementById('chatbot-window');
  const cbBody       = document.getElementById('cb-body');
  const cbInput      = document.getElementById('cb-input');
  const cbSend       = document.getElementById('cb-send-btn');
  const progressBar  = document.getElementById('cb-progress-bar');
  const avatarStatus = document.getElementById('cb-avatar-status');
  const soundwave    = document.getElementById('cb-soundwave');
  const statusText   = document.getElementById('cb-status-text');
  const novaBadge    = document.getElementById('nova-badge');
  const mainAvatar   = document.getElementById('cb-main-avatar');
  if (!toggleBtn || !chatWin) return;

  const API_BASE    = '/api/chatbot';
  const AVATAR_SRC  = '/images/nova-avatar.png';
  let isOpen        = false;
  let isSending     = false;
  let totalFields   = 22;
  let messageCount  = 0;

  /* ─── State Management ─── */
  function setNovaState(state) {
    // states: 'idle', 'thinking', 'talking'
    if (state === 'thinking') {
      avatarStatus.className = 'cb-avatar-status thinking';
      soundwave.style.display = 'none';
      statusText.querySelector('span').textContent = 'Nova réfléchit…';
      mainAvatar.style.animation = 'none';
    } else if (state === 'talking') {
      avatarStatus.className = 'cb-avatar-status';
      soundwave.style.display = 'flex';
      statusText.querySelector('span').textContent = 'Nova répond';
      mainAvatar.style.animation = 'novaAvatarBreathe 2s ease-in-out infinite';
    } else {
      avatarStatus.className = 'cb-avatar-status';
      soundwave.style.display = 'none';
      statusText.querySelector('span').textContent = 'Assistante IA · En ligne';
      mainAvatar.style.animation = 'novaAvatarBreathe 4s ease-in-out infinite';
    }
  }

  /* ─── Toggle open/close with spring animation ─── */
  function toggleChat() {
    isOpen = !isOpen;
    if (isOpen) {
      chatWin.classList.add('open');
      toggleBtn.style.transform = 'scale(0) rotate(90deg)';
      toggleBtn.style.opacity = '0';
      toggleBtn.style.pointerEvents = 'none';
      if (novaBadge) novaBadge.style.display = 'none';
      setTimeout(() => cbInput.focus(), 400);
      if (cbBody.children.length === 0) {
        loadWelcome();
      }
    } else {
      chatWin.classList.remove('open');
      toggleBtn.style.transform = 'scale(1) rotate(0)';
      toggleBtn.style.opacity = '1';
      toggleBtn.style.pointerEvents = 'auto';
      setNovaState('idle');
    }
  }

  toggleBtn.addEventListener('click', toggleChat);
  closeBtn.addEventListener('click', toggleChat);

  /* ─── Welcome ─── */
  async function loadWelcome() {
    setNovaState('thinking');
    showTyping();
    await delay(600);
    try {
      const res = await fetch(API_BASE + '/welcome');
      const data = await res.json();
      removeTyping();
      setNovaState('talking');
      await typewriterBot(data.text, data.options);
      setNovaState('idle');
    } catch (e) {
      removeTyping();
      setNovaState('idle');
      addBotMessage("Bonjour ! 👋 Je suis **Nova**, votre assistante recrutement. Comment puis-je vous aider ?");
    }
  }

  /* ─── Send ─── */
  async function handleSend(text) {
    const msg = (text || cbInput.value).trim();
    if (!msg || isSending) return;
    isSending = true;
    cbSend.disabled = true;

    addUserMessage(msg);
    cbInput.value = '';
    removeOptions();

    setNovaState('thinking');
    showTyping();

    const thinkDelay = 400 + Math.random() * 600;
    await delay(thinkDelay);

    try {
      const res = await fetch(API_BASE + '/message', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: msg })
      });
      const data = await res.json();
      removeTyping();

      if (data.error) {
        setNovaState('idle');
        addBotMessage('⚠️ ' + data.error);
      } else {
        setNovaState('talking');
        await typewriterBot(data.text, data.options);
        updateProgress(data);
        setNovaState('idle');
      }
    } catch (e) {
      removeTyping();
      setNovaState('idle');
      addBotMessage("Désolé, une erreur est survenue. Veuillez réessayer. 😔");
    }

    isSending = false;
    cbSend.disabled = false;
    cbInput.focus();
  }

  cbSend.addEventListener('click', () => handleSend());
  cbInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      handleSend();
    }
  });

  /* ─── Typewriter effect for bot messages ─── */
  async function typewriterBot(text, options) {
    const row = document.createElement('div');
    row.className = 'cb-msg-row';

    const miniAvatar = document.createElement('img');
    miniAvatar.src = AVATAR_SRC;
    miniAvatar.alt = 'Nova';
    miniAvatar.className = 'cb-msg-mini-avatar';

    const msgEl = document.createElement('div');
    msgEl.className = 'cb-msg bot';

    row.appendChild(miniAvatar);
    row.appendChild(msgEl);
    cbBody.appendChild(row);
    scrollToBottom();

    // Typewriter: reveal text progressively
    const formatted = formatMarkdown(text);
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = formatted;
    const fullText = tempDiv.innerHTML;

    // For shorter messages, do typewriter char-by-char
    // For longer ones, do chunk-by-chunk
    const chars = [...fullText];
    let displayed = '';
    const chunkSize = chars.length > 100 ? 3 : 1;
    const charDelay = chars.length > 200 ? 5 : (chars.length > 100 ? 10 : 18);

    for (let i = 0; i < chars.length; i += chunkSize) {
      displayed += chars.slice(i, i + chunkSize).join('');
      msgEl.innerHTML = displayed;
      scrollToBottom();
      if (i % 10 === 0) await delay(charDelay);
    }

    msgEl.innerHTML = fullText;
    messageCount++;

    // Quick-reply buttons
    if (options && options.length > 0) {
      await delay(150);
      const optDiv = document.createElement('div');
      optDiv.className = 'cb-options';
      options.forEach((opt, i) => {
        const btn = document.createElement('button');
        btn.className = 'cb-option-btn';
        btn.textContent = opt;
        btn.style.animationDelay = (0.08 * i) + 's';
        btn.addEventListener('click', () => handleSend(opt));
        optDiv.appendChild(btn);
      });
      cbBody.appendChild(optDiv);
    }

    scrollToBottom();
  }

  /* ─── User message ─── */
  function addUserMessage(text) {
    const row = document.createElement('div');
    row.className = 'cb-msg-row user-row';

    const msgEl = document.createElement('div');
    msgEl.className = 'cb-msg user';
    msgEl.textContent = text;

    row.appendChild(msgEl);
    cbBody.appendChild(row);
    scrollToBottom();
  }

  /* ─── Simple bot message (no typewriter) ─── */
  function addBotMessage(text, options) {
    const row = document.createElement('div');
    row.className = 'cb-msg-row';

    const miniAvatar = document.createElement('img');
    miniAvatar.src = AVATAR_SRC;
    miniAvatar.alt = 'Nova';
    miniAvatar.className = 'cb-msg-mini-avatar';

    const msgEl = document.createElement('div');
    msgEl.className = 'cb-msg bot';
    msgEl.innerHTML = formatMarkdown(text);

    row.appendChild(miniAvatar);
    row.appendChild(msgEl);
    cbBody.appendChild(row);

    if (options && options.length > 0) {
      const optDiv = document.createElement('div');
      optDiv.className = 'cb-options';
      options.forEach(opt => {
        const btn = document.createElement('button');
        btn.className = 'cb-option-btn';
        btn.textContent = opt;
        btn.addEventListener('click', () => handleSend(opt));
        optDiv.appendChild(btn);
      });
      cbBody.appendChild(optDiv);
    }

    scrollToBottom();
  }

  /* ─── Typing indicator ─── */
  function showTyping() {
    if (document.getElementById('cb-typing')) return;
    const row = document.createElement('div');
    row.className = 'cb-msg-row';
    row.id = 'cb-typing';

    const miniAvatar = document.createElement('img');
    miniAvatar.src = AVATAR_SRC;
    miniAvatar.alt = 'Nova';
    miniAvatar.className = 'cb-msg-mini-avatar';

    const msgEl = document.createElement('div');
    msgEl.className = 'cb-msg bot typing-indicator';
    msgEl.innerHTML = '<span class="dot"></span><span class="dot"></span><span class="dot"></span>';

    row.appendChild(miniAvatar);
    row.appendChild(msgEl);
    cbBody.appendChild(row);
    scrollToBottom();
  }

  function removeTyping() {
    const t = document.getElementById('cb-typing');
    if (t) t.remove();
  }

  function removeOptions() {
    cbBody.querySelectorAll('.cb-options').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(-10px)';
      setTimeout(() => el.remove(), 200);
    });
  }

  /* ─── Progress bar ─── */
  function updateProgress(data) {
    const msgs = cbBody.querySelectorAll('.cb-msg.bot');
    let ticks = 0;
    msgs.forEach(m => {
      const t = m.textContent || '';
      ticks += (t.match(/✓/g) || []).length;
    });
    const pct = Math.min(100, Math.round((ticks / totalFields) * 100));
    if (progressBar) progressBar.style.width = pct + '%';
    if (data.profile && progressBar) progressBar.style.width = '100%';
  }

  /* ─── Markdown formatter ─── */
  function formatMarkdown(text) {
    if (!text) return '';
    return text
      .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
      .replace(/\*(.+?)\*/g, '<em>$1</em>')
      .replace(/\n/g, '<br>');
  }

  /* ─── Utilities ─── */
  function scrollToBottom() {
    requestAnimationFrame(() => {
      cbBody.scrollTo({ top: cbBody.scrollHeight, behavior: 'smooth' });
    });
  }

  function delay(ms) {
    return new Promise(r => setTimeout(r, ms));
  }
});
</script>
