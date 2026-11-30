/**
 * Volt, the sign-in robot.
 *
 * Ported from sample/Create login robot and adapted to a Livewire page. Two
 * differences matter:
 *
 * 1. Every listener is delegated from `document`, because Livewire replaces the
 *    form markup on a failed sign-in and again for the second-factor step —
 *    handlers bound to the inputs themselves would be thrown away with them.
 * 2. The robot never decides whether a sign-in succeeded. The server does that.
 *    The robot only reacts to what appears on screen.
 */

const scene = document.querySelector<HTMLElement>("[data-robot-scene]");
const robot = document.querySelector<HTMLElement>("[data-robot]");

if (scene && robot) {
  const card = document.querySelector<HTMLElement>("[data-robot-card]")!;
  const head = document.querySelector<HTMLElement>("[data-robot-head]")!;
  const eyes = document.querySelector<HTMLElement>("[data-robot-eyes]")!;
  const bubble = document.querySelector<HTMLElement>("[data-robot-bubble]")!;
  const bubbleText = document.querySelector<HTMLElement>("[data-robot-bubble-text]")!;
  const meter = document.querySelector<HTMLElement>("[data-robot-meter]")!;
  const meterBars = Array.from(meter.children) as HTMLElement[];
  const panelLabel = document.querySelector<HTMLElement>("[data-robot-panel-label]")!;

  const reduceMotion = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const pick = <T>(options: T[]): T => options[Math.floor(Math.random() * options.length)];

  let celebrated = false;
  let lastSaid = "";

  const setMood = (mood: string) => {
    robot.dataset.mood = mood;
  };

  const say = (text: string) => {
    if (text === lastSaid) return;
    lastSaid = text;
    bubbleText.textContent = text;
    bubble.classList.remove("pop");
    void bubble.offsetWidth; // restart the animation
    bubble.classList.add("pop");
  };

  const look = (x: number, y: number) => {
    eyes.style.setProperty("--lx", `${x}px`);
    eyes.style.setProperty("--ly", `${y}px`);
  };

  const tilt = (ry: number, rx: number) => {
    head.style.setProperty("--ry", `${ry}deg`);
    head.style.setProperty("--rx", `${rx}deg`);
  };

  const turnAway = (on: boolean) => robot.classList.toggle("is-turned", on);

  const followTyping = (input: HTMLInputElement) => {
    const ratio = Math.min(input.value.length / 22, 1);
    look(-6 + 12 * ratio, 5);
    tilt(-5 + 10 * ratio, -8);
  };

  const fieldOf = (target: EventTarget | null): string | null =>
    target instanceof HTMLElement ? (target.dataset.robotField ?? null) : null;

  const isSubmitButton = (target: EventTarget | null): boolean =>
    target instanceof Element && Boolean(target.closest(".fi-sc-actions button"));

  /* ---------- Typing ---------- */

  document.addEventListener("focusin", (event) => {
    const field = fieldOf(event.target);
    if (!field) return;

    if (field === "password") {
      setMood("shy");
      turnAway(true);
      look(0, 0);
      tilt(0, 0);
      say("Rahasia? Nggak usah lanjut. *balik badan*");
      return;
    }

    turnAway(false);
    setMood("watching");
    say("Sekarang email. Aku nggak spam kok — inbox aja nggak punya.");
    followTyping(event.target as HTMLInputElement);
  });

  document.addEventListener("focusout", (event) => {
    if (fieldOf(event.target) === "password") turnAway(false);
  });

  document.addEventListener("input", (event) => {
    const field = fieldOf(event.target);
    if (!field) return;

    const input = event.target as HTMLInputElement;

    if (field === "email") {
      followTyping(input);

      if (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(input.value.trim())) {
        setMood("happy");
        say(pick(["Nah, ini baru email beneran. Salut.", "Alamat valid terdeteksi. Diam-diam senang."]));
      } else {
        setMood("watching");
        if (input.value.includes("@")) say("Hampir. Sensorku bilang: belum.");
      }

      return;
    }

    // Password: the robot is facing the wall, so it grades by feel alone.
    const value = input.value;
    let score = 0;
    if (value.length >= 8) score++;
    if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
    if (/\d/.test(value)) score++;
    if (/[^a-zA-Z0-9]/.test(value)) score++;
    if (value.length > 0 && score === 0) score = 1;

    meter.dataset.lvl = String(score);
    meterBars.forEach((bar, index) => bar.classList.toggle("on", index < score));
    panelLabel.textContent =
      value.length === 0
        ? "TIDAK MELIHAT"
        : ["TIDAK MELIHAT", "KEPENDEKAN", "MULAI OKE", "KUAT", "ANTI BOBOL"][score];
  });

  /* ---------- The button ---------- */

  const hype = (on: boolean) => {
    if (robot.classList.contains("is-pressed")) return;
    robot.classList.toggle("is-hyped", on);

    if (on) {
      turnAway(false);
      setMood("excited");
      say(pick(["Ooh. Ayo. Pencet.", "Ini bagian favoritku."]));
    } else {
      setMood("idle");
      say("Tombolnya udah kangen kamu.");
    }
  };

  document.addEventListener("mouseover", (event) => {
    if (isSubmitButton(event.target)) hype(true);
  });
  document.addEventListener("mouseout", (event) => {
    if (isSubmitButton(event.target)) hype(false);
  });

  document.addEventListener("pointerdown", (event) => {
    if (!isSubmitButton(event.target)) return;

    robot.classList.add("is-pressed");
    setMood("pressed");
    say(pick(["Aah. Nah, gitu dong.", "Mmm. Puas.", "Bip. Ulangi lagi dong."]));
  });

  const releasePress = () => {
    window.setTimeout(() => {
      robot.classList.remove("is-pressed");
      if (robot.dataset.mood === "pressed") setMood("excited");
    }, 340);
  };
  document.addEventListener("pointerup", releasePress);
  document.addEventListener("pointercancel", releasePress);

  /* ---------- Reacting to what the server sent back ---------- */

  const observer = new MutationObserver(() => {
    const isChallenge = Boolean(card.querySelector("#multiFactorChallengeForm"));
    const hasError = Boolean(card.querySelector(".fi-fo-field-error-message"));

    if (isChallenge) {
      if (!celebrated) {
        celebrated = true;
        turnAway(false);
        robot.classList.remove("is-hyped");
        setMood("success");
        say("Password-nya lolos. Kodenya sudah kukirim ke emailmu.");
        look(0, 0);
        tilt(0, 0);

        if (!reduceMotion) {
          robot.classList.add("is-spinning");
          window.setTimeout(() => robot.classList.remove("is-spinning"), 950);
          confetti();
        }
      }

      return;
    }

    if (hasError) {
      setMood("watching");
      say(pick(["Sensorku bilang: nggak cocok.", "Itu nggak membuka pintunya."]));
      card.classList.remove("shake");
      void card.offsetWidth;
      card.classList.add("shake");
    }
  });

  observer.observe(card, { childList: true, subtree: true });

  /* ---------- Idle life ---------- */

  const blinkLoop = () => {
    window.setTimeout(
      () => {
        if (robot.dataset.mood !== "success" && !robot.classList.contains("is-turned")) {
          eyes.classList.add("blink");
          window.setTimeout(() => eyes.classList.remove("blink"), 150);
        }
        blinkLoop();
      },
      2600 + Math.random() * 2600,
    );
  };

  if (!reduceMotion) blinkLoop();

  let rafPending = false;
  document.addEventListener("mousemove", (event) => {
    const active = document.activeElement;
    if (active instanceof HTMLInputElement) return;
    if (rafPending) return;

    rafPending = true;
    requestAnimationFrame(() => {
      rafPending = false;

      const rect = robot.getBoundingClientRect();
      const dx = Math.max(-1, Math.min(1, (event.clientX - (rect.left + rect.width / 2)) / 260));
      const dy = Math.max(-1, Math.min(1, (event.clientY - (rect.top + rect.height / 2)) / 260));

      look(dx * 7, dy * 6);
      if (!robot.classList.contains("is-turned")) tilt(dx * 12, -dy * 9);
    });
  });

  /* ---------- Confetti ---------- */

  function confetti(): void {
    // Read from the palette rather than hardcoding it: the same five names
    // resolve to the light or the dark theme, so the confetti follows.
    const styles = getComputedStyle(scene!);
    const colors = ["--accent", "--teal", "--yellow", "--eye", "--shell"]
      .map((name) => styles.getPropertyValue(name).trim())
      .filter(Boolean);
    const button = card.querySelector(".fi-sc-actions button") ?? card;
    const origin = button.getBoundingClientRect();
    const hostRect = scene!.getBoundingClientRect();
    const ox = origin.left - hostRect.left + origin.width / 2;
    const oy = origin.top - hostRect.top;

    for (let i = 0; i < 70; i++) {
      const bit = document.createElement("span");
      bit.className = "confetti";
      bit.style.background = pick(colors);
      if (Math.random() > 0.5) bit.style.borderRadius = "50%";
      scene!.appendChild(bit);

      const angle = -Math.PI / 2 + (Math.random() - 0.5) * 1.6;
      const speed = 240 + Math.random() * 380;
      const tx = Math.cos(angle) * speed;
      const ty = Math.sin(angle) * speed;

      bit.animate(
        [
          { transform: `translate(${ox}px, ${oy}px) rotate(0deg) scale(1)`, opacity: 1 },
          {
            transform: `translate(${ox + tx}px, ${oy + ty + 320}px) rotate(${
              540 * (Math.random() > 0.5 ? 1 : -1)
            }deg) scale(.6)`,
            opacity: 0,
          },
        ],
        { duration: 1100 + Math.random() * 700, easing: "cubic-bezier(.15,.6,.35,1)" },
      ).onfinish = () => bit.remove();
    }
  }
}
