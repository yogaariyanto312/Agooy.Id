import { useEffect } from "react";

export default function SiteInteractions() {
  useEffect(() => {
    const $ = <T extends Element>(selector: string, root: ParentNode = document) =>
      root.querySelector<T>(selector);
    const $$ = <T extends Element>(selector: string, root: ParentNode = document) =>
      Array.from(root.querySelectorAll<T>(selector));

    const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const isFinePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
    const cleanupFns: Array<() => void> = [];

    // ---------- Mobile menu ----------
    const burger = $<HTMLButtonElement>("#nav-burger");
    const mobileMenu = $<HTMLElement>("#mobile-menu");
    if (burger && mobileMenu) {
      const toggleMenu = (open: boolean) => {
        burger.classList.toggle("open", open);
        burger.setAttribute("aria-expanded", String(open));
        mobileMenu.classList.toggle("open", open);
        mobileMenu.setAttribute("aria-hidden", String(!open));
      };
      const onBurgerClick = () => toggleMenu(!mobileMenu.classList.contains("open"));
      burger.addEventListener("click", onBurgerClick);
      cleanupFns.push(() => burger.removeEventListener("click", onBurgerClick));

      $$<HTMLAnchorElement>("#mobile-menu a").forEach((a) => {
        const onClick = () => toggleMenu(false);
        a.addEventListener("click", onClick);
        cleanupFns.push(() => a.removeEventListener("click", onClick));
      });
    }

    // ---------- Navbar scrolled state + scroll progress ----------
    const nav = $<HTMLElement>("#nav");
    const progressBar = $<HTMLElement>("#progress-bar");
    const onScroll = () => {
      const y = window.scrollY;
      nav?.classList.toggle("scrolled", y > 30);
      const h = document.documentElement.scrollHeight - window.innerHeight;
      if (progressBar) progressBar.style.width = (h > 0 ? (y / h) * 100 : 0) + "%";
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    cleanupFns.push(() => window.removeEventListener("scroll", onScroll));
    onScroll();

    // ---------- Smooth in-page scrolling ----------
    $$<HTMLAnchorElement>('a[href^="#"]').forEach((link) => {
      const onClick = (e: Event) => {
        const id = link.getAttribute("href");
        if (!id || id.length < 2) return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: prefersReduced ? "auto" : "smooth", block: "start" });
        history.replaceState(null, "", id);
      };
      link.addEventListener("click", onClick);
      cleanupFns.push(() => link.removeEventListener("click", onClick));
    });

    // ---------- Reveal on scroll ----------
    const revealEls = $$<HTMLElement>(".reveal");
    if ("IntersectionObserver" in window && !prefersReduced) {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
              const el = entry.target as HTMLElement;
              const delay = Number(el.dataset.delay ?? (i % 6) * 60);
              window.setTimeout(() => el.classList.add("in"), delay);
              io.unobserve(el);
            }
          });
        },
        { threshold: 0.14, rootMargin: "0px 0px -8% 0px" },
      );
      revealEls.forEach((el) => io.observe(el));
      cleanupFns.push(() => io.disconnect());
    } else {
      revealEls.forEach((el) => el.classList.add("in"));
    }

    // ---------- Active nav link via section observer ----------
    const navLinks = $$<HTMLAnchorElement>(".nav__links a");
    const sections = navLinks
      .map((l) => document.querySelector(l.getAttribute("href") ?? ""))
      .filter((el): el is Element => el !== null);
    if ("IntersectionObserver" in window && sections.length) {
      const spy = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const id = "#" + entry.target.id;
              navLinks.forEach((l) => l.classList.toggle("active", l.getAttribute("href") === id));
            }
          });
        },
        { threshold: 0.4, rootMargin: "-30% 0px -50% 0px" },
      );
      sections.forEach((s) => spy.observe(s));
      cleanupFns.push(() => spy.disconnect());
    }

    // ---------- Animated counters ----------
    const counters = $$<HTMLElement>("[data-count]");
    const animateCount = (el: HTMLElement) => {
      const target = Number(el.dataset.count);
      if (prefersReduced) {
        el.textContent = String(target);
        return;
      }
      const duration = 1400;
      const start = performance.now();
      let frameId: number;
      const step = (now: number) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = String(Math.round(eased * target));
        if (progress < 1) frameId = window.requestAnimationFrame(step);
      };
      frameId = window.requestAnimationFrame(step);
      cleanupFns.push(() => window.cancelAnimationFrame(frameId));
    };
    if ("IntersectionObserver" in window) {
      const cio = new IntersectionObserver(
        (entries) =>
          entries.forEach((e) => {
            if (e.isIntersecting) {
              animateCount(e.target as HTMLElement);
              cio.unobserve(e.target);
            }
          }),
        { threshold: 0.6 },
      );
      counters.forEach((c) => cio.observe(c));
      cleanupFns.push(() => cio.disconnect());
    } else {
      counters.forEach(animateCount);
    }

    // ---------- Cursor glow ----------
    const cursor = $<HTMLElement>(".cursor-glow");
    if (cursor && isFinePointer && !prefersReduced) {
      let cx = 0;
      let cy = 0;
      let tx = 0;
      let ty = 0;
      const onMouseMove = (e: MouseEvent) => {
        tx = e.clientX;
        ty = e.clientY;
      };
      window.addEventListener("mousemove", onMouseMove, { passive: true });
      cleanupFns.push(() => window.removeEventListener("mousemove", onMouseMove));

      let frameId: number;
      const loop = () => {
        cx += (tx - cx) * 0.15;
        cy += (ty - cy) * 0.15;
        cursor.style.transform = `translate(${cx}px, ${cy}px) translate(-50%,-50%)`;
        frameId = window.requestAnimationFrame(loop);
      };
      frameId = window.requestAnimationFrame(loop);
      cleanupFns.push(() => window.cancelAnimationFrame(frameId));
    }

    // ---------- 3D tilt on hero card ----------
    const tiltTarget = $<HTMLElement>(".profile-card");
    const tiltWrap = $<HTMLElement>("#hero-card");
    if (tiltTarget && tiltWrap && isFinePointer && !prefersReduced) {
      const onTiltMove = (e: MouseEvent) => {
        const r = tiltWrap.getBoundingClientRect();
        const px = (e.clientX - r.left) / r.width - 0.5;
        const py = (e.clientY - r.top) / r.height - 0.5;
        tiltTarget.style.transform = `rotateY(${px * 12}deg) rotateX(${-py * 12}deg) translateZ(0)`;
      };
      const onTiltLeave = () => {
        tiltTarget.style.transform = "rotateY(0) rotateX(0)";
      };
      tiltWrap.addEventListener("mousemove", onTiltMove);
      tiltWrap.addEventListener("mouseleave", onTiltLeave);
      cleanupFns.push(() => {
        tiltWrap.removeEventListener("mousemove", onTiltMove);
        tiltWrap.removeEventListener("mouseleave", onTiltLeave);
      });
    }

    // ---------- Floating tech chips (subtle idle motion) ----------
    if (!prefersReduced) {
      $$<HTMLElement>("[data-float]").forEach((el, i) => {
        const amp = 6 + (i % 3) * 3;
        const speed = 2600 + i * 320;
        const animation = el.animate(
          [{ transform: "translateY(0)" }, { transform: `translateY(-${amp}px)` }, { transform: "translateY(0)" }],
          { duration: speed, iterations: Infinity, easing: "ease-in-out", delay: i * 160 },
        );
        cleanupFns.push(() => animation.cancel());
      });
    }

    return () => cleanupFns.forEach((fn) => fn());
  }, []);

  return <div className="cursor-glow" aria-hidden="true" />;
}
