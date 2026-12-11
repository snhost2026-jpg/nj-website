/**
 * NJ INTERIORS — Interactions, Navigation, Estimator & Inquiry Components
 */

document.addEventListener('DOMContentLoaded', () => {
    // -1. Architectural Preloader: stays visible until all page images + initial hero frames finish loading
    const preloaderEl = document.getElementById('nj-preloader');
    const preloaderBar = document.getElementById('nj-preloader-bar');
    const preloaderPct = document.getElementById('nj-preloader-pct');

    const preloader = (() => {
        let total = 0;
        let done = 0;
        let finished = false;
        let armed = false;

        const dismiss = () => {
            if (finished) return;
            finished = true;
            if (preloaderBar) preloaderBar.style.transform = 'scaleX(1)';
            if (preloaderPct) preloaderPct.textContent = '100%';
            setTimeout(() => {
                if (preloaderEl) preloaderEl.classList.add('is-done');
                document.documentElement.classList.remove('nj-loading');
            }, 220);
        };

        const render = () => {
            if (finished) return;
            const ratio = total > 0 ? Math.min(done / total, 1) : 1;
            if (preloaderBar) preloaderBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
            if (preloaderPct) preloaderPct.textContent = `${Math.round(ratio * 100)}%`;
            if (armed && done >= total) {
                dismiss();
            }
        };

        const trackDomImages = () => {
            const isDesktop = window.matchMedia('(min-width: 768px)').matches;
            const imgs = Array.from(document.querySelectorAll('img')).filter((img) => {
                const src = img.getAttribute('src');
                if (!src || src.startsWith('data:')) return false;
                // Skip opposite-breakpoint hero poster that is intentionally hidden
                if (img.id === 'scroll-hero-poster-desktop' && !isDesktop) return false;
                if (img.id === 'scroll-hero-poster-mobile' && isDesktop) return false;
                return true;
            });

            imgs.forEach((img) => {
                // Force loading of lazy images so all page images are ready before revealing
                if (img.loading === 'lazy') {
                    img.loading = 'eager';
                }
                total += 1;
                if (img.complete) {
                    done += 1;
                } else {
                    let settled = false;
                    const settle = () => {
                        if (settled) return;
                        settled = true;
                        done += 1;
                        render();
                    };
                    img.addEventListener('load', settle, { once: true });
                    img.addEventListener('error', settle, { once: true });
                }
            });
            render();
        };

        return {
            add(count) {
                total += count;
                render();
            },
            tick() {
                done += 1;
                render();
            },
            arm() {
                trackDomImages();
                armed = true;
                render();
                // Safety fallback so a stalled network request can never lock out the page
                setTimeout(dismiss, 25000);
            }
        };
    })();

    // 0. Responsive Scroll-Transform Hero Walkthrough
    // Desktop (>=768px): 16:9 WebP sequence from 1_aXxm45vO_frames
    // Mobile  (<768px) : 9:16 portrait WebP sequence from mobile-hero-webp
    const scrollContainer = document.getElementById('scroll-transform-hero');
    const scrollCanvas = document.getElementById('scroll-hero-canvas');
    if (scrollContainer && scrollCanvas) {
        const mqDesktop = window.matchMedia('(min-width: 768px)');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const progressBar = document.getElementById('scroll-hero-bar');
        const skipBtn = document.getElementById('scroll-hero-skip-btn');
        const posterDesktop = document.getElementById('scroll-hero-poster-desktop');
        const posterMobile = document.getElementById('scroll-hero-poster-mobile');
        const captions = Array.from(scrollContainer.querySelectorAll('.scroll-hero-caption'));

        const ctx = scrollCanvas.getContext('2d', { alpha: false });
        let activeMode = null;
        let frames = [];
        let loaded = [];
        let totalFrames = 0;
        let currentFrame = 0;
        let targetFrame = 0;
        let lastDrawnFrame = -1;
        let currentProgress = 0;
        let targetProgress = 0;
        let animating = false;
        let lastTimestamp = 0;
        let preloadToken = 0;

        const updateCaptions = (progress) => {
            captions.forEach((el) => {
                const min = parseFloat(el.dataset.min || '0');
                const max = parseFloat(el.dataset.max || '1');
                const active = progress >= min && progress <= max;
                el.classList.toggle('is-active', active);
            });
        };

        const drawCover = (img) => {
            if (!img || !img.complete || !img.naturalWidth) return;
            const cw = scrollCanvas.width;
            const ch = scrollCanvas.height;
            if (!cw || !ch) return;
            const ir = img.naturalWidth / img.naturalHeight;
            const cr = cw / ch;
            let dw, dh, dx, dy;
            if (cr > ir) {
                dw = cw; dh = cw / ir; dx = 0; dy = (ch - dh) / 2;
            } else {
                dw = ch * ir; dh = ch; dx = (cw - dw) / 2; dy = 0;
            }
            ctx.drawImage(img, dx, dy, dw, dh);
        };

        const drawNearest = (idx, force = false) => {
            if (!force && idx === lastDrawnFrame) return;
            let img = frames[idx];
            if (!img || !loaded[idx]) {
                for (let offset = 1; offset < totalFrames; offset++) {
                    if (idx - offset >= 0 && frames[idx - offset] && loaded[idx - offset]) {
                        img = frames[idx - offset];
                        break;
                    }
                    if (idx + offset < totalFrames && frames[idx + offset] && loaded[idx + offset]) {
                        img = frames[idx + offset];
                        break;
                    }
                }
            }
            if (img) {
                drawCover(img);
                lastDrawnFrame = idx;
            }
        };

        const resizeCanvas = () => {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const w = scrollCanvas.clientWidth || window.innerWidth;
            const h = scrollCanvas.clientHeight || window.innerHeight;
            scrollCanvas.width = Math.round(w * dpr);
            scrollCanvas.height = Math.round(h * dpr);
            drawNearest(Math.round(currentFrame), true);
        };

        const stepAnimation = (now) => {
            if (!lastTimestamp) lastTimestamp = now;
            const dt = Math.min((now - lastTimestamp) / 1000, 0.05);
            lastTimestamp = now;

            // Slow, deliberate exponential damping for unhurried architectural motion
            const ease = 1 - Math.exp(-4.2 * dt);
            currentFrame += (targetFrame - currentFrame) * ease;
            currentProgress += (targetProgress - currentProgress) * ease;

            if (progressBar) {
                progressBar.style.transform = `scaleX(${Math.max(0, Math.min(1, currentProgress)).toFixed(4)})`;
            }

            const rounded = Math.round(currentFrame);
            drawNearest(rounded);

            if (Math.abs(targetFrame - currentFrame) < 0.08 && Math.abs(targetProgress - currentProgress) < 0.001) {
                currentFrame = targetFrame;
                currentProgress = targetProgress;
                if (progressBar) {
                    progressBar.style.transform = `scaleX(${currentProgress.toFixed(4)})`;
                }
                drawNearest(Math.round(currentFrame));
                animating = false;
                lastTimestamp = 0;
                return;
            }

            requestAnimationFrame(stepAnimation);
        };

        const updateScroll = () => {
            const rect = scrollContainer.getBoundingClientRect();
            const maxScroll = rect.height - window.innerHeight;
            let progress = 0;
            if (maxScroll > 0) {
                progress = Math.min(Math.max(-rect.top / maxScroll, 0), 1);
            }
            targetProgress = progress;

            updateCaptions(progress);

            if (reduceMotion || totalFrames <= 1) {
                if (progressBar) {
                    progressBar.style.transform = `scaleX(${progress.toFixed(4)})`;
                }
                return;
            }

            targetFrame = Math.min(Math.max(Math.round(progress * (totalFrames - 1)), 0), totalFrames - 1);
            if (typeof syncWindowFrames === 'function') {
                syncWindowFrames(targetFrame);
            }
            if (!animating) {
                animating = true;
                lastTimestamp = 0;
                requestAnimationFrame(stepAnimation);
            }
        };

        let syncWindowFrames = null;

        // Multi-pass priority order for compact sequences
        const buildPriorityQueue = (total, stepList = [32, 12, 4, 2, 1]) => {
            const seen = new Uint8Array(total);
            const order = [];
            const push = (i) => {
                if (i >= 0 && i < total && !seen[i]) {
                    seen[i] = 1;
                    order.push(i);
                }
            };
            push(0);
            push(total - 1);
            for (const step of stepList) {
                for (let i = 0; i < total; i += step) push(i);
            }
            return order;
        };

        const loadSequence = () => {
            const isDesktop = mqDesktop.matches;
            const mode = isDesktop ? 'desktop' : 'mobile';
            if (activeMode === mode) return;
            activeMode = mode;

            if (posterDesktop) posterDesktop.classList.toggle('hidden', !isDesktop);
            if (posterMobile) posterMobile.classList.toggle('hidden', isDesktop);

            if (reduceMotion) return;

            const baseUrl = isDesktop ? scrollCanvas.dataset.desktopBase : scrollCanvas.dataset.mobileBase;
            const version = scrollCanvas.dataset.version || '';
            totalFrames = parseInt((isDesktop ? scrollCanvas.dataset.desktopFrames : scrollCanvas.dataset.mobileFrames) || '0', 10);
            if (!baseUrl || !totalFrames) return;

            const token = ++preloadToken;
            frames = new Array(totalFrames);
            loaded = new Array(totalFrames).fill(false);
            currentFrame = 0;
            targetFrame = 0;
            lastDrawnFrame = -1;

            const isAnchor = (idx) => idx === 0 || idx === totalFrames - 1 || idx % 10 === 0;
            const trackedSet = new Set();
            let initialPreloadActive = true;

            const settlePreloadFrame = (idx) => {
                if (trackedSet.has(idx)) {
                    trackedSet.delete(idx);
                    preloader.tick();
                }
            };

            const loadFrame = (idx) => {
                if (token !== preloadToken || frames[idx]) return;
                const img = new Image();
                const num = String(idx + 1).padStart(3, '0');
                const markReady = () => {
                    if (token !== preloadToken || frames[idx] !== img) return;
                    loaded[idx] = true;
                    settlePreloadFrame(idx);
                    const rounded = Math.round(currentFrame);
                    if (idx === rounded || (lastDrawnFrame === -1 && idx === 0)) {
                        drawNearest(rounded, true);
                    }
                };
                img.onload = () => {
                    if (typeof img.decode === 'function') {
                        img.decode().then(markReady).catch(markReady);
                    } else {
                        markReady();
                    }
                };
                img.onerror = () => {
                    settlePreloadFrame(idx);
                };
                img.src = `${baseUrl}/frame_${num}.webp` + (version ? `?v=${encodeURIComponent(version)}` : '');
                frames[idx] = img;
            };

            if (totalFrames > 300) {
                // Large sequence (e.g. 1,338 frames): pin anchor keyframes across 0-100% + slide a ±90 frame window
                const anchorQueue = buildPriorityQueue(totalFrames, [40, 10]);
                if (initialPreloadActive) {
                    anchorQueue.forEach((idx) => trackedSet.add(idx));
                    preloader.add(anchorQueue.length);
                    initialPreloadActive = false;
                }
                let cursor = 0;
                const loadAnchors = () => {
                    if (token !== preloadToken) return;
                    const end = Math.min(cursor + 12, anchorQueue.length);
                    for (let i = cursor; i < end; i++) loadFrame(anchorQueue[i]);
                    cursor = end;
                    if (cursor < anchorQueue.length) setTimeout(loadAnchors, 45);
                };
                loadAnchors();

                let lastWindowCenter = -999;
                syncWindowFrames = (center) => {
                    if (token !== preloadToken || Math.abs(center - lastWindowCenter) < 12) return;
                    lastWindowCenter = center;
                    const start = Math.max(0, center - 75);
                    const end = Math.min(totalFrames - 1, center + 105);
                    for (let i = start; i <= end; i++) {
                        loadFrame(i);
                    }
                    // Release non-anchor frames far from current scroll position to keep RAM bounded
                    const evictMin = Math.max(0, center - 150);
                    const evictMax = Math.min(totalFrames - 1, center + 150);
                    for (let i = 0; i < totalFrames; i++) {
                        if ((i < evictMin || i > evictMax) && !isAnchor(i) && frames[i]) {
                            frames[i].src = '';
                            frames[i] = null;
                            loaded[i] = false;
                        }
                    }
                };
                syncWindowFrames(0);
            } else {
                syncWindowFrames = null;
                const queue = buildPriorityQueue(totalFrames);
                if (initialPreloadActive) {
                    queue.forEach((idx) => trackedSet.add(idx));
                    preloader.add(queue.length);
                    initialPreloadActive = false;
                }
                let cursor = 0;
                const batchSize = isDesktop ? 12 : 10;
                const loadNextBatch = () => {
                    if (token !== preloadToken) return;
                    const end = Math.min(cursor + batchSize, queue.length);
                    for (let i = cursor; i < end; i++) loadFrame(queue[i]);
                    cursor = end;
                    if (cursor < queue.length) setTimeout(loadNextBatch, 45);
                };
                loadNextBatch();
            }
        };

        resizeCanvas();
        loadSequence();
        updateScroll();

        window.addEventListener('resize', resizeCanvas, { passive: true });
        window.addEventListener('scroll', updateScroll, { passive: true });
        mqDesktop.addEventListener('change', () => {
            loadSequence();
            updateScroll();
        });

        if (skipBtn) {
            skipBtn.addEventListener('click', () => {
                const next = document.getElementById('brand-introduction');
                if (next) next.scrollIntoView({ behavior: 'smooth' });
            });
        }
    }

    // Arm preloader after hero sequence (if any) registers its frame count
    preloader.arm();

    // 1. Scroll-based reveal observer
    // 0b. Project film cards: attach source only near viewport, play muted loop while visible
    const filmVideos = document.querySelectorAll('.film-video');
    if (filmVideos.length && 'IntersectionObserver' in window) {
        const filmReduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const filmObs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const v = entry.target;
                if (entry.isIntersecting) {
                    if (!v.getAttribute('src') && v.dataset.src) {
                        v.setAttribute('src', v.dataset.src);
                        v.preload = 'auto';
                    }
                    if (!filmReduce) v.play().catch(() => {});
                } else if (!v.paused) {
                    v.pause();
                }
            });
        }, { threshold: 0.35, rootMargin: '120px 0px' });
        filmVideos.forEach((v) => filmObs.observe(v));
    }

    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    obs.unobserve(e.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -32px 0px' });
        reveals.forEach((r) => obs.observe(r));
    } else {
        reveals.forEach((r) => r.classList.add('is-visible'));
    }

    // 2. Transparent-to-solid header transition
    // Keep navbar transparent while the scroll-transform hero sequence is still active
    const header = document.querySelector('.site-header');
    if (header) {
        const hasHero = header.dataset.heroTransparent === '1';
        const syncHeader = () => {
            const heroComplete = !scrollContainer
                ? window.scrollY > 48
                : scrollContainer.getBoundingClientRect().bottom <= window.innerHeight;

            if (!hasHero || heroComplete) {
                header.classList.remove('is-transparent');
                header.classList.add('is-solid');
            } else {
                header.classList.add('is-transparent');
                header.classList.remove('is-solid');
            }
        };
        window.addEventListener('scroll', syncHeader, { passive: true });
        window.addEventListener('resize', syncHeader, { passive: true });
        syncHeader();
    }
});

