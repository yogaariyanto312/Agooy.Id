import type { Experience as ExperienceType } from "@/lib/api";

export default function Experience({ experiences }: { experiences: ExperienceType[] }) {
  return (
    <section id="experience" className="section">
      <div className="section__head reveal">
        <span className="section__index">02</span>
        <h2 className="section__title">Experience</h2>
        <p className="section__sub">A track record of precision</p>
      </div>
      <div className="timeline">
        {experiences.map((item) => (
          <article className="tl-item reveal" key={item.id}>
            <div className="tl-marker"></div>
            <div className="tl-card">
              <div className="tl-card__top">
                <span className="tl-period">{item.period_label}</span>
                {item.tag && (
                  <span className={`tl-tag ${item.tag === "Current" ? "tl-tag--live" : ""}`}>{item.tag}</span>
                )}
              </div>
              <h3>{item.title}</h3>
              <p className="tl-org">{item.organization}</p>
              <div className="rich-text" dangerouslySetInnerHTML={{ __html: item.description }} />
            </div>
          </article>
        ))}
      </div>
    </section>
  );
}
