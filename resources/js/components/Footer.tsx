import type { SiteSettings } from "@/lib/api";
import Brand from "@/components/Brand";

export default function Footer({ settings }: { settings: SiteSettings }) {
  const year = new Date().getFullYear();

  return (
    <footer className="footer">
      <div className="footer__inner">
        <Brand settings={settings} className="footer__brand" />
        <p className="footer__quote">{settings.footer.quote}</p>
        <div className="footer__social">
          {settings.contact.github_url && (
            <a href={settings.contact.github_url} target="_blank" rel="noopener noreferrer" aria-label="GitHub">
              <iconify-icon icon="mdi:github" />
            </a>
          )}
          {settings.contact.instagram_url && (
            <a
              href={settings.contact.instagram_url}
              target="_blank"
              rel="noopener noreferrer"
              aria-label="Instagram"
            >
              <iconify-icon icon="mdi:instagram" />
            </a>
          )}
          {settings.contact.email && (
            <a href={`mailto:${settings.contact.email}`} aria-label="Email">
              <iconify-icon icon="solar:letter-bold" />
            </a>
          )}
        </div>
        <p className="footer__copy">
          © {year} {settings.name} — Crafted with precision.
        </p>
      </div>
    </footer>
  );
}
