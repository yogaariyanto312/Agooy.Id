import type { SiteSettings } from "@/lib/api";
import Brand from "@/components/Brand";
import NavGlassFilter from "@/components/NavGlassFilter";

export default function Nav({ settings }: { settings: SiteSettings }) {
    const links = settings.nav.links;

    return (
        <>
            <NavGlassFilter />
            <header className="nav" id="nav">
                <nav className="nav__inner" aria-label="Primary">
                    <Brand settings={settings} className="nav__brand" />
                    <ul className="nav__links">
                        {links.map((link) => (
                            <li key={link.href}>
                                <a href={link.href}>{link.label}</a>
                            </li>
                        ))}
                    </ul>
                    <div className="nav__actions">
                        <a className="btn btn--ghost nav__cta" href="#contact">
                            {settings.nav.cta_label}
                        </a>
                        <button
                            className="nav__burger"
                            id="nav-burger"
                            aria-label="Open menu"
                            aria-expanded="false"
                            type="button"
                        >
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </nav>
            </header>

            <div className="mobile-menu" id="mobile-menu" aria-hidden="true">
                {links.map((link) => (
                    <a key={link.href} href={link.href}>
                        {link.label}
                    </a>
                ))}
            </div>
        </>
    );
}
