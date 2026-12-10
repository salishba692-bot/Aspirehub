import React from 'react';

export interface FaqItem {
  question: string;
  answer: string;
}

export function buildFaqJsonLd(items: FaqItem[]): Record<string, unknown> {
  return {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: items.map((item) => ({
      '@type': 'Question',
      name: item.question,
      acceptedAnswer: {
        '@type': 'Answer',
        text: item.answer,
      },
    })),
  };
}

interface FaqSectionProps {
  kicker?: string;
  title?: string;
  subtitle?: string;
  items: FaqItem[];
}

export function FaqSection({
  kicker = 'Quick Answers',
  title = 'Frequently Asked Questions',
  subtitle,
  items,
}: FaqSectionProps) {
  return (
    <section
      aria-labelledby="faq-section-heading"
      className="bg-white dark:bg-[#141E3D] border border-slate-200/90 dark:border-slate-800 rounded-2xl p-6 sm:p-10"
    >
      <div className="max-w-2xl mb-8">
        <p className="text-xs font-semibold tracking-wide text-[#6956D8] dark:text-[#4DA8FF] mb-2">
          {kicker}
        </p>
        <h2
          id="faq-section-heading"
          className="text-2xl sm:text-3xl font-bold tracking-tight text-[#101B3D] dark:text-white"
        >
          {title}
        </h2>
        {subtitle && (
          <p className="mt-2 text-sm text-[#202A44]/80 dark:text-slate-300 leading-relaxed">
            {subtitle}
          </p>
        )}
      </div>

      <dl className="grid grid-cols-1 md:grid-cols-2 gap-6">
        {items.map((item) => (
          <div
            key={item.question}
            className="rounded-xl bg-[#F7F8FC] dark:bg-[#101B3D]/70 border border-slate-200/80 dark:border-slate-800 p-5"
          >
            <dt className="text-base font-bold text-[#101B3D] dark:text-white leading-snug">
              <h3>{item.question}</h3>
            </dt>
            <dd className="mt-2.5 text-sm text-[#202A44]/85 dark:text-slate-300 leading-relaxed">
              {item.answer}
            </dd>
          </div>
        ))}
      </dl>
    </section>
  );
}
