import React, { useState } from 'react';

export default function EligibilityExplorer({ stages = [] }) {
  const [selectedIdx, setSelectedIdx] = useState(null);

  const toggleRow = (idx) => {
    setSelectedIdx((prev) => (prev === idx ? null : idx));
  };

  return (
    <div className="zuvio-react-island" data-react-mounted="EligibilityExplorer">
      <div
        style={{
          backgroundColor: '#FFFFFF',
          borderRadius: 'var(--radius-lg)',
          boxShadow: 'var(--shadow-sm)',
          overflow: 'hidden',
          border: '1.5px solid rgba(6, 43, 99, 0.16)',
          maxWidth: '1000px',
          margin: '0 auto',
        }}
      >
        <table
          style={{
            width: '100%',
            borderCollapse: 'collapse',
            textAlign: 'left',
            fontSize: '0.95rem',
          }}
        >
          <thead>
            <tr
              style={{
                backgroundColor: 'var(--color-navy-dark)',
                color: '#FFFFFF',
                fontFamily: 'var(--font-primary)',
              }}
            >
              <th style={{ padding: '1.1rem 1.5rem' }}>Stage</th>
              <th style={{ padding: '1.1rem 1.5rem' }}>Grade / Class</th>
              <th style={{ padding: '1.1rem 1.5rem' }}>Recommended Age</th>
              <th style={{ padding: '1.1rem 1.5rem' }}>Daily Live Classes</th>
              <th style={{ padding: '1.1rem 1.5rem' }}>Pedagogical Focus</th>
            </tr>
          </thead>
          <tbody style={{ color: 'var(--color-text)' }}>
            {stages.map((row, i) => {
              const isSelected = selectedIdx === i;
              const baseBg = i % 2 === 1 ? 'var(--color-surface-warm)' : undefined;
              return (
                <tr
                  key={row.id ?? row.stage ?? i}
                  className={`zuvio-interactive-row${isSelected ? ' is-selected' : ''}`}
                  tabIndex={0}
                  aria-selected={isSelected}
                  onClick={() => toggleRow(i)}
                  onKeyDown={(e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                      e.preventDefault();
                      toggleRow(i);
                    }
                  }}
                  style={{
                    borderBottom: '1px solid var(--color-border)',
                    backgroundColor: isSelected ? 'var(--pastel-blue)' : baseBg,
                    cursor: 'pointer',
                  }}
                >
                  <td style={{ padding: '1.15rem 1.5rem', fontWeight: 700, color: 'var(--color-navy)' }}>
                    {row.stage}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', fontWeight: 600, color: 'var(--color-teal)' }}>
                    {row.grades}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', fontWeight: 600 }}>
                    {row.age}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', color: 'var(--color-text)' }}>
                    {row.duration}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', fontSize: '0.88rem', color: 'var(--color-muted)' }}>
                    {row.focus || 'Core curriculum inquiry'}
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>
    </div>
  );
}
