import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
ScrollTrigger.config({ ignoreMobileResize: true });

export function initHeroScrollSequence() {
    const wrapper = document.querySelector('#hero-pin-wrapper');
    const container = document.querySelector('[data-hero-sequence]');
    if (!wrapper || !container) {
        return;
    }

    const canvas = container.querySelector('[data-hero-canvas]');
    const fallbackImg = container.querySelector('[data-hero-fallback]');
    const loadingBadge = container.querySelector('[data-hero-loading]');
    const progressEl = container.querySelector('[data-hero-progress]');
    const errorEl = container.querySelector('[data-hero-error]');
    const degreeEl = container.querySelector('[data-hero-degree]');
    const scrollCueEl = container.querySelector('[data-hero-scroll-cue]');
    const scrubBarEl = container.querySelector('[data-hero-scrub-bar]');

    let config;
    try {
        config = JSON.parse(container.getAttribute('data-hero-sequence') || '{}');
    } catch {
        return;
    }

    const frameCount = Math.max(1, Number(config.frameCount) || 120);
    const baseUrl = String(config.baseUrl || '');
    const prefix = String(config.prefix || 'frame-');
    const extension = String(config.extension || 'webp');

    if (!canvas || !baseUrl) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        canvas.classList.add('hidden');
        if (fallbackImg) {
            fallbackImg.classList.remove('opacity-0');
        }
        if (loadingBadge) {
            loadingBadge.classList.add('hidden');
        }
        if (scrollCueEl) {
            scrollCueEl.classList.add('hidden');
        }
        return;
    }

    const ctx = canvas.getContext('2d', { alpha: false });
    if (!ctx) {
        return;
    }

    const frames = new Array(frameCount).fill(null);
    let currentFrameIndex = 0;
    let currentDegrees = 0;
    let lastRenderedIndex = -1;
    let loadedCount = 0;
    let failedCount = 0;
    let canvasReady = false;

    const frameUrl = (index) => {
        const number = String(index + 1).padStart(3, '0');
        return `${baseUrl}/${prefix}${number}.${extension}`;
    };

    const getHeaderOffset = () => {
        const header = document.querySelector('header');
        return header ? header.offsetHeight : 0;
    };

    const resizeCanvas = () => {
        const rect = container.getBoundingClientRect();
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const targetW = Math.max(1, Math.floor(rect.width * dpr));
        const targetH = Math.max(1, Math.floor(rect.height * dpr));

        if (canvas.width !== targetW || canvas.height !== targetH) {
            canvas.width = targetW;
            canvas.height = targetH;
        }
    };

    const findNearestLoadedFrame = (targetIndex) => {
        if (frames[targetIndex]) {
            return { img: frames[targetIndex], index: targetIndex };
        }
        for (let offset = 1; offset < frameCount; offset++) {
            const forward = targetIndex + offset;
            if (forward < frameCount && frames[forward]) {
                return { img: frames[forward], index: forward };
            }
            const backward = targetIndex - offset;
            if (backward >= 0 && frames[backward]) {
                return { img: frames[backward], index: backward };
            }
        }
        return null;
    };

    const updateHud = (degrees, progress) => {
        if (degreeEl) {
            degreeEl.textContent = `${String(Math.round(degrees)).padStart(3, '0')}°`;
        }
        if (scrubBarEl) {
            const pct = Math.min(100, Math.max(0, Math.round(progress * 100)));
            scrubBarEl.style.width = `${pct}%`;
        }
    };

    const drawFrame = (targetIndex, degrees = currentDegrees) => {
        const found = findNearestLoadedFrame(targetIndex);
        if (!found || !found.img.complete || found.img.naturalWidth === 0) {
            return;
        }

        const { img, index: resolvedIndex } = found;
        const cw = canvas.width;
        const ch = canvas.height;
        const iw = img.naturalWidth;
        const ih = img.naturalHeight;

        const isPortrait = cw < ch;
        const scale = isPortrait
            ? (ch * 0.92) / ih
            : Math.min(cw / iw, ch / ih);
        const drawW = iw * scale;
        const drawH = ih * scale;

        let dx;
        let dy;
        if (isPortrait) {
            dx = Math.round(cw * 0.52 - drawW * 0.685);
            dy = Math.round((ch - drawH) * 0.35);
        } else {
            const baseX = cw / ch > 1.5
                ? (cw - drawW) * 0.80
                : (cw - drawW) * 0.50;
            dx = Math.round(baseX);
            dy = Math.round((ch - drawH) * 0.50);
        }

        ctx.fillStyle = '#09090B';
        ctx.fillRect(0, 0, cw, ch);

        const rad = (degrees * Math.PI) / 180;
        const lightX = dx + drawW * 0.58 + Math.sin(rad) * (drawW * 0.14);
        const lightY = dy + drawH * 0.44 + Math.cos(rad) * (drawH * 0.06);
        const glowRadius = Math.max(drawW, drawH) * 0.55;
        const glow = ctx.createRadialGradient(lightX, lightY, 0, lightX, lightY, glowRadius);
        glow.addColorStop(0, 'rgba(201, 162, 75, 0.14)');
        glow.addColorStop(0.5, 'rgba(201, 162, 75, 0.04)');
        glow.addColorStop(1, 'rgba(9, 9, 11, 0)');
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, cw, ch);

        ctx.drawImage(img, dx, dy, drawW, drawH);

        if (isPortrait) {
            const bottomFade = ctx.createLinearGradient(0, ch * 0.45, 0, ch);
            bottomFade.addColorStop(0, 'rgba(9, 9, 11, 0)');
            bottomFade.addColorStop(0.6, 'rgba(9, 9, 11, 0.65)');
            bottomFade.addColorStop(1, 'rgba(9, 9, 11, 0.92)');
            ctx.fillStyle = bottomFade;
            ctx.fillRect(0, ch * 0.45, cw, ch * 0.55);
        } else {
            const featherEnd = Math.min(cw, dx + drawW * 0.18);
            if (featherEnd > dx) {
                const leftFade = ctx.createLinearGradient(dx, 0, featherEnd, 0);
                leftFade.addColorStop(0, 'rgba(9, 9, 11, 0.95)');
                leftFade.addColorStop(1, 'rgba(9, 9, 11, 0)');
                ctx.fillStyle = leftFade;
                ctx.fillRect(dx, 0, featherEnd - dx, ch);
            }
        }

        lastRenderedIndex = resolvedIndex;

        if (!canvasReady) {
            canvasReady = true;
            canvas.classList.remove('opacity-0');
            if (fallbackImg) {
                fallbackImg.classList.add('opacity-0');
            }
        }
    };

    const updateLoadingUi = () => {
        const pct = Math.min(100, Math.round((loadedCount / frameCount) * 100));
        if (progressEl) {
            progressEl.textContent = `${pct}%`;
        }
        if (loadedCount + failedCount >= frameCount && loadingBadge) {
            loadingBadge.classList.add('opacity-0', 'pointer-events-none');
        }
    };

    const loadSingleFrame = (index) => {
        return new Promise((resolve) => {
            const img = new Image();
            img.decoding = 'async';
            img.onload = () => {
                frames[index] = img;
                loadedCount += 1;
                if (
                    lastRenderedIndex === -1 ||
                    Math.abs(index - currentFrameIndex) <= Math.abs(lastRenderedIndex - currentFrameIndex)
                ) {
                    drawFrame(currentFrameIndex, currentDegrees);
                }
                updateLoadingUi();
                resolve(true);
            };
            img.onerror = () => {
                failedCount += 1;
                if (index === 0 && errorEl) {
                    errorEl.classList.remove('hidden');
                }
                updateLoadingUi();
                resolve(false);
            };
            img.src = frameUrl(index);
        });
    };

    const progressivePreload = async () => {
        await loadSingleFrame(0);
        ScrollTrigger.refresh();

        const keyframeIndices = [];
        const remainingIndices = [];
        for (let i = 1; i < frameCount; i++) {
            if (i % 6 === 0) {
                keyframeIndices.push(i);
            } else {
                remainingIndices.push(i);
            }
        }

        const queue = [...keyframeIndices, ...remainingIndices];
        const concurrency = 6;

        const worker = async () => {
            while (queue.length > 0) {
                const nextIndex = queue.shift();
                if (typeof nextIndex === 'number') {
                    await loadSingleFrame(nextIndex);
                }
            }
        };

        await Promise.all(Array.from({ length: concurrency }, () => worker()));
    };

    resizeCanvas();
    updateHud(0, 0);
    progressivePreload();

    const maxFrame = Math.max(1, frameCount - 1);
    const playhead = { frame: 0 };

    const syncFromPlayhead = () => {
        const clampedFrame = Math.min(maxFrame, Math.max(0, playhead.frame));
        const frameIndex = Math.round(clampedFrame);
        const progress = clampedFrame / maxFrame;
        const degrees = Math.round(progress * 360);

        currentFrameIndex = frameIndex;
        currentDegrees = degrees;

        if (frameIndex !== lastRenderedIndex) {
            drawFrame(frameIndex, degrees);
        }
        updateHud(degrees, progress);
    };

    gsap.to(playhead, {
        frame: maxFrame,
        ease: 'none',
        onUpdate: syncFromPlayhead,
        scrollTrigger: {
            trigger: wrapper,
            start: () => 'top top+=' + getHeaderOffset(),
            end: () => (window.innerWidth < 768 ? '+=650' : '+=1000'),
            pin: true,
            pinSpacing: true,
            scrub: 0.25,
            anticipatePin: 1,
            invalidateOnRefresh: true,
            onRefresh: (self) => {
                playhead.frame = self.progress * maxFrame;
                syncFromPlayhead();
            },
        },
    });

    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });

    const initialHash = window.location.hash;
    if (initialHash && initialHash !== '#hero') {
        requestAnimationFrame(() => {
            ScrollTrigger.refresh();
            try {
                const target = document.querySelector(initialHash);
                if (target) {
                    const top = target.getBoundingClientRect().top + window.scrollY - getHeaderOffset();
                    window.scrollTo({ top: Math.max(0, top), behavior: 'auto' });
                }
            } catch {
                // Invalid CSS selector in hash
            }
        });
    }

    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            resizeCanvas();
            drawFrame(currentFrameIndex, currentDegrees);
            ScrollTrigger.refresh();
        }, 120);
    });
}
