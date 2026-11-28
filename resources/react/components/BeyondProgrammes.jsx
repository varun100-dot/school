import React, { useEffect, useMemo, useState } from 'react';

const PATHWAY_COLORS = {
  '01': 'var(--color-error)',
  '02': 'var(--color-teal)',
  '03': 'var(--color-gold)',
  '04': 'var(--color-navy)',
};

export default function BeyondProgrammes({ programmes = [] }) {
  const [activeCategory, setActiveCategory] = useState('all');

  const categories = useMemo(() => {
    const list = [];
    programmes.forEach((p) => {
      if (p.category && !list.includes(p.category)) {
        list.push(p.category);
      }
    });
    return list;
  }, [programmes]);

  useEffect(() => {
    document.querySelectorAll('.zuvio-beyond-cat-trigger[data-beyond-cat]').forEach((btn) => {
      const isSelected = btn.getAttribute('data-beyond-cat') === activeCategory;
      btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });

    const onSelectCat = (e) => {
      const cat = e.detail && e.detail.category ? e.detail.category : 'all';
      setActiveCategory((prev) => (prev === cat ? 'all' : cat));
      const mount = document.getElementById('react-beyond-programmes');
      if (mount) {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        mount.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      }
    };

    window.addEventListener('zuvio:select-beyond-category', onSelectCat);
    return () => window.removeEventListener('zuvio:select-beyond-category', onSelectCat);
  }, [activeCategory]);

  const visibleProgrammes = useMemo(() => {
    if (activeCategory === 'all') return programmes;
    return programmes.filter((p) => p.category === activeCategory);
  }, [programmes, activeCategory]);

  return (
    <div className="zuvio-react-island" data-react-mounted="BeyondProgrammes">
      {activeCategory !== 'all' && (
        <div
          className="zuvio-curriculum-filter-bar"
          style={{ marginBottom: '2rem', borderRadius: 'var(--radius-md)' }}
          role="region"
          aria-label="Beyond programme category filter"
        >
          <div className="zuvio-curriculum-filter-inner">
            <div className="zuvio-curriculum-tabs" role="tablist" aria-label="Filter programmes by category">
              <button
                type="button"
                role="tab"
                aria-selected={activeCategory === 'all'}
                className={`zuvio-curriculum-tab${activeCategory === 'all' ? ' is-active' : ''}`}
                onClick={() => setActiveCategory('all')}
              >
                All Programmes ({programmes.length})
              </button>
              {categories.map((cat) => (
                <button
                  key={cat}
                  type="button"
                  role="tab"
                  aria-selected={activeCategory === cat}
                  className={`zuvio-curriculum-tab${activeCategory === cat ? ' is-active' : ''}`}
                  onClick={() => setActiveCategory(cat)}
                >
                  {cat}
                </button>
              ))}
            </div>
          </div>
        </div>
      )}

      {visibleProgrammes.map((p) => (
        <div key={p.id} className="beyond-program-section" id={p.id}>
          <div className="beyond-program-card">
            {/* Card Grid */}
            <div className="beyond-program-grid">
              {/* Left Column */}
              <div className="beyond-program-info-col">
                <span className="beyond-program-category">{p.category}</span>
                <h2 className="beyond-program-title">{p.title}</h2>
                <span className="beyond-program-tagline">{p.tagline}</span>

                {/* Metadata pills */}
                <div className="beyond-metadata-grid">
                  <div className="beyond-metadata-item">
                    <span className="beyond-metadata-label">Grades</span>
                    <span className="beyond-metadata-val">{p.grades}</span>
                  </div>
                  <div className="beyond-metadata-item">
                    <span className="beyond-metadata-label">Format</span>
                    <span className="beyond-metadata-val">{p.format}</span>
                  </div>
                  <div className="beyond-metadata-item">
                    <span className="beyond-metadata-label">Level</span>
                    <span className="beyond-metadata-val">{p.level}</span>
                  </div>
                </div>

                <h4 className="beyond-program-purpose-title">Course Purpose</h4>
                <p className="beyond-program-purpose">{p.purpose}</p>
              </div>

              {/* Right Column: Image */}
              <div className="beyond-program-media-col">
                <div className="beyond-program-image-wrapper">
                  <img
                    src={p.image_src || p.image}
                    alt={p.title}
                    className="beyond-program-image"
                    loading="lazy"
                  />
                </div>
              </div>
            </div>

            {/* Pathways */}
            <div className="beyond-pathways-container">
              <h4 className="beyond-pathways-title">Pathways</h4>
              <div className="beyond-pathways-grid">
                {Object.entries(p.pathways || {}).map(([num, pathName]) => {
                  const borderColor = PATHWAY_COLORS[num] || 'var(--color-teal)';
                  return (
                    <div
                      key={num}
                      className="beyond-pathway-card"
                      style={{ borderTopColor: borderColor }}
                    >
                      <span className="beyond-pathway-num" style={{ color: borderColor }}>
                        {num}
                      </span>
                      <span className="beyond-pathway-name">{pathName}</span>
                    </div>
                  );
                })}
              </div>
            </div>

            {/* Navy Panel */}
            <div className="beyond-navy-panel">
              <div className="beyond-navy-panel-col beyond-navy-col-left">
                <h5 className="beyond-panel-sec-title">WHAT LEARNERS GAIN</h5>
                <ul className="beyond-panel-list">
                  {(p.gains || []).map((gain, gIdx) => (
                    <li key={gIdx} className="beyond-panel-item">{gain}</li>
                  ))}
                </ul>
                <div className="beyond-capsule-badge">{p.closing}</div>
              </div>

              <div className="beyond-navy-panel-col beyond-navy-col-right">
                <h5 className="beyond-panel-sec-title">THE COURSE OFFERS</h5>
                <ul className="beyond-panel-list">
                  {(p.offers || []).map((offer, oIdx) => (
                    <li key={oIdx} className="beyond-panel-item">{offer}</li>
                  ))}
                </ul>
              </div>
            </div>
          </div>
        </div>
      ))}
    </div>
  );
}
