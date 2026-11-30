import React from 'react';
import { createRoot } from 'react-dom/client';
import './styles/react-components.css';

// Route-level code-split React island loaders.
// Each page only downloads the chunk for the island(s) present in its DOM,
// while preserving the server-rendered PHP fallback HTML until the chunk loads.
const ISLAND_LOADERS = {
  CurriculumExplorer: () => import('./components/CurriculumExplorer.jsx'),
  FAQAccordion: () => import('./components/FAQAccordion.jsx'),
  BeyondGallery: () => import('./components/BeyondGallery.jsx'),
  BeyondClubs: () => import('./components/BeyondClubs.jsx'),
  BeyondProgrammes: () => import('./components/BeyondProgrammes.jsx'),
  FeeExplorer: () => import('./components/FeeExplorer.jsx'),
  EligibilityExplorer: () => import('./components/EligibilityExplorer.jsx'),
};

function parseIslandProps(el) {
  const dataScriptId = el.getAttribute('data-props-id');
  if (dataScriptId) {
    const scriptEl = document.getElementById(dataScriptId);
    if (scriptEl && scriptEl.textContent) {
      try {
        return JSON.parse(scriptEl.textContent);
      } catch (err) {
        console.error(`[React Island] Invalid JSON props in #${dataScriptId}:`, err);
      }
    }
  }
  return {};
}

async function mountIsland(el) {
  if (el.dataset.reactBooted === '1') return;
  const name = el.getAttribute('data-react-island');
  const loader = ISLAND_LOADERS[name];
  if (!loader) return;

  el.dataset.reactBooted = '1';
  const props = parseIslandProps(el);

  try {
    const mod = await loader();
    const Component = mod && mod.default ? mod.default : null;
    if (!Component) return;
    const root = createRoot(el);
    root.render(<Component {...props} />);
  } catch (err) {
    console.error(`[React Island] Failed to load "${name}":`, err);
    // Keep server-rendered PHP fallback intact on load failure
  }
}

function mountIslands() {
  const containers = document.querySelectorAll('[data-react-island]');
  containers.forEach((el) => {
    mountIsland(el);
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', mountIslands);
} else {
  mountIslands();
}
