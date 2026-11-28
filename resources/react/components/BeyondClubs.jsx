import React, { useMemo, useState } from 'react';

const STAGE_FILTERS = [
  { key: 'all', label: 'All Clubs' },
  { key: 'foundational', label: 'Foundational Stage (KG–Gr 2)' },
  { key: 'prep_mid', label: 'Preparatory & Middle (Gr 3–8)' },
  { key: 'middle', label: 'Middle School (Gr 6–8)' },
];

export default function BeyondClubs({ clubs = [] }) {
  const publishedClubs = useMemo(
    () => clubs.filter((c) => !!c.is_published),
    [clubs]
  );

  const [activeStage, setActiveStage] = useState('all');

  const filteredClubs = useMemo(() => {
    if (activeStage === 'all') return publishedClubs;
    return publishedClubs.filter((c) => {
      const s = c.stage_key || 'all';
      return s === activeStage || s === 'all';
    });
  }, [publishedClubs, activeStage]);

  const handleEnquire = (e) => {
    e.preventDefault();
    if (typeof window.openCallbackModal === 'function') {
      window.openCallbackModal();
    }
  };

  return (
    <div className="zuvio-react-island" data-react-mounted="BeyondClubs">
      <div className="text-center" style={{ maxWidth: '750px', margin: '0 auto 3rem auto' }}>
        <span
          style={{
            fontSize: '0.85rem',
            fontWeight: 700,
            color: 'var(--color-gold)',
            textTransform: 'uppercase',
            letterSpacing: '2px',
          }}
        >
          Stage-Wise Structure
        </span>
        <h2
          style={{
            fontSize: '2.35rem',
            color: 'var(--color-navy)',
            marginTop: '0.5rem',
            fontFamily: 'var(--font-primary)',
          }}
        >
          Explore Co-Curricular Clubs
        </h2>
        <p style={{ color: 'var(--color-muted)', fontSize: '1.05rem', lineHeight: 1.6, marginTop: '0.75rem' }}>
          Conducted by specialist artists, master coaches, and industry mentors in safe, live interactive small-group cohorts.
        </p>

        {/* Stage Filter Buttons */}
        <div
          style={{ display: 'flex', gap: '0.5rem', justifyContent: 'center', flexWrap: 'wrap', marginTop: '2rem' }}
          role="group"
          aria-label="Filter clubs by stage"
        >
          {STAGE_FILTERS.map((f) => {
            const isActive = activeStage === f.key;
            const label = f.key === 'all' ? `${f.label} (${publishedClubs.length})` : f.label;
            return (
              <button
                key={f.key}
                type="button"
                className={`stage-filter-btn${isActive ? ' active' : ''}`}
                aria-pressed={isActive}
                onClick={() => setActiveStage(f.key)}
              >
                {label}
              </button>
            );
          })}
        </div>
      </div>

      {/* Grid of Clubs */}
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(320px, 1fr))', gap: '1.75rem' }}>
        {filteredClubs.map((club, idx) => (
          <div
            key={club.id ?? idx}
            className="club-card"
            data-stage={club.stage_key || 'all'}
            style={{
              background: '#FFFFFF',
              borderRadius: 'var(--radius-lg)',
              padding: '2.25rem',
              border: '1.5px solid rgba(6, 43, 99, 0.16)',
              boxShadow: 'var(--shadow-sm)',
              display: 'flex',
              flexDirection: 'column',
              justifyContent: 'space-between',
              transition: 'transform 0.2s, box-shadow 0.2s',
            }}
          >
            <div>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', marginBottom: '1.25rem' }}>
                <span style={{ fontSize: '2.4rem', lineHeight: 1 }}>{club.icon}</span>
                <span
                  style={{
                    backgroundColor: 'var(--color-surface-warm)',
                    color: 'var(--color-navy)',
                    border: '1px solid rgba(6, 43, 99, 0.12)',
                    fontSize: '0.75rem',
                    fontWeight: 700,
                    padding: '0.3rem 0.75rem',
                    borderRadius: '12px',
                    textTransform: 'uppercase',
                  }}
                >
                  {club.stage}
                </span>
              </div>
              <h3
                style={{
                  fontSize: '1.35rem',
                  color: 'var(--color-navy)',
                  fontFamily: 'var(--font-primary)',
                  marginBottom: '0.75rem',
                  fontWeight: 700,
                }}
              >
                {club.title}
              </h3>
              <p style={{ color: 'var(--color-text)', fontSize: '0.92rem', lineHeight: 1.6, marginBottom: '1.25rem' }}>
                {club.desc}
              </p>
            </div>
            <div
              style={{
                borderTop: '1px dashed rgba(6, 43, 99, 0.12)',
                paddingTop: '1rem',
                display: 'flex',
                justifyContent: 'space-between',
                alignItems: 'center',
              }}
            >
              <span style={{ fontSize: '0.82rem', color: 'var(--color-muted)', fontWeight: 500 }}>
                🗓️ {club.schedule}
              </span>
              <a
                href="#callback"
                onClick={handleEnquire}
                style={{ color: 'var(--color-teal)', fontWeight: 700, fontSize: '0.85rem', textDecoration: 'none' }}
              >
                Enquire &rarr;
              </a>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
