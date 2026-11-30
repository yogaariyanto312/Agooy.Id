import { BrowserRouter, Route, Routes } from "react-router-dom";
import DocumentsPage from "@/pages/DocumentsPage";
import LandingPage from "@/pages/LandingPage";

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/documents" element={<DocumentsPage />} />
        {/* Laravel's catch-all serves this shell for every non-API path, so
            anything unrecognised falls back to the one-page portfolio. */}
        <Route path="*" element={<LandingPage />} />
      </Routes>
    </BrowserRouter>
  );
}