/**
 * Currency formatter for INR
 */
function formatINR(val, compact = false) {
    val = Math.round(Number(val) || 0);
    if (compact) {
        if (val >= 10000000) return '₹' + (val / 10000000).toFixed(2).replace(/\.00$/, '') + ' Cr';
        if (val >= 100000) return '₹' + (val / 100000).toFixed(2).replace(/\.00$/, '') + ' L';
    }
    const isNeg = val < 0;
    val = Math.abs(val).toString();
    if (val.length > 3) {
        const last3 = val.substring(val.length - 3);
        const rest = val.substring(0, val.length - 3);
        val = rest.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + ',' + last3;
    }
    return (isNeg ? '-₹' : '₹') + val;
}

/**
 * Alpine.js Interactive Style Customizer Component
 */
window.heroCustomizer = function(initialPresets = [], defaultRoom = 'Living Lounge') {
    return {
        presets: initialPresets,
        selectedRoom: defaultRoom,
        activePresetId: initialPresets[0]?.id || null,
        lightingMode: initialPresets[0]?.lighting || 'warm',
        comparePos: 50,
        showBeforeAfter: false,
        isSwapping: false,

        init() {
            if (this.presets.length > 0) {
                this.syncActive();
            }
        },

        get currentPreset() {
            const match = this.presets.find((p) => p.id === this.activePresetId);
            if (match) return match;
            return this.presets.find((p) => p.room === this.selectedRoom) || this.presets[0] || {};
        },

        get availableRooms() {
            const set = new Set(this.presets.map((p) => p.room));
            return Array.from(set);
        },

        get presetsForRoom() {
            return this.presets.filter((p) => p.room === this.selectedRoom);
        },

        setRoom(room) {
            this.selectedRoom = room;
            const match = this.presets.find((p) => p.room === room && p.slug === this.currentPreset.slug);
            if (match) {
                this.selectPreset(match.id);
            } else {
                const firstInRoom = this.presets.find((p) => p.room === room);
                if (firstInRoom) this.selectPreset(firstInRoom.id);
            }
        },

        selectPreset(id) {
            if (this.activePresetId === id) return;
            this.isSwapping = true;
            setTimeout(() => {
                this.activePresetId = id;
                const p = this.currentPreset;
                if (p && p.lighting) {
                    this.lightingMode = p.lighting;
                }
                setTimeout(() => {
                    this.isSwapping = false;
                }, 150);
            }, 220);
        },

        setLighting(mode) {
            this.lightingMode = mode;
        },

        toggleBeforeAfter() {
            this.showBeforeAfter = !this.showBeforeAfter;
            if (this.showBeforeAfter) {
                this.comparePos = 50;
            }
        },

        startCompareDrag(e) {
            if (!this.showBeforeAfter) return;
            if (e.target && e.target.closest && e.target.closest('button, a, input:not(.compare-range)')) return;

            const stage = e.currentTarget;
            if (!stage) return;

            const getX = (evt) => {
                if (evt.touches && evt.touches.length > 0) return evt.touches[0].clientX;
                if (evt.changedTouches && evt.changedTouches.length > 0) return evt.changedTouches[0].clientX;
                return evt.clientX;
            };

            const update = (evt) => {
                const rect = stage.getBoundingClientRect();
                const clientX = getX(evt);
                if (clientX === undefined) return;
                const pct = ((clientX - rect.left) / rect.width) * 100;
                this.comparePos = Math.max(0, Math.min(100, Math.round(pct)));
            };

            update(e);

            const onMove = (evt) => {
                if (evt.cancelable) evt.preventDefault();
                update(evt);
            };

            const onEnd = () => {
                window.removeEventListener('pointermove', onMove);
                window.removeEventListener('pointerup', onEnd);
                window.removeEventListener('touchmove', onMove);
                window.removeEventListener('touchend', onEnd);
            };

            window.addEventListener('pointermove', onMove, { passive: false });
            window.addEventListener('pointerup', onEnd, { once: true });
            window.addEventListener('touchmove', onMove, { passive: false });
            window.addEventListener('touchend', onEnd, { once: true });
        },

        syncActive() {
            const p = this.currentPreset;
            if (p) {
                this.activePresetId = p.id;
                this.lightingMode = p.lighting || 'warm';
            }
        },

        openBookModal() {
            const p = this.currentPreset;
            const roomServiceMap = {
                'Modular Kitchen': 'Modular Kitchens',
                'Executive Office': 'Commercial Interior Design',
            };
            window.dispatchEvent(new CustomEvent('open-inquiry-modal', {
                detail: {
                    source: 'Hero Style Customizer',
                    heroStyle: p ? `${p.style} (${p.room})` : '',
                    service: roomServiceMap[p?.room] || 'Residential Interior Design',
                    message: `Hello, I explored the "${p?.style}" aesthetic in the ${p?.room} studio preview and would like to schedule a consultation with NJ Interiors.`
                }
            }));
        }
    };
};

