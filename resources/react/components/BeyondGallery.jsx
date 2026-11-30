import React, { useEffect, useMemo, useRef, useState } from 'react';

const FILTERS = [
  { key: 'all', label: 'All Moments' },
  { key: 'live', label: 'Live Classes' },
  { key: 'stem', label: 'Projects & STEM' },
  { key: 'arts', label: 'Creative Arts' },
  { key: 'mind', label: 'Mind Sports & Chess' },
];

export default function BeyondGallery({ items = [] }) {
  const publishedItems = useMemo(
    () => items.filter((item) => !!item.is_published),
    [items]
  );

  const [activeFilter, setActiveFilter] = useState('all');
  const [lightboxIdx, setLightboxIdx] = useState(null);
  const closeBtnRef = useRef(null);

  const filteredItems = useMemo(() => {
    if (activeFilter === 'all') return publishedItems;
    return publishedItems.filter((item) => (item.category_key || 'all') === activeFilter);
  }, [publishedItems, activeFilter]);

  const activeItem = lightboxIdx !== null && filteredItems[lightboxIdx] ? filteredItems[lightboxIdx] : null;

  useEffect(() => {
    if (lightboxIdx === null) return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    if (closeBtnRef.current) {
      closeBtnRef.current.focus();
    }

    const onKeyDown = (e) => {
      if (e.key === 'Escape') {
        setLightboxIdx(null);
      } else if (e.key === 'ArrowRight') {
        setLightboxIdx((prev) => (prev === null ? null : (prev + 1) % filteredItems.length));
      } else if (e.key === 'ArrowLeft') {
        setLightboxIdx((prev) => (prev === null ? null : (prev - 1 + filteredItems.length) % filteredItems.length));
      }
    };

    window.addEventListener('keydown', onKeyDown);
    return () => {
      window.removeEventListener('keydown', onKeyDown);
      document.body.style.overflow = prevOverflow;
    };
  }, [lightboxIdx, filteredItems.length]);

  const handleSelectFilter = (key) => {
    setActiveFilter(key);
    setLightboxIdx(null);
  };

  return (
    <div className="zuvio-react-island" data-react-mounted="BeyondGallery">
      {/* Filter Bar */}
      <div
        style={{ display: 'flex', justifyContent: 'center', gap: '0.5rem', flexWrap: 'wrap', marginBottom: '3.5rem' }}
        role="group"
        aria-label="Filter gallery moments"
      >
        {FILTERS.map((f) => {
          const isActive = activeFilter === f.key;
          const label = f.key === 'all' ? `${f.label} (${publishedItems.length})` : f.label;
          return (
            <button
              key={f.key}
              type="button"
              className={`gallery-filter-btn${isActive ? ' active' : ''}`}
              aria-pressed={isActive}
              onClick={() => handleSelectFilter(f.key)}
            >
              {label}
            </button>
          );
        })}
      </div>

      {/* Gallery Grid */}
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(320px, 1fr))', gap: '2rem' }}>
        {filteredItems.map((item, idx) => (
          <div
            key={item.id ?? idx}
            className="gallery-card"
            data-cat={item.category_key || 'all'}
            role="button"
            tabIndex={0}
            aria-label={`Expand ${item.title}`}
            onClick={() => setLightboxIdx(idx)}
            onKeyDown={(e) => {
              if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                setLightboxIdx(idx);
              }
            }}
            style={{
              background: '#FFFFFF',
              borderRadius: 'var(--radius-lg)',
              border: '1.5px solid rgba(6, 43, 99, 0.16)',
              boxShadow: 'var(--shadow-sm)',
              overflow: 'hidden',
              display: 'flex',
              flexDirection: 'column',
              cursor: 'pointer',
              transition: 'transform 0.2s, box-shadow 0.2s',
            }}
          >
            {/* Image Container */}
            <div style={{ position: 'relative', width: '100%', height: '220px', overflow: 'hidden', background: '#F1F5F9' }}>
              <img
                src={item.image}
                alt={item.alt || item.title}
                width={640}
                height={440}
                decoding="async"
                style={{ width: '100%', height: '100%', objectFit: 'cover', transition: 'transform 0.3s' }}
                loading={idx < 3 ? undefined : 'lazy'}
              />
              <div
                style={{
                  position: 'absolute',
                  top: '1rem',
                  right: '1rem',
                  background: 'rgba(3, 27, 66, 0.85)',
                  color: '#FFFFFF',
                  fontSize: '0.75rem',
                  fontWeight: 700,
                  padding: '0.25rem 0.65rem',
                  borderRadius: '12px',
                  backdropFilter: 'blur(4px)',
                  textTransform: 'uppercase',
                }}
              >
                {item.category}
              </div>
            </div>

            {/* Content Body */}
            <div
              style={{
                padding: '1.5rem 1.75rem',
                flexGrow: 1,
                display: 'flex',
                flexDirection: 'column',
                justifyContent: 'space-between',
              }}
            >
              <div>
                <h3
                  style={{
                    fontSize: '1.2rem',
                    color: 'var(--color-navy)',
                    fontFamily: 'var(--font-primary)',
                    fontWeight: 700,
                    margin: '0 0 0.5rem 0',
                  }}
                >
                  {item.title}
                </h3>
                <p style={{ color: 'var(--color-muted)', fontSize: '0.9rem', lineHeight: 1.55, margin: 0 }}>
                  {item.caption}
                </p>
              </div>
              <div
                style={{
                  marginTop: '1rem',
                  display: 'flex',
                  alignItems: 'center',
                  gap: '0.4rem',
                  color: 'var(--color-teal)',
                  fontSize: '0.85rem',
                  fontWeight: 600,
                }}
              >
                <span>🔍 Click to Expand</span>
              </div>
            </div>
          </div>
        ))}
      </div>

      {/* Accessible Lightbox Modal */}
      {activeItem && (
        <div
          id="galleryLightbox"
          role="dialog"
          aria-modal="true"
          aria-labelledby="lightboxTitle"
          aria-describedby="lightboxCaption"
          style={{
            display: 'flex',
            position: 'fixed',
            top: 0,
            left: 0,
            right: 0,
            bottom: 0,
            background: 'rgba(3, 27, 66, 0.94)',
            zIndex: 9999,
            alignItems: 'center',
            justifyContent: 'center',
            padding: '2rem',
          }}
          onClick={() => setLightboxIdx(null)}
        >
          <div
            style={{
              maxWidth: '900px',
              width: '100%',
              background: '#FFFFFF',
              borderRadius: 'var(--radius-lg)',
              overflow: 'hidden',
              boxShadow: 'var(--shadow-xl)',
              position: 'relative',
            }}
            onClick={(e) => e.stopPropagation()}
          >
            <button
              ref={closeBtnRef}
              type="button"
              aria-label="Close lightbox"
              onClick={() => setLightboxIdx(null)}
              style={{
                position: 'absolute',
                top: '1rem',
                right: '1rem',
                background: 'rgba(0,0,0,0.6)',
                color: '#FFFFFF',
                border: 'none',
                borderRadius: '50%',
                width: '36px',
                height: '36px',
                fontSize: '1.2rem',
                cursor: 'pointer',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                zIndex: 10,
              }}
            >
              &times;
            </button>

            {filteredItems.length > 1 && (
              <>
                <button
                  type="button"
                  aria-label="Previous image"
                  onClick={() => setLightboxIdx((lightboxIdx - 1 + filteredItems.length) % filteredItems.length)}
                  className="zuvio-lightbox-nav prev"
                >
                  &#8249;
                </button>
                <button
                  type="button"
                  aria-label="Next image"
                  onClick={() => setLightboxIdx((lightboxIdx + 1) % filteredItems.length)}
                  className="zuvio-lightbox-nav next"
                >
                  &#8250;
                </button>
              </>
            )}

            <div style={{ maxHeight: '550px', overflow: 'hidden', background: '#000', textAlign: 'center' }}>
              <img
                id="lightboxImg"
                src={activeItem.image}
                alt={activeItem.title}
                style={{ maxHeight: '550px', maxWidth: '100%', objectFit: 'contain' }}
              />
            </div>
            <div style={{ padding: '1.75rem 2rem' }}>
              <h3
                id="lightboxTitle"
                style={{
                  fontSize: '1.35rem',
                  color: 'var(--color-navy)',
                  fontFamily: 'var(--font-primary)',
                  margin: '0 0 0.5rem 0',
                }}
              >
                {activeItem.title}
              </h3>
              <p id="lightboxCaption" style={{ color: 'var(--color-muted)', fontSize: '0.95rem', margin: 0, lineHeight: 1.6 }}>
                {activeItem.caption}
              </p>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
