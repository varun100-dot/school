import React, { useMemo, useState } from 'react';

function renderMultiline(text) {
  const parts = String(text || '').split('\n');
  return parts.map((line, i) => (
    <React.Fragment key={i}>
      {line}
      {i < parts.length - 1 ? <br /> : null}
    </React.Fragment>
  ));
}

export default function FAQAccordion({
  faqs = [],
  layout = '2col',
  showCategories = false,
  initialOpenFirst = true,
  searchPlaceholder = 'Type a keyword to filter questions (e.g. CBSE, timings, screen time, assessment)...',
}) {
  const [searchQuery, setSearchQuery] = useState('');
  const [activeCategory, setActiveCategory] = useState('All');
  const [openMap, setOpenMap] = useState(() => {
    if (initialOpenFirst && faqs.length > 0) {
      return { [faqs[0].id ?? 0]: true };
    }
    return {};
  });

  const categories = useMemo(() => {
    if (!showCategories) return ['All'];
    const list = ['All'];
    faqs.forEach((f) => {
      const cat = f.category || 'General';
      if (!list.includes(cat)) list.push(cat);
    });
    return list;
  }, [faqs, showCategories]);

  const indexedFaqs = useMemo(
    () => faqs.map((faq, idx) => ({ ...faq, _origIdx: idx, _key: faq.id ?? idx })),
    [faqs]
  );

  const filteredFaqs = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    return indexedFaqs.filter((faq) => {
      const cat = faq.category || 'General';
      const matchesCat = !showCategories || activeCategory === 'All' || cat === activeCategory;
      if (!matchesCat) return false;
      if (!q) return true;
      const haystack = `${faq.question || ''} ${faq.answer || ''} ${cat}`.toLowerCase();
      return haystack.includes(q);
    });
  }, [indexedFaqs, searchQuery, activeCategory, showCategories]);

  const toggleItem = (key) => {
    setOpenMap((prev) => ({ ...prev, [key]: !prev[key] }));
  };

  const renderItem = (faq) => {
    const isOpen = !!openMap[faq._key];
    const cat = faq.category || 'General';
    const btnId = `faq-btn-${layout}-${faq._key}`;
    const panelId = `faq-panel-${layout}-${faq._key}`;

    return (
      <div
        key={faq._key}
        className={`faq-accordion-item${isOpen ? ' open' : ''}`}
        data-category={cat}
      >
        <button
          type="button"
          id={btnId}
          className="faq-accordion-btn"
          aria-expanded={isOpen}
          aria-controls={panelId}
          onClick={() => toggleItem(faq._key)}
        >
          {layout === '1col' ? (
            <span>
              <span style={{ color: 'var(--color-gold)', fontWeight: 700, marginRight: '0.5rem' }}>
                Q{faq._origIdx + 1}.
              </span>
              {faq.question}
            </span>
          ) : (
            <span>{`${faq._origIdx + 1}. ${faq.question}`}</span>
          )}
          <span className="faq-accordion-icon" aria-hidden="true">+</span>
        </button>
        <div
          id={panelId}
          role="region"
          aria-labelledby={btnId}
          className="faq-accordion-body"
          style={isOpen ? { maxHeight: '700px' } : undefined}
        >
          <div className="faq-accordion-body-inner">
            {layout === '1col' ? (
              <>
                <span
                  style={{
                    display: 'inline-block',
                    backgroundColor: 'var(--pastel-blue)',
                    color: 'var(--color-teal)',
                    fontSize: '0.72rem',
                    fontWeight: 700,
                    padding: '0.15rem 0.5rem',
                    borderRadius: '4px',
                    textTransform: 'uppercase',
                    marginBottom: '0.75rem',
                  }}
                >
                  {cat}
                </span>
                <div style={{ color: 'var(--color-text)', fontSize: '0.95rem', lineHeight: 1.75 }}>
                  {renderMultiline(faq.answer)}
                </div>
              </>
            ) : (
              renderMultiline(faq.answer)
            )}
          </div>
        </div>
      </div>
    );
  };

  if (layout === '1col') {
    return (
      <div className="zuvio-react-island" data-react-mounted="FAQAccordion">
        <div style={{ marginBottom: '2rem' }}>
          <input
            type="text"
            id="faqSearchInputFull"
            placeholder={searchPlaceholder}
            className="faq-search-input"
            aria-label="Search FAQs"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
          />
        </div>

        {showCategories && (
          <div
            style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap', marginBottom: '2.5rem' }}
            id="categoryFilterContainer"
            role="group"
            aria-label="Filter FAQs by category"
          >
            {categories.map((cat) => (
              <button
                key={cat}
                type="button"
                className={`btn btn-outline category-pill-btn${activeCategory === cat ? ' active' : ''}`}
                data-category={cat}
                aria-pressed={activeCategory === cat}
                onClick={() => setActiveCategory(cat)}
                style={{
                  padding: '0.4rem 1rem',
                  fontSize: '0.82rem',
                  borderRadius: '20px',
                  fontWeight: 600,
                }}
              >
                {cat}
              </button>
            ))}
          </div>
        )}

        <div id="faqFullList">
          {filteredFaqs.length > 0 ? (
            filteredFaqs.map(renderItem)
          ) : (
            <p style={{ color: 'var(--color-muted)', textAlign: 'center', padding: '1.5rem 0' }}>
              No matching questions found.
            </p>
          )}
        </div>
      </div>
    );
  }

  const half = Math.ceil(filteredFaqs.length / 2);
  const col1 = filteredFaqs.slice(0, half);
  const col2 = filteredFaqs.slice(half);

  return (
    <div className="zuvio-react-island" data-react-mounted="FAQAccordion">
      <input
        type="text"
        id="faqSearchInput"
        placeholder={searchPlaceholder}
        className="faq-search-input"
        aria-label="Search FAQs"
        value={searchQuery}
        onChange={(e) => setSearchQuery(e.target.value)}
      />

      <div id="faqAccordionList" className="faq-accordion-grid-2col">
        <div className="faq-col">{col1.map(renderItem)}</div>
        <div className="faq-col">{col2.map(renderItem)}</div>
      </div>
    </div>
  );
}
