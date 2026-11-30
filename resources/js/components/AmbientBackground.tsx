import { useEffect, useRef } from "react";

const CODE_LINES = [
  'const developer = "Yoga Ariyanto";',
  "qc.inspect(weldSeam);",
  "deploy({ responsive: true });",
  "php artisan serve",
  "return premiumExperience;",
  "async function shipFast()",
  "npm run build",
  'git commit -m "ship it"',
  "useEffect(() => sync());",
  "docker compose up -d",
  "inspect.pass(true);",
  "export default App;",
  'const stack = ["Laravel", "React"];',
  "SELECT * FROM projects;",
  "class QCEngineer extends Dev {}",
  "<Component responsive />",
  "git push origin main",
  "yarn dev",
  "200 OK",
  'import { precision } from "qc";',
];

type FxMode = "full" | "lite" | "minimal";
type ViewportTier = "desktop" | "laptop" | "tablet" | "mobile" | "compact";

type TierSettings = {
  matrix: boolean;
  particles: boolean;
  particleCount: number;
  matrixFps: number;
  particleLinks: boolean;
};

const TIER_FX: Record<ViewportTier, TierSettings> = {
  desktop: { matrix: true, particles: true, particleCount: 40, matrixFps: 18, particleLinks: true },
  laptop: { matrix: true, particles: true, particleCount: 30, matrixFps: 16, particleLinks: true },
  tablet: { matrix: true, particles: true, particleCount: 18, matrixFps: 15, particleLinks: true },
  mobile: { matrix: true, particles: true, particleCount: 12, matrixFps: 12, particleLinks: false },
  compact: { matrix: false, particles: true, particleCount: 8, matrixFps: 0, particleLinks: false },
};

