import type { Project } from "@/lib/api";

const COVER_VARIANTS = ["finance", "qc", "server", "card", "game"];

export default function Projects({ projects }: { projects: Project[] }) {
  return (
    <section id="projects" className="section">
      <div className="section__head reveal">
        <span className="section__index">04</span>
        <h2 className="section__title">Featured Projects</h2>
        <p className="section__sub">Selected work across web, servers &amp; games</p>
      </div>
      <div className="projects">
        {projects.map((project, index) => (
          <article className="project-card reveal" key={project.id}>
            <div className="project-card__cover" data-cover={COVER_VARIANTS[index % COVER_VARIANTS.length]}>
              {project.cover_image_url ? (
                <img src={project.cover_image_url} alt={project.title} loading="lazy" />
              ) : (
                project.cover_icon && <iconify-icon icon={project.cover_icon} />
              )}
            </div>
            <div className="project-card__body">
              <div className="project-card__top">
                <h3>{project.title}</h3>
                <span className={`chip ${project.is_live ? "chip--live" : ""}`}>{project.status_label}</span>
              </div>
              <div className="rich-text" dangerouslySetInnerHTML={{ __html: project.description }} />
              <div className="tags">
                {project.tags.map((tag) => (
                  <span key={tag}>{tag}</span>
                ))}
              </div>
              <div className="project-card__links">
                {project.demo_url && (
                  <a href={project.demo_url} target="_blank" rel="noopener noreferrer">
                    <iconify-icon icon="solar:play-circle-bold" /> Demo
                  </a>
                )}
                {project.code_url && (
                  <a href={project.code_url} target="_blank" rel="noopener noreferrer">
                    <iconify-icon icon="solar:code-square-bold" /> Code
                  </a>
                )}
              </div>
            </div>
          </article>
        ))}
      </div>
    </section>
  );
}
