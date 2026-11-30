import { useCallback, useEffect, useRef, useState } from "react";
import type { GalleryItem } from "@/lib/api";

/**
 * A scroll-snap carousel. The track is a real scrolling element, so swiping on
 * a phone and dragging a trackpad work on their own — the buttons and dots only
 * drive that same scroll, which keeps every input in agreement.
 */
export default function Gallery({ items }: { items: GalleryItem[] }) {
  const trackRef = useRef<HTMLDivElement>(null);
  const [active, setActive] = useState(0);
  const [atStart, setAtStart] = useState(true);
  const [atEnd, setAtEnd] = useState(false);

  /** Width of one card plus the gap, measured rather than assumed. */
  const stride = useCallback(() => {
    const track = trackRef.current;
    if (!track) return 0;

    const cards = track.children;
    if (cards.length < 2) return track.clientWidth;

    return (cards[1] as HTMLElement).offsetLeft - (cards[0] as HTMLElement).offsetLeft;
  }, []);

  const syncPosition = useCallback(() => {
    const track = trackRef.current;
    if (!track) return;

    const step = stride();
    setActive(step > 0 ? Math.round(track.scrollLeft / step) : 0);
    setAtStart(track.scrollLeft <= 1);
    setAtEnd(track.scrollLeft >= track.scrollWidth - track.clientWidth - 1);
  }, [stride]);

  useEffect(() => {
    syncPosition();
    window.addEventListener("resize", syncPosition);
    return () => window.removeEventListener("resize", syncPosition);
  }, [syncPosition]);

  const scrollToIndex = (index: number) => {
    const track = trackRef.current;
    if (!track) return;

    const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    track.scrollTo({ left: index * stride(), behavior: prefersReduced ? "auto" : "smooth" });
  };

  const step = (direction: -1 | 1) => scrollToIndex(active + direction);

  // Nothing to show and nothing to explain — the section stays out of the page.
  if (items.length === 0) return null;

  return (
    <section id="gallery" className="section">
      <div className="section__head reveal">
        <span className="section__index">05</span>
        <h2 className="section__title">Project Gallery</h2>
        <p className="section__sub">Hardware, IoT builds &amp; work in the field</p>
      </div>

      <div className="carousel reveal">
        <button
          className="carousel__nav carousel__nav--prev"
          type="button"
          onClick={() => step(-1)}
          disabled={atStart}
          aria-label="Previous photos"
        >
          <iconify-icon icon="solar:alt-arrow-left-linear" />
        </button>

        <div
          className="carousel__track"
          ref={trackRef}
          onScroll={syncPosition}
          tabIndex={0}
          role="region"
          aria-label="Project photos"
        >
          {items.map((item) => (
            <figure className="gallery-card" key={item.id}>
              <div className="gallery-card__frame">
                <img src={item.image_url} alt={item.title} loading="lazy" />
              </div>
              <figcaption className="gallery-card__body">
                <h3>{item.title}</h3>
                {item.caption && (
                  <div className="rich-text" dangerouslySetInnerHTML={{ __html: item.caption }} />
                )}
              </figcaption>
            </figure>
          ))}
        </div>

        <button
          className="carousel__nav carousel__nav--next"
          type="button"
          onClick={() => step(1)}
          disabled={atEnd}
          aria-label="More photos"
        >
          <iconify-icon icon="solar:alt-arrow-right-linear" />
        </button>
      </div>

      {items.length > 1 && (
        <div className="carousel__dots">
          {items.map((item, index) => (
            <button
              key={item.id}
              type="button"
              className={index === active ? "is-active" : ""}
              onClick={() => scrollToIndex(index)}
              aria-label={`Go to photo ${index + 1}`}
              aria-current={index === active}
            />
          ))}
        </div>
      )}
    </section>
  );
}
