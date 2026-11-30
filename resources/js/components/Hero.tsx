import { Link } from "react-router-dom";
import type { SiteSettings } from "@/lib/api";
import { LIGHT_EFFECTS_QUERY, useMediaQuery } from "@/lib/media";
import ElectricBorderFilter from "@/components/ElectricBorderFilter";

const STACK_ICONS = ["logos:laravel", "logos:react", "logos:tailwindcss-icon", "logos:javascript", "logos:php"];

export default function Hero({ settings, hasDocuments }: { settings: SiteSettings; hasDocuments: boolean }) {
  /*
   * The profile card's animated border is the most expensive thing on the
   * page: four turbulence fields driving a displacement map, redrawn every
   * frame. Phones drop frames on it, so they never get the filter at all —
   * leaving it in the DOM and merely hiding it with CSS would keep the
   * animation running for nothing. The card keeps a plain accent border
   * instead (see app.css).
   */
  const skipElectricBorder = useMediaQuery(LIGHT_EFFECTS_QUERY);

  return (
    <section id="hero" className="hero section">
      {!skipElectricBorder && <ElectricBorderFilter />}
      <div className="hero__grid">
        <div className="hero__intro reveal">
          <span className="eyebrow">
            <span className="dot-live"></span> {settings.hero.eyebrow}
          </span>
          <h1 className="hero__title">
            <span className="line">{settings.hero.title_line_1}</span>
            <span className="line">
              {settings.hero.title_line_2} <span className="grad-text">{settings.hero.title_highlight}</span>
            </span>
          </h1>
          <p className="hero__lead">{settings.hero.lead}</p>
          <div className="hero__cta">
            {hasDocuments && (
              <Link className="btn btn--primary" to="/documents">
                <iconify-icon icon="solar:document-text-bold" /> View CV
              </Link>
            )}
            <a className="btn btn--ghost" href="#contact">
              <iconify-icon icon="solar:chat-round-dots-bold" /> Contact me
            </a>
          </div>
          <ul className="hero__meta">
            <li>
              <strong>{settings.stats.years}+</strong>
              <span>Years</span>
            </li>
            <li>
              <strong>{settings.stats.projects}+</strong>
              <span>Projects</span>
            </li>
            <li>
              <strong>{settings.stats.commitment_percent}%</strong>
              <span>Commitment</span>
            </li>
          </ul>
        </div>

        <div className="hero__visual reveal" data-tilt id="hero-card">
          <div className="profile-card">
            {!skipElectricBorder && <div className="profile-card__electric-glow" aria-hidden="true" />}
            <div className="profile-card__inner">
              <div className="profile-card__glow" aria-hidden="true"></div>
              <div className="profile-card__top">
                <span className="badge-status">
                  <span className="dot-live"></span> online
                </span>
                <span className="badge-role">QC · DEV</span>
              </div>
              <div className="profile-card__avatar">
                <div className="avatar-ring"></div>
                <div className="avatar-img">
                  {settings.avatar_url && (
                    // Sourced from a CMS with an environment-dependent host, so a plain
                    // <img> is used rather than a build-time-optimized image component.
                    <img src={settings.avatar_url} alt={settings.name} loading="lazy" />
                  )}
                </div>
              </div>
              <h2 className="profile-card__name">{settings.name}</h2>
              <p className="profile-card__role">{settings.role}</p>
              <p className="profile-card__quote">{settings.profile.quote}</p>
              <div className="profile-card__stack">
                {STACK_ICONS.map((icon) => (
                  <span key={icon} data-float>
                    <iconify-icon icon={icon} />
                  </span>
                ))}
              </div>
            </div>
            <span className="float-chip float-chip--1" data-float>
              <iconify-icon icon="logos:docker-icon" />
            </span>
            <span className="float-chip float-chip--2" data-float>
              <iconify-icon icon="logos:mysql-icon" />
            </span>
            <span className="float-chip float-chip--3" data-float>
              <iconify-icon icon="logos:nextjs-icon" />
            </span>
          </div>
        </div>
      </div>
      <a className="hero__scroll" href="#about" aria-label="Scroll to about">
        <span>Scroll</span>
        <span className="hero__scroll-line"></span>
      </a>
    </section>
  );
}
