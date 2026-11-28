import React, { useState } from 'react';

export default function FeeExplorer({ tiers = [] }) {
  const [selectedIdx, setSelectedIdx] = useState(null);

  const toggleRow = (idx) => {
    setSelectedIdx((prev) => (prev === idx ? null : idx));
  };

  return (
    <div className="zuvio-react-island" data-react-mounted="FeeExplorer">
      <div
        style={{
          backgroundColor: '#FFFFFF',
          borderRadius: 'var(--radius-lg)',
          boxShadow: 'var(--shadow-sm)',
          overflowX: 'auto',
          border: '1.5px solid rgba(6, 43, 99, 0.16)',
          maxWidth: '1060px',
          margin: '0 auto',
        }}
      >
        <table
          style={{
            width: '100%',
            borderCollapse: 'collapse',
            textAlign: 'left',
            fontSize: '0.95rem',
            minWidth: '700px',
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
              <th style={{ padding: '1.15rem 1.5rem' }}>Grade / Level</th>
              <th style={{ padding: '1.15rem 1.5rem' }}>
                Registration Fee
                <br />
                <span style={{ fontSize: '0.75rem', opacity: 0.85, fontWeight: 'normal' }}>(One Time)</span>
              </th>
              <th style={{ padding: '1.15rem 1.5rem' }}>
                Admission Fee
                <br />
                <span style={{ fontSize: '0.75rem', opacity: 0.85, fontWeight: 'normal' }}>(One Time)</span>
              </th>
              <th style={{ padding: '1.15rem 1.5rem' }}>
                Tuition Fees
                <br />
                <span style={{ fontSize: '0.75rem', opacity: 0.85, fontWeight: 'normal' }}>(Per Quarter Q1–Q4)</span>
              </th>
              <th style={{ padding: '1.15rem 1.5rem' }}>
                Total Fees
                <br />
                <span style={{ fontSize: '0.75rem', opacity: 0.85, fontWeight: 'normal' }}>(Annual Total)</span>
              </th>
            </tr>
          </thead>
          <tbody style={{ color: 'var(--color-text)' }}>
            {tiers.map((row, i) => {
              const isSelected = selectedIdx === i;
              const baseBg = i % 2 === 1 ? 'var(--color-surface-warm)' : undefined;
              return (
                <tr
                  key={row.id ?? row.grade ?? i}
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
                    {row.grade}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', fontWeight: 600 }}>
                    ₹{row.reg_fee}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', fontWeight: 600 }}>
                    ₹{row.adm_fee}
                  </td>
                  <td style={{ padding: '1.15rem 1.5rem', fontWeight: 700, color: 'var(--color-teal)' }}>
                    ₹{row.tuition_q}
                  </td>
                  <td
                    style={{
                      padding: '1.15rem 1.5rem',
                      fontWeight: 800,
                      color: 'var(--color-navy-dark)',
                      fontSize: '1.05rem',
                    }}
                  >
                    ₹{row.total_annual}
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
