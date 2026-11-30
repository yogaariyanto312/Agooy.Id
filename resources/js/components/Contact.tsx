import type { SiteSettings } from "@/lib/api";
import ContactForm from "@/components/ContactForm";

export default function Contact({ settings }: { settings: SiteSettings }) {
  return (
    <section id="contact" className="section">
      <div className="section__head reveal">
        <span className="section__index">08</span>
        <h2 className="section__title">Let&apos;s build something</h2>
        <p className="section__sub">Open to opportunities &amp; collaborations</p>
      </div>
      <div className="contact">
        <ContactForm />
        <aside className="contact__side reveal">
          {settings.contact.email && (
            <a className="contact-link" href={`mailto:${settings.contact.email}`}>
              <iconify-icon icon="solar:letter-bold-duotone" />
              <span>
                <small>Email</small>
                <strong>{settings.contact.email}</strong>
              </span>
            </a>
          )}
          {settings.contact.github_url && (
            <a className="contact-link" href={settings.contact.github_url} target="_blank" rel="noopener noreferrer">
              <iconify-icon icon="mdi:github" />
              <span>
                <small>GitHub</small>
                <strong>{settings.contact.github_url.replace("https://github.com/", "@")}</strong>
              </span>
            </a>
          )}
          {settings.contact.instagram_url && (
            <a
              className="contact-link"
              href={settings.contact.instagram_url}
              target="_blank"
              rel="noopener noreferrer"
            >
              <iconify-icon icon="mdi:instagram" />
              <span>
                <small>Instagram</small>
                <strong>{settings.contact.instagram_url.replace("https://www.instagram.com/", "@")}</strong>
              </span>
            </a>
          )}
          {settings.contact.linkedin_url && (
            <a className="contact-link" href={settings.contact.linkedin_url} target="_blank" rel="noopener noreferrer">
              <iconify-icon icon="mdi:linkedin" />
              <span>
                <small>LinkedIn</small>
                <strong>{settings.contact.linkedin_url.replace("https://www.linkedin.com/in/", "")}</strong>
              </span>
            </a>
          )}
        </aside>
      </div>
    </section>
  );
}
