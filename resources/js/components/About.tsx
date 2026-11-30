import type { SiteSettings } from "@/lib/api";

export default function About({ settings }: { settings: SiteSettings }) {
  return (
    <section id="about" className="section">
      <div className="section__head reveal">
        <span className="section__index">01</span>
        <h2 className="section__title">About</h2>
        <p className="section__sub">Precision as a philosophy</p>
      </div>
      <div className="about">
        <div className="about__story reveal">
          <p>{settings.about.paragraph_1}</p>
          <p>{settings.about.paragraph_2}</p>
          <p className="about__philosophy">
            <iconify-icon icon="solar:quote-up-bold" />
            {settings.about.philosophy_quote}
          </p>
          <div className="about__soft">
            {settings.about.soft_skills.map((skill) => (
              <span key={skill}>{skill}</span>
            ))}
          </div>
        </div>
        <div className="about__stats">
          <div className="stat-card reveal">
            <span className="stat-card__num" data-count={settings.stats.years}>
              0
            </span>
            <span className="stat-card__plus">+</span>
            <p>Years experience</p>
          </div>
          <div className="stat-card reveal">
            <span className="stat-card__num" data-count={settings.stats.projects}>
              0
            </span>
            <span className="stat-card__plus">+</span>
            <p>Projects completed</p>
          </div>
          <div className="stat-card reveal">
            <span className="stat-card__num" data-count={settings.stats.tech}>
              0
            </span>
            <span className="stat-card__plus"></span>
            <p>Tech in daily use</p>
          </div>
          <div className="stat-card reveal">
            <span className="stat-card__num" data-count={settings.stats.commitment_percent}>
              0
            </span>
            <span className="stat-card__plus">%</span>
            <p>Commitment</p>
          </div>
        </div>
      </div>
    </section>
  );
}
