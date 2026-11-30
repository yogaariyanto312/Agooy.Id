import type { Skill, TechStackItem } from "@/lib/api";

export default function Skills({ skills, techStack }: { skills: Skill[]; techStack: TechStackItem[] }) {
  return (
    <section id="skills" className="section">
      <div className="section__head reveal">
        <span className="section__index">03</span>
        <h2 className="section__title">Skills</h2>
        <p className="section__sub">The disciplines I work across</p>
      </div>
      <div className="skills-grid">
        {skills.map((skill) => (
          <article className="skill-card reveal" key={skill.id}>
            <div className="skill-card__icon">
              <iconify-icon icon={skill.icon} />
            </div>
            <h3>{skill.title}</h3>
            <span className="skill-card__meta">{skill.meta}</span>
            {/* Rich text from the admin panel. The API sanitises it — scripts
                and event-handler attributes are stripped server-side — and the
                page's CSP blocks inline script as a second line of defence. */}
            <div className="skill-card__body rich-text" dangerouslySetInnerHTML={{ __html: skill.description }} />
          </article>
        ))}
      </div>

      <div className="techstack reveal">
        <p className="techstack__label">// daily tech stack</p>
        <div className="techstack__row">
          {techStack.map((item) => (
            <span key={item.id} data-tip={item.name}>
              <iconify-icon icon={item.icon} />
            </span>
          ))}
        </div>
      </div>
    </section>
  );
}