/**
 * Alpine.js Before/After Comparison Slider Component
 */
window.beforeAfterSlider = function(initialPos = 50) {
    return {
        pos: initialPos,
        startDrag(e) {
            if (e.target && e.target.closest && e.target.closest('button, a, input:not(.compare-range)')) return;
            const stage = e.currentTarget;
            if (!stage) return;

            const getX = (evt) => {
                if (evt.touches && evt.touches.length > 0) return evt.touches[0].clientX;
                if (evt.changedTouches && evt.changedTouches.length > 0) return evt.changedTouches[0].clientX;
                return evt.clientX;
            };

            const update = (evt) => {
                const rect = stage.getBoundingClientRect();
                const clientX = getX(evt);
                if (clientX === undefined) return;
                const pct = ((clientX - rect.left) / rect.width) * 100;
                this.pos = Math.max(0, Math.min(100, Math.round(pct)));
            };

            update(e);

            const onMove = (evt) => {
                if (evt.cancelable) evt.preventDefault();
                update(evt);
            };

            const onEnd = () => {
                window.removeEventListener('pointermove', onMove);
                window.removeEventListener('pointerup', onEnd);
                window.removeEventListener('touchmove', onMove);
                window.removeEventListener('touchend', onEnd);
            };

            window.addEventListener('pointermove', onMove, { passive: false });
            window.addEventListener('pointerup', onEnd, { once: true });
            window.addEventListener('touchmove', onMove, { passive: false });
            window.addEventListener('touchend', onEnd, { once: true });
        }
    };
};

