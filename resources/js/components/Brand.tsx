import type { SiteSettings } from "@/lib/api";
import markY from "@/assets/mark-y.png";

/** Splits "Agoy.id" so the dot can carry the accent colour. */
function renderBrandName(brand: string) {
  const lastDot = brand.lastIndexOf(".");

  if (lastDot === -1) return brand;

  return (
    <>
      {brand.slice(0, lastDot)}
      <span className="accent">.</span>
      {brand.slice(lastDot + 1)}
    </>
  );
}

/**
 * The mark and wordmark, shared by the navbar and the footer so the two can
 * never drift apart. Pass a class name for placement-specific sizing.
 */
export default function Brand({ settings, className }: { settings: SiteSettings; className?: string }) {
  return (
    <a className={className ? `brand ${className}` : "brand"} href="#hero" aria-label={`${settings.name} — home`}>
      <span className="brand__mark">
        <img src={markY} alt="" />
      </span>
      <span className="brand__name">{renderBrandName(settings.nav.brand)}</span>
    </a>
  );
}
