import { useEffect, useState } from "react";
import AmbientBackground from "@/components/AmbientBackground";
import SiteInteractions from "@/components/SiteInteractions";
import Nav from "@/components/Nav";
import Hero from "@/components/Hero";
import About from "@/components/About";
import Experience from "@/components/Experience";
import Skills from "@/components/Skills";
import Projects from "@/components/Projects";
import Gallery from "@/components/Gallery";
import Building from "@/components/Building";
import Highlights from "@/components/Highlights";
import Contact from "@/components/Contact";
import Footer from "@/components/Footer";
import { getPortfolio, type PortfolioData } from "@/lib/api";

export default function LandingPage() {
  const [data, setData] = useState<PortfolioData | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    let cancelled = false;

    getPortfolio()
      .then((result) => {
        if (!cancelled) setData(result);
      })
      .catch(() => {
        if (!cancelled) setError("Failed to load portfolio data. Please refresh.");
      });

    return () => {
      cancelled = true;
    };
  }, []);

  if (error) {
    return (
      <div className="app-status" role="alert">
        {error}
      </div>
    );
  }

  if (!data) {
    return (
      <div className="app-status" aria-live="polite">
        Loading…
      </div>
    );
  }

  return (
    <>
      <AmbientBackground />
      <SiteInteractions />

      <a className="skip-link" href="#hero">
        Skip to content
      </a>

      <div className="scroll-progress" aria-hidden="true">
        <span id="progress-bar"></span>
      </div>

      <Nav settings={data.settings} />

      <main>
        <Hero settings={data.settings} hasDocuments={data.has_documents} />
        <About settings={data.settings} />
        <Experience experiences={data.experiences} />
        <Skills skills={data.skills} techStack={data.tech_stack} />
        <Projects projects={data.projects} />
        <Gallery items={data.gallery} />
        <Building items={data.building} />
        <Highlights highlights={data.highlights} />
        <Contact settings={data.settings} />
      </main>

      <Footer settings={data.settings} />
    </>
  );
}
