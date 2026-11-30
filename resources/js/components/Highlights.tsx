import type { HighlightItem, PortfolioData } from "@/lib/api";

function HighlightCard({ item }: { item: HighlightItem }) {
  const content = (
    <>
      <strong>{item.title}</strong>
      <div className="rich-text" dangerouslySetInnerHTML={{ __html: item.description }} />
    </>
  );

  if (item.url) {
    return (
      <a className="mini-card" href={item.url} target="_blank" rel="noopener noreferrer">
        {content}
        <iconify-icon icon="solar:arrow-right-up-bold" className="mini-card__arrow" />
      </a>
    );
  }

  return <div className="mini-card">{content}</div>;
}

export default function Highlights({ highlights }: { highlights: PortfolioData["highlights"] }) {
  return (
    <section id="certificates" className="section">
      <div className="section__head reveal">
        <span className="section__index">07</span>
        <h2 className="section__title">Beyond the Code</h2>
        <p className="section__sub">Open source, certificates &amp; current learning</p>
      </div>
      <div className="tri-grid">
        <div className="tri-col reveal">
          <h3 className="tri-col__title">
            <iconify-icon icon="mdi:github" /> Open Source
          </h3>
          {highlights.open_source.map((item) => (
            <HighlightCard item={item} key={item.id} />
          ))}
        </div>
        <div className="tri-col reveal">
          <h3 className="tri-col__title">
            <iconify-icon icon="solar:diploma-verified-bold" /> Certificates
          </h3>
          {highlights.certificate.map((item) => (
            <HighlightCard item={item} key={item.id} />
          ))}
        </div>
        <div className="tri-col reveal">
          <h3 className="tri-col__title">
            <iconify-icon icon="solar:book-bookmark-bold" /> Currently Learning
          </h3>
          {highlights.learning.map((item) => (
            <HighlightCard item={item} key={item.id} />
          ))}
        </div>
      </div>
    </section>
  );
}