/**
 * Alpine.js Estimator Component
 */
window.costEstimator = function(config = {}) {
    return {
        propertyType: '3BHK',
        area: 1400,
        tier: 'Luxury Gold',
        location: '',
        fullName: '',
        phone: '',
        email: '',
        types: config.types || {
            '1BHK': { label: '1 BHK Apartment', area: 550, factor: 1.0 },
            '2BHK': { label: '2 BHK Apartment', area: 950, factor: 1.0 },
            '3BHK': { label: '3 BHK Apartment', area: 1400, factor: 1.04 },
            '4BHK/Villa': { label: '4 BHK / Villa', area: 2400, factor: 1.10 },
            'Commercial Office': { label: 'Commercial Office', area: 1800, factor: 0.92 }
        },
        rates: config.rates || {
            'Essential': 1450,
            'Luxury Gold': 2400,
            'Bespoke Signature': 3800
        },
        breakdownShares: config.breakdown || [
            { label: 'Modular Kitchen & Wardrobes', pct: 34 },
            { label: 'Living, Dining & Loose Furniture', pct: 22 },
            { label: 'False Ceiling & Lighting', pct: 14 },
            { label: 'Wall Finishes, Panelling & Paint', pct: 12 },
            { label: 'Flooring, Décor & Soft Furnishings', pct: 10 },
            { label: 'Design, Supervision & Project Mgmt.', pct: 8 }
        ],
        whatsappNumber: config.whatsappNumber || '',

        init() {
            this.updateDefaultArea();
        },

        updateDefaultArea() {
            if (this.types[this.propertyType]) {
                this.area = this.types[this.propertyType].area;
            }
        },

        get currentRate() {
            return this.rates[this.tier] || this.rates['Luxury Gold'] || 2400;
        },

        get currentFactor() {
            return this.types[this.propertyType]?.factor || 1.0;
        },

        get totalEstimate() {
            return Math.round(this.area * this.currentRate * this.currentFactor);
        },

        get rangeLow() {
            return Math.round(this.totalEstimate * 0.90);
        },

        get rangeHigh() {
            return Math.round(this.totalEstimate * 1.12);
        },

        get formattedRange() {
            return `${formatINR(this.rangeLow, true)} – ${formatINR(this.rangeHigh, true)}`;
        },

        get formattedDetailedRange() {
            return `${formatINR(this.rangeLow)} – ${formatINR(this.rangeHigh)}`;
        },

        get itemizedBreakdown() {
            const tot = this.totalEstimate;
            return this.breakdownShares.map((item) => ({
                label: item.label,
                pct: item.pct,
                amount: Math.round(tot * (item.pct / 100)),
                formatted: formatINR(Math.round(tot * (item.pct / 100)))
            }));
        },

        get hasWhatsapp() {
            return Boolean(this.whatsappNumber && this.whatsappNumber.length >= 10);
        },

        get whatsappForwardUrl() {
            if (!this.hasWhatsapp) return '#';
            const text = [
                'Hello NJ Interiors,',
                '',
                'I calculated an interior investment estimate on your website:',
                `• Property Type: ${this.types[this.propertyType]?.label || this.propertyType}`,
                `• Carpet Area: ${this.area} sq.ft.`,
                `• Finish Tier: ${this.tier} (₹${this.currentRate}/sq.ft.)`,
                `• Indicative Budget: ${this.formattedDetailedRange}`,
                this.location ? `• Location: ${this.location}` : '',
                this.fullName ? `• Name: ${this.fullName}` : '',
                this.phone ? `• Mobile: ${this.phone}` : '',
                '',
                'I would like to schedule a consultation.'
            ].filter(Boolean).join('\n');

            return `https://wa.me/${this.whatsappNumber}?text=${encodeURIComponent(text)}`;
        }
    };
};

/**
 * Alpine.js Global Consultation Modal Controller
 */
window.inquiryModal = function() {
    return {
        open: false,
        source: 'Contact Form',
        service: '',
        heroStyle: '',
        propertyType: '',
        carpetArea: '',
        finishTier: '',
        estimatedBudget: '',
        preferredLocation: '',
        message: '',

        init() {
            window.addEventListener('open-inquiry-modal', (e) => {
                const data = e.detail || {};
                this.source = data.source || 'Contact Form';
                this.service = data.service || '';
                this.heroStyle = data.heroStyle || '';
                this.propertyType = data.propertyType || '';
                this.carpetArea = data.carpetArea || '';
                this.finishTier = data.finishTier || '';
                this.estimatedBudget = data.estimatedBudget || '';
                this.preferredLocation = data.preferredLocation || '';
                this.message = data.message || '';
                this.open = true;
                document.body.style.overflow = 'hidden';
            });
        },

        close() {
            this.open = false;
            document.body.style.overflow = '';
        }
    };
};
