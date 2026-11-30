import { useEffect, useState } from "react";

/**
 * Tracks a media query and re-renders when it flips, so a component can leave
 * expensive markup out of the tree entirely rather than hiding it with CSS.
 */
export function useMediaQuery(query: string): boolean {
  const [matches, setMatches] = useState(() => window.matchMedia(query).matches);

  useEffect(() => {
    const list = window.matchMedia(query);
    const onChange = () => setMatches(list.matches);

    // Re-read on mount: the viewport may have changed between the initial
    // render and the effect running.
    onChange();
    list.addEventListener("change", onChange);

    return () => list.removeEventListener("change", onChange);
  }, [query]);

  return matches;
}

/**
 * Phones, and anyone who has asked for less motion.
 *
 * The 767px edge matches the viewport tiers in AmbientBackground, where
 * "mobile" ends and "tablet" begins.
 */
export const LIGHT_EFFECTS_QUERY = "(max-width: 767px), (prefers-reduced-motion: reduce)";
