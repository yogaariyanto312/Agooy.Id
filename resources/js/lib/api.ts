export type SiteSettings = {
  name: string;
  role: string;
  avatar_url: string | null;
  hero: {
    eyebrow: string;
    title_line_1: string;
    title_line_2: string;
    title_highlight: string;
    lead: string;
  };
  stats: {
    years: number;
    projects: number;
    tech: number;
    commitment_percent: number;
  };
  profile: {
    quote: string;
  };
  about: {
    paragraph_1: string;
    paragraph_2: string;
    philosophy_quote: string;
    soft_skills: string[];
  };
  footer: {
    quote: string;
  };
  contact: {
    email: string | null;
    github_url: string | null;
    instagram_url: string | null;
    linkedin_url: string | null;
  };
  nav: {
    brand: string;
    cta_label: string;
    links: { href: string; label: string }[];
  };
};

export type Experience = {
  id: number;
  title: string;
  organization: string;
  period_label: string;
  tag: string | null;
  description: string;
};

export type Skill = {
  id: number;
  icon: string;
  title: string;
  meta: string;
  description: string;
};

export type TechStackItem = {
  id: number;
  name: string;
  icon: string;
};

export type Project = {
  id: number;
  title: string;
  description: string;
  cover_icon: string | null;
  cover_image_url: string | null;
  status_label: string;
  is_live: boolean;
  tags: string[];
  demo_url: string | null;
  code_url: string | null;
};

export type BuildingItem = {
  id: number;
  title: string;
  description: string;
  icon: string;
  progress_percent: number;
  state: "in_progress" | "planning" | "concept";
};

export type HighlightItem = {
  id: number;
  category: "open_source" | "certificate" | "learning";
  title: string;
  description: string;
  url: string | null;
};

export type GalleryItem = {
  id: number;
  image_url: string;
  title: string;
  caption: string | null;
};

export type PortfolioData = {
  settings: SiteSettings;
  has_documents: boolean;
  experiences: Experience[];
  skills: Skill[];
  tech_stack: TechStackItem[];
  projects: Project[];
  gallery: GalleryItem[];
  building: BuildingItem[];
  highlights: {
    open_source: HighlightItem[];
    certificate: HighlightItem[];
    learning: HighlightItem[];
  };
};

export type DocumentCategory = "cv" | "cover_letter" | "certificate";

/** Named DocumentItem so it doesn't collide with the DOM's global Document. */
export type DocumentItem = {
  id: number;
  category: DocumentCategory;
  title: string;
  description: string | null;
  issued_at: string | null;
  file_type: string;
  view_url: string;
};

export type DocumentsData = {
  owner: {
    name: string;
    role: string;
  };
  documents: Record<DocumentCategory, DocumentItem[]>;
};

export async function getPortfolio(): Promise<PortfolioData> {
  const response = await fetch("/api/portfolio", {
    headers: { Accept: "application/json" },
  });

  if (!response.ok) {
    throw new Error(`Failed to load portfolio data (${response.status})`);
  }

  return response.json();
}

export async function getDocuments(): Promise<DocumentsData> {
  const response = await fetch("/api/documents", {
    headers: { Accept: "application/json" },
  });

  if (!response.ok) {
    throw new Error(`Failed to load documents (${response.status})`);
  }

  return response.json();
}