export default function AmbientBackground() {
  const matrixCanvasRef = useRef<HTMLCanvasElement>(null);
  const particlesCanvasRef = useRef<HTMLCanvasElement>(null);

  useEffect(() => {
    const matrixCanvas = matrixCanvasRef.current;
    const particlesCanvas = particlesCanvasRef.current;
    if (!matrixCanvas || !particlesCanvas) return;

    const FX = {
      mode: "full" as FxMode,
      viewportTier: "desktop" as ViewportTier,
      matrix: true,
      particles: true,
      particleCount: 40,
      matrixFps: 18,
      linkRadius: 120,
      particleLinks: true,
      pageVisible: true,
      reducedMotion: false,
    };

    const cleanupFns: Array<() => void> = [];

    const detectViewportTier = (): ViewportTier => {
      const width = window.innerWidth;
      if (width >= 1200) return "desktop";
      if (width >= 992) return "laptop";
      if (width >= 768) return "tablet";
      if (width > 420) return "mobile";
      return "compact";
    };

    const applyViewportTier = (tier: ViewportTier) => {
      FX.viewportTier = tier;
      document.body.classList.remove("vp-desktop", "vp-laptop", "vp-tablet", "vp-mobile", "vp-compact");
      document.body.classList.add(`vp-${tier}`);
    };

    const detectFxMode = (): FxMode => {
      if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return "minimal";
      const tier = FX.viewportTier || detectViewportTier();
      if (tier === "compact") return "minimal";
      if (tier === "mobile" || tier === "tablet" || tier === "laptop") return "lite";
      return "full";
    };

    const applyTierSettings = (tier: ViewportTier) => {
      const settings = TIER_FX[tier] ?? TIER_FX.desktop;
      FX.matrix = settings.matrix;
      FX.particles = settings.particles;
      FX.particleCount = settings.particleCount;
      FX.matrixFps = settings.matrixFps;
      FX.particleLinks = settings.particleLinks;
    };

    let syncMatrixMode = () => {};
    let syncParticlesMode = () => {};

    const applyFxMode = (mode: FxMode) => {
      FX.mode = mode;
      FX.reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      const tier = FX.viewportTier || detectViewportTier();

      if (mode === "minimal") {
        FX.matrix = false;
        FX.particles = false;
        FX.particleCount = 0;
        FX.matrixFps = 0;
        FX.particleLinks = false;
      } else {
        applyTierSettings(tier);
      }

      document.body.classList.remove("fx-full", "fx-lite", "fx-minimal");
      document.body.classList.add(`fx-${mode}`);

      syncMatrixMode();
      syncParticlesMode();
    };

    const syncResponsiveState = () => {
      applyViewportTier(detectViewportTier());
      applyFxMode(detectFxMode());
    };

    // ---------- Matrix rain canvas ----------
    const setupMatrixCanvas = () => {
      const context = matrixCanvas.getContext("2d");
      if (!context) return { start: () => {}, stop: () => {}, syncMode: () => {} };

      const characters = "01ABCDEFGHIJKLMNOPQRSTUVWXYZ$#@";
      const fontSize = 14;
      let drops: number[] = [];
      let animationId: number | null = null;
      let lastFrame = 0;

      const resize = () => {
        matrixCanvas.width = window.innerWidth;
        matrixCanvas.height = window.innerHeight;
        const columns = Math.floor(matrixCanvas.width / fontSize);
        drops = Array.from({ length: columns }, () => Math.random() * matrixCanvas.height);
      };

      const draw = () => {
        context.fillStyle = "rgba(10, 10, 10, 0.08)";
        context.fillRect(0, 0, matrixCanvas.width, matrixCanvas.height);
        context.fillStyle = "#00ff41";
        context.font = `${fontSize}px "IBM Plex Mono", monospace`;

        drops.forEach((drop, index) => {
          const character = characters[Math.floor(Math.random() * characters.length)];
          context.fillText(character, index * fontSize, drop * fontSize);

          if (drop * fontSize > matrixCanvas.height && Math.random() > 0.975) {
            drops[index] = 0;
          } else {
            drops[index] += 1;
          }
        });
      };

      const loop = (timestamp: number) => {
        if (!FX.matrix || !FX.pageVisible) {
          animationId = null;
          return;
        }

        const frameInterval = FX.matrixFps > 0 ? 1000 / FX.matrixFps : Infinity;
        if (timestamp - lastFrame >= frameInterval) {
          lastFrame = timestamp;
          draw();
        }

        animationId = window.requestAnimationFrame(loop);
      };

      const start = () => {
        if (!FX.matrix || !FX.pageVisible || animationId !== null) return;
        lastFrame = 0;
        animationId = window.requestAnimationFrame(loop);
      };

      const stop = () => {
        if (animationId !== null) {
          window.cancelAnimationFrame(animationId);
          animationId = null;
        }
      };

      const syncMode = () => {
        stop();
        if (FX.matrix) start();
      };

      resize();
      window.addEventListener("resize", resize);
      cleanupFns.push(() => window.removeEventListener("resize", resize));
      cleanupFns.push(stop);
      start();

      return { start, stop, syncMode };
    };

    // ---------- Particle network canvas ----------
    const setupParticlesCanvas = () => {
      const context = particlesCanvas.getContext("2d");
      if (!context) return { start: () => {}, stop: () => {}, syncMode: () => {} };

      type Particle = { x: number; y: number; vx: number; vy: number; radius: number };
      let particles: Particle[] = [];
      let animationId: number | null = null;
      let mouseX = 0;
      let mouseY = 0;
      let mouseKnown = false;
      const mouseRadius = 150;

      const onMouseMove = (event: MouseEvent) => {
        mouseX = event.clientX;
        mouseY = event.clientY;
        mouseKnown = true;
      };
      window.addEventListener("mousemove", onMouseMove, { passive: true });
      cleanupFns.push(() => window.removeEventListener("mousemove", onMouseMove));

      const resize = () => {
        particlesCanvas.width = window.innerWidth;
        particlesCanvas.height = window.innerHeight;
        const count = FX.particleCount;

        particles = Array.from({ length: count }, () => ({
          x: Math.random() * particlesCanvas.width,
          y: Math.random() * particlesCanvas.height,
          vx: (Math.random() - 0.5) * 0.6,
          vy: (Math.random() - 0.5) * 0.6,
          radius: Math.random() * 2 + 1,
        }));
      };

      const drawLinks = () => {
        if (!mouseKnown || !FX.particleLinks) return;

        const nearMouse = particles.filter(
          (particle) => Math.hypot(particle.x - mouseX, particle.y - mouseY) < mouseRadius,
        );

        for (let index = 0; index < nearMouse.length; index += 1) {
          for (let nextIndex = index + 1; nextIndex < nearMouse.length; nextIndex += 1) {
            const a = nearMouse[index];
            const b = nearMouse[nextIndex];
            const distance = Math.hypot(a.x - b.x, a.y - b.y);

            if (distance < FX.linkRadius) {
              context.beginPath();
              context.moveTo(a.x, a.y);
              context.lineTo(b.x, b.y);
              context.strokeStyle = `rgba(0, 212, 255, ${1 - distance / FX.linkRadius})`;
              context.lineWidth = 0.5;
              context.stroke();
            }
          }
        }
      };

      const draw = () => {
        if (!FX.particles || !FX.pageVisible) {
          animationId = null;
          return;
        }

        context.clearRect(0, 0, particlesCanvas.width, particlesCanvas.height);

        particles.forEach((particle) => {
          particle.x += particle.vx;
          particle.y += particle.vy;

          if (particle.x < 0 || particle.x > particlesCanvas.width) particle.vx *= -1;
          if (particle.y < 0 || particle.y > particlesCanvas.height) particle.vy *= -1;

          context.beginPath();
          context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
          context.fillStyle = "rgba(0, 212, 255, 0.55)";
          context.fill();
        });

        drawLinks();
        animationId = window.requestAnimationFrame(draw);
      };

      const start = () => {
        if (!FX.particles || !FX.pageVisible || animationId !== null) return;
        animationId = window.requestAnimationFrame(draw);
      };

      const stop = () => {
        if (animationId !== null) {
          window.cancelAnimationFrame(animationId);
          animationId = null;
        }
      };

      const syncMode = () => {
        stop();
        resize();
        if (FX.particles) start();
      };

      resize();
      window.addEventListener("resize", resize);
      cleanupFns.push(() => window.removeEventListener("resize", resize));
      cleanupFns.push(stop);
      start();

      return { start, stop, syncMode };
    };

    syncResponsiveState();

    const reducedMotionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
    reducedMotionQuery.addEventListener("change", syncResponsiveState);
    cleanupFns.push(() => reducedMotionQuery.removeEventListener("change", syncResponsiveState));

    const onVisibilityChange = () => {
      FX.pageVisible = !document.hidden;
      if (FX.pageVisible) {
        matrixRuntime.start();
        particlesRuntime.start();
      } else {
        matrixRuntime.stop();
        particlesRuntime.stop();
      }
    };
    document.addEventListener("visibilitychange", onVisibilityChange);
    cleanupFns.push(() => document.removeEventListener("visibilitychange", onVisibilityChange));

    let resizeTimer: number | undefined;
    const onResize = () => {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(syncResponsiveState, 200);
    };
    window.addEventListener("resize", onResize);
    cleanupFns.push(() => {
      window.clearTimeout(resizeTimer);
      window.removeEventListener("resize", onResize);
    });

    const matrixRuntime = setupMatrixCanvas();
    const particlesRuntime = setupParticlesCanvas();
    syncMatrixMode = matrixRuntime.syncMode;
    syncParticlesMode = particlesRuntime.syncMode;

    return () => {
      cleanupFns.forEach((fn) => fn());
      document.body.classList.remove(
        "vp-desktop",
        "vp-laptop",
        "vp-tablet",
        "vp-mobile",
        "vp-compact",
        "fx-full",
        "fx-lite",
        "fx-minimal",
      );
    };
  }, []);

  return (
    <>
      <canvas id="matrix-canvas" ref={matrixCanvasRef} aria-hidden="true" />
      <div className="code-rain-bg" aria-hidden="true">
        {CODE_LINES.map((line) => (
          <span key={line}>{line}</span>
        ))}
      </div>
      <canvas id="particles-canvas" ref={particlesCanvasRef} aria-hidden="true" />
    </>
  );
}
