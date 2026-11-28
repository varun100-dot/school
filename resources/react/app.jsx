import React from 'react';
import { createRoot } from 'react-dom/client';
import './styles/react-components.css';
import CurriculumExplorer from './components/CurriculumExplorer.jsx';
import FAQAccordion from './components/FAQAccordion.jsx';
import BeyondGallery from './components/BeyondGallery.jsx';
import BeyondClubs from './components/BeyondClubs.jsx';
import BeyondProgrammes from './components/BeyondProgrammes.jsx';
import FeeExplorer from './components/FeeExplorer.jsx';
import EligibilityExplorer from './components/EligibilityExplorer.jsx';

const ISLANDS = {
  CurriculumExplorer,
  FAQAccordion,
  BeyondGallery,
  BeyondClubs,
  BeyondProgrammes,
  FeeExplorer,
  EligibilityExplorer,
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

function mountIslands() {
  const containers = document.querySelectorAll('[data-react-island]');
  containers.forEach((el) => {
    if (el.dataset.reactBooted === '1') return;
    const name = el.getAttribute('data-react-island');
    const Component = ISLANDS[name];
    if (!Component) return;

    const props = parseIslandProps(el);
    el.dataset.reactBooted = '1';
    const root = createRoot(el);
    root.render(<Component {...props} />);
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', mountIslands);
} else {
  mountIslands();
}
