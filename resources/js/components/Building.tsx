import type { CSSProperties } from "react";
import type { BuildingItem } from "@/lib/api";

type ProgressBarStyle = CSSProperties & { "--p": string };

const STATE_LABEL: Record<BuildingItem["state"], string> = {
  in_progress: "In progress",
  planning: "Planning",
  concept: "Concept",
};

export default function Building({ items }: { items: BuildingItem[] }) {
  return (
    <section id="building" className="section">
      <div className="section__head reveal">
        <span className="section__index">06</span>
        <h2 className="section__title">What I&apos;m Building</h2>
        <p className="section__sub">Active &amp; upcoming work</p>
      </div>
      <div className="building">
        {items.map((item) => (
          <article
            className={`build-card reveal ${item.state === "concept" ? "build-card--future" : ""}`}
            key={item.id}
          >
            <div className="build-card__bar" style={{ "--p": `${item.progress_percent}%` } as ProgressBarStyle}></div>
            <div className="build-card__head">
              <iconify-icon icon={item.icon} />
              <h3>{item.title}</h3>
            </div>
            <div className="rich-text" dangerouslySetInnerHTML={{ __html: item.description }} />
            <span className={`build-card__state ${item.state === "in_progress" ? "build-card__state--active" : ""}`}>
              {STATE_LABEL[item.state]} · {item.progress_percent}%
            </span>
          </article>
        ))}
      </div>
    </section>
  );
}
