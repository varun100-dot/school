import React, { useEffect, useState } from 'react';

export default function CurriculumExplorer({ stages = [] }) {
  const [activeStage, setActiveStage] = useState('all');

  useEffect(() => {
    const syncJourneyButtons = (selectedId) => {
      document.querySelectorAll('.zuvio-stage-trigger[data-stage-id]').forEach((btn) => {
        const isSelected = btn.getAttribute('data-stage-id') === selectedId;
        btn.classList.toggle('is-selected', isSelected);
        btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
      });
    };

    syncJourneyButtons(activeStage);

    const onSelectStage = (e) => {
      const targetId = e.detail && e.detail.stageId ? e.detail.stageId : 'all';
      setActiveStage((prev) => (prev === targetId ? 'all' : targetId));
      const mount = document.getElementById('react-curriculum-explorer');
      if (mount) {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        mount.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      }
    };

    window.addEventListener('zuvio:select-curriculum-stage', onSelectStage);
    return () => window.removeEventListener('zuvio:select-curriculum-stage', onSelectStage);
  }, [activeStage]);

  const visibleStages = activeStage === 'all'
    ? stages
    : stages.filter((s) => s.id === activeStage);

  return (
    <div className="zuvio-react-island" data-react-mounted="CurriculumExplorer">
      {activeStage !== 'all' && (
        <div className="zuvio-curriculum-filter-bar" role="region" aria-label="Curriculum stage filter">
          <div className="zuvio-curriculum-filter-inner">
            <div className="zuvio-curriculum-tabs" role="tablist" aria-label="Select curriculum stage">
              <button
                type="button"
                role="tab"
                aria-selected={activeStage === 'all'}
                className={`zuvio-curriculum-tab${activeStage === 'all' ? ' is-active' : ''}`}
                onClick={() => setActiveStage('all')}
              >
                All Stages (K–8)
              </button>
              {stages.map((stage) => (
                <button
                  key={stage.id}
                  type="button"
                  role="tab"
                  aria-selected={activeStage === stage.id}
                  className={`zuvio-curriculum-tab${activeStage === stage.id ? ' is-active' : ''}`}
                  onClick={() => setActiveStage(stage.id)}
                >
                  {stage.tabLabel}
                </button>
              ))}
            </div>
          </div>
        </div>
      )}

      {visibleStages.map((stage) => (
        <section key={stage.id} id={`stage-${stage.id}`} className={`curriculum-section ${stage.bgClass}`}>
          <div className="curriculum-container">
            <div className="curriculum-section-header">
              <h2 className="curriculum-section-title">{stage.title}</h2>
              <p className="curriculum-section-subtitle">{stage.subtitle}</p>
            </div>

            <div className="curriculum-body">
              <p style={{ margin: 0 }}>{stage.description}</p>
            </div>

            {stage.primaryGrid && (
              <div style={{ marginBottom: '28px' }}>
                <h3 className="curriculum-grid-title" style={{ marginBottom: '16px', textTransform: 'uppercase' }}>
                  {stage.primaryGrid.heading}
                </h3>
                <div className={`curriculum-grid ${stage.primaryGrid.gridClass || 'curriculum-grid-3'}`}>
                  {stage.primaryGrid.items.map((item, idx) => (
                    <div
                      key={idx}
                      className="curriculum-grid-cell"
                      style={item.span ? { gridColumn: `span ${item.span}` } : undefined}
                    >
                      <span className="curriculum-grid-title" style={{ margin: 0 }}>{item.title}</span>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {stage.secondaryGrid && (
              <div style={{ marginBottom: '28px' }}>
                <h3 className="curriculum-grid-title" style={{ marginBottom: '16px', textTransform: 'uppercase' }}>
                  {stage.secondaryGrid.heading}
                </h3>
                <div className={`curriculum-grid ${stage.secondaryGrid.gridClass || 'curriculum-grid-3'}`}>
                  {stage.secondaryGrid.items.map((item, idx) => (
                    <div
                      key={idx}
                      className="curriculum-grid-cell"
                      style={item.span ? { gridColumn: `span ${item.span}` } : undefined}
                    >
                      {item.desc ? (
                        <>
                          <h4 className="curriculum-grid-title">{item.title}</h4>
                          <p className="curriculum-grid-desc">{item.desc}</p>
                        </>
                      ) : (
                        <span className="curriculum-grid-title" style={{ margin: 0 }}>{item.title}</span>
                      )}
                    </div>
                  ))}
                </div>
              </div>
            )}

            {stage.dualCards && (
              <div className="curriculum-grid curriculum-grid-2">
                <div
                  className="curriculum-grid-cell"
                  style={{
                    background: 'var(--pastel-blue)',
                    borderColor: 'rgba(10, 137, 152, 0.2)',
                    borderTop: '4px solid var(--color-teal)',
                    borderLeft: 'none',
                    borderRight: 'none',
                    borderBottom: 'none',
                  }}
                >
                  <h4
                    className="curriculum-grid-title"
                    style={{
                      borderBottom: '1.5px solid rgba(10, 137, 152, 0.15)',
                      paddingBottom: '10px',
                      marginBottom: '12px',
                      textTransform: 'uppercase',
                      display: 'flex',
                      alignItems: 'center',
                      gap: '8px',
                    }}
                  >
                    <span>🌟</span> {stage.dualCards.leftTitle}
                  </h4>
                  <div style={{ display: 'flex', flexWrap: 'wrap', gap: '8px', marginBottom: '12px' }}>
                    {stage.dualCards.leftPills.map((pill, idx) => (
                      <span
                        key={idx}
                        style={{
                          background: 'var(--color-white)',
                          color: 'var(--color-teal)',
                          padding: '4px 12px',
                          borderRadius: '20px',
                          fontSize: '13px',
                          fontWeight: 600,
                          border: '1px solid rgba(10, 137, 152, 0.15)',
                        }}
                      >
                        {pill}
                      </span>
                    ))}
                  </div>
                </div>

                <div
                  className="curriculum-grid-cell"
                  style={{
                    background: 'var(--pastel-yellow)',
                    borderColor: 'rgba(217, 164, 65, 0.2)',
                    borderTop: '4px solid var(--color-gold)',
                    borderLeft: 'none',
                    borderRight: 'none',
                    borderBottom: 'none',
                  }}
                >
                  <h4
                    className="curriculum-grid-title"
                    style={{
                      borderBottom: '1.5px solid rgba(217, 164, 65, 0.15)',
                      paddingBottom: '10px',
                      marginBottom: '12px',
                      textTransform: 'uppercase',
                      display: 'flex',
                      alignItems: 'center',
                      gap: '8px',
                    }}
                  >
                    <span>🎯</span> {stage.dualCards.rightTitle}
                  </h4>
                  <div style={{ display: 'flex', flexWrap: 'wrap', gap: '8px', marginBottom: '12px' }}>
                    {stage.dualCards.rightPills.map((pill, idx) => (
                      <span
                        key={idx}
                        style={{
                          background: 'var(--color-white)',
                          color: '#B98721',
                          padding: '4px 12px',
                          borderRadius: '20px',
                          fontSize: '13px',
                          fontWeight: 600,
                          border: '1px solid rgba(217, 164, 65, 0.15)',
                        }}
                      >
                        {pill}
                      </span>
                    ))}
                  </div>
                </div>
              </div>
            )}

            {stage.editorial && (
              <div className="curriculum-editorial-block">
                <h4>{stage.editorial.heading}</h4>
                <p>{stage.editorial.text}</p>
              </div>
            )}

            {stage.keyOutcomes && (
              <div className="curriculum-body" style={{ marginBottom: 0 }}>
                <strong style={{ color: 'var(--color-navy-dark)' }}>Key Outcomes:</strong> {stage.keyOutcomes}
              </div>
            )}

            {stage.illustration && (
              <div className="curriculum-process-box">
                <div className="curriculum-process-title">{stage.illustration.title}</div>
                <div className="curriculum-process-strip curriculum-grid-5">
                  {stage.illustration.blocks.map((blk, idx) => (
                    <div key={idx} className={`curriculum-process-block ${blk.bgClass}`}>
                      {blk.label}
                    </div>
                  ))}
                </div>
              </div>
            )}
          </div>
        </section>
      ))}
    </div>
  );
}
