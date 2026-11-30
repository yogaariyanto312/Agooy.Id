import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import AmbientBackground from "@/components/AmbientBackground";
import SiteInteractions from "@/components/SiteInteractions";
import { getDocuments, type DocumentCategory, type DocumentItem, type DocumentsData } from "@/lib/api";

const GROUPS: { key: DocumentCategory; title: string; icon: string }[] = [
  { key: "cv", title: "Curriculum Vitae", icon: "solar:user-id-bold" },
  { key: "cover_letter", title: "Cover Letter", icon: "solar:letter-bold" },
  { key: "certificate", title: "Certificates", icon: "solar:diploma-verified-bold" },
];

function DocumentCard({ document, icon }: { document: DocumentItem; icon: string }) {
  return (
    <article className="doc-card reveal">
      <span className="doc-card__icon" aria-hidden="true">
        <iconify-icon icon={icon} />
      </span>
      <div className="doc-card__body">
        <h3 className="doc-card__title">{document.title}</h3>
        {document.description && (
          <div className="doc-card__desc rich-text" dangerouslySetInnerHTML={{ __html: document.description }} />
        )}
        <p className="doc-card__meta">
          <span>{document.file_type}</span>
          {document.issued_at && <span>{document.issued_at}</span>}
        </p>
      </div>
      <a
        className="btn btn--primary doc-card__action"
        href={document.view_url}
        target="_blank"
        rel="noopener noreferrer"
      >
        <iconify-icon icon="solar:eye-bold" /> Open
      </a>
    </article>
  );
}

export default function DocumentsPage() {
  const [data, setData] = useState<DocumentsData | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    let cancelled = false;

    getDocuments()
      .then((result) => {
        if (!cancelled) setData(result);
      })
      .catch(() => {
        if (!cancelled) setError("Failed to load documents. Please refresh.");
      });

    return () => {
      cancelled = true;
    };
  }, []);

  useEffect(() => {
    if (data) window.document.title = `Documents — ${data.owner.name}`;
  }, [data]);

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

  const groups = GROUPS.filter((group) => data.documents[group.key]?.length);

  return (
    <>
      <AmbientBackground />
      <SiteInteractions />

      <main className="section docs">
        <header className="docs__head reveal">
          <Link className="docs__back" to="/">
            <iconify-icon icon="solar:arrow-left-linear" /> Back to portfolio
          </Link>
          <span className="section__index">DOCUMENTS</span>
          <h1 className="section__title">{data.owner.name}</h1>
          <p className="section__sub">CV, cover letter &amp; certificates — open any of them right here.</p>
        </header>

        {groups.length === 0 ? (
          <p className="docs__empty">No documents have been published yet.</p>
        ) : (
          groups.map((group) => (
            <section className="docs__group" key={group.key}>
              <h2 className="docs__group-title reveal">
                <iconify-icon icon={group.icon} /> {group.title}
                <span className="docs__count">{data.documents[group.key].length}</span>
              </h2>
              <div className="docs__grid">
                {data.documents[group.key].map((item) => (
                  <DocumentCard document={item} icon={group.icon} key={item.id} />
                ))}
              </div>
            </section>
          ))
        )}
      </main>

      <footer className="docs__footer">
        <span>
          © {new Date().getFullYear()} {data.owner.name} — {data.owner.role}
        </span>
      </footer>
    </>
  );
}
