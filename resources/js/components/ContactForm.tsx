import { useCallback, useRef, useState, type FormEvent } from "react";

type Status = "idle" | "sending" | "ok" | "err";

/**
 * The server hands out a short-lived, single-use ticket that this form has to
 * present when it submits. It is fetched on first interaction rather than on
 * page load, so visitors who never write a message cost nothing.
 */
function useFormToken() {
  const pending = useRef<Promise<string | null> | null>(null);

  const fetchToken = useCallback((): Promise<string | null> => {
    if (!pending.current) {
      pending.current = fetch("/api/contact/token", { headers: { Accept: "application/json" } })
        .then((response) => (response.ok ? response.json() : null))
        .then((data: { token?: string } | null) => data?.token ?? null)
        .catch(() => null);
    }

    return pending.current;
  }, []);

  const discardToken = useCallback(() => {
    pending.current = null;
  }, []);

  return { fetchToken, discardToken };
}

export default function ContactForm() {
  const [status, setStatus] = useState<Status>("idle");
  const [note, setNote] = useState("");
  const { fetchToken, discardToken } = useFormToken();

  const postMessage = async (payload: Record<string, unknown>) =>
    fetch("/api/contact", {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify(payload),
    });

  const handleSubmit = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const form = event.currentTarget;
    const formData = new FormData(form);

    const name = String(formData.get("name") ?? "").trim();
    const email = String(formData.get("email") ?? "").trim();
    const message = String(formData.get("message") ?? "").trim();
    const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

    if (!name || !emailOk || !message) {
      setStatus("err");
      setNote("Please fill every field with a valid email.");
      return;
    }

    setStatus("sending");
    setNote("");

    try {
      const base = { name, email, message, _gotcha: formData.get("_gotcha") };
      let response = await postMessage({ ...base, form_token: await fetchToken() });

      // A ticket is single-use and has to be a couple of seconds old. If this
      // one was spent or too fresh, take a new one and try once more.
      if (response.status === 422) {
        const data = await response.clone().json().catch(() => null);

        if (data?.errors?.form_token) {
          discardToken();
          await new Promise((resolve) => setTimeout(resolve, 2500));
          response = await postMessage({ ...base, form_token: await fetchToken() });
        }
      }

      if (response.ok) {
        setStatus("ok");
        setNote("Message sent — thank you! I'll get back to you soon.");
        discardToken();
        form.reset();
        return;
      }

      if (response.status === 429) {
        setStatus("err");
        setNote("Too many messages from here just now. Please try again in a few minutes.");
        return;
      }

      const data = await response.json().catch(() => null);
      const errors = data?.errors ? Object.values(data.errors).flat().join(", ") : null;
      setStatus("err");
      setNote(errors || "Something went wrong. Please try again or email me directly.");
    } catch {
      setStatus("err");
      setNote("Network error. Please try again or email me directly.");
    }
  };

  return (
    <form
      className="contact__form reveal"
      id="contact-form"
      onSubmit={handleSubmit}
      onFocusCapture={() => void fetchToken()}
      noValidate
    >
      <div className="field">
        <label htmlFor="c-name">Name</label>
        <input id="c-name" name="name" type="text" required placeholder="Your name" maxLength={120} />
      </div>
      <div className="field">
        <label htmlFor="c-email">Email</label>
        <input id="c-email" name="email" type="email" required placeholder="you@email.com" maxLength={190} />
      </div>
      <div className="field">
        <label htmlFor="c-msg">Message</label>
        <textarea
          id="c-msg"
          name="message"
          rows={4}
          required
          placeholder="Tell me about your project…"
          maxLength={2000}
        />
      </div>
      {/* Honeypot spam trap */}
      <input
        type="text"
        name="_gotcha"
        tabIndex={-1}
        autoComplete="off"
        aria-hidden="true"
        style={{ position: "absolute", left: "-9999px" }}
      />
      <button className="btn btn--primary" type="submit" id="c-submit" disabled={status === "sending"}>
        <iconify-icon icon="solar:plain-2-bold" /> <span>{status === "sending" ? "Sending…" : "Send message"}</span>
      </button>
      <p className={`contact__note ${status === "ok" ? "ok" : status === "err" ? "err" : ""}`} role="status" aria-live="polite">
        {note}
      </p>
    </form>
  );
}
