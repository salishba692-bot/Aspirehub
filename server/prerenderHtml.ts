import fs from 'fs';
import path from 'path';
import { AI_TOOLS_DATA } from '../src/data/aiToolsData';
import { BLOG_POSTS } from '../src/data/blogData';
import { FREELANCING_GUIDES } from '../src/data/freelancingData';
import { FREE_RESOURCES_DATA } from '../src/data/resourcesData';
import { SCHOLARSHIPS_DATA } from '../src/data/scholarshipsData';

const SITE_URL = 'https://careerguidance-five.vercel.app';

interface FaqEntry {
  question: string;
  answer: string;
}

interface PageRenderMeta {
  route: string;
  title: string;
  description: string;
  ogType: 'website' | 'article';
  jsonLd: Record<string, unknown> | Array<Record<string, unknown>>;
  bodyHtml: string;
}

function escHtml(text: string): string {
  return String(text)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function escJsonScript(data: unknown): string {
  return JSON.stringify(data).replace(/</g, '\\u003c');
}

function safeHref(url: string): string {
  return /^https?:\/\//i.test(url) ? escHtml(url) : '#';
}

function faqJsonLd(items: FaqEntry[]): Record<string, unknown> {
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

function faqHtmlSection(items: FaqEntry[], heading = 'Frequently Asked Questions'): string {
  return `
    <section aria-label="${escHtml(heading)}" style="margin-top:28px;padding-top:20px;border-top:1px solid #e2e8f0;">
      <h2>${escHtml(heading)}</h2>
      <dl>
        ${items
          .map(
            (item) =>
              `<div style="margin-bottom:14px;"><dt><h3>${escHtml(item.question)}</h3></dt><dd>${escHtml(item.answer)}</dd></div>`
          )
          .join('')}
      </dl>
    </section>`;
}

function navShell(innerHtml: string): string {
  return `
<div class="ah-prerender-shell" style="max-width:1120px;margin:0 auto;padding:24px 16px;font-family:system-ui,-apple-system,sans-serif;color:#202A44;">
  <header style="border-bottom:1px solid #e2e8f0;padding-bottom:16px;margin-bottom:24px;display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;">
    <a href="/" style="font-weight:800;font-size:20px;color:#101B3D;text-decoration:none;">AspireHub</a>
    <nav aria-label="Primary Navigation" style="display:flex;flex-wrap:wrap;gap:14px;font-size:14px;">
      <a href="/">Home</a>
      <a href="/scholarships">Scholarships</a>
      <a href="/freelancing">Freelancing</a>
      <a href="/ai-tools">AI Tools</a>
      <a href="/ai-tools/compare">Compare AI Tools</a>
      <a href="/resources">Free Resources</a>
      <a href="/toolkit">Student Toolkit</a>
      <a href="/blog">Blog</a>
      <a href="/about">About</a>
      <a href="/contact">Contact</a>
    </nav>
  </header>
  <main>${innerHtml}</main>
  <footer style="border-top:1px solid #e2e8f0;margin-top:40px;padding-top:20px;font-size:13px;color:#475569;">
    <p>AspireHub — Global Scholarships, Freelancing Playbooks, AI Tools Directory &amp; Free Student Resources.</p>
    <p>
      <a href="/scholarships">Scholarships</a> ·
      <a href="/freelancing">Freelancing</a> ·
      <a href="/ai-tools">AI Tools</a> ·
      <a href="/resources">Resources</a> ·
      <a href="/toolkit">Toolkit</a> ·
      <a href="/blog">Blog</a> ·
      <a href="/about">About</a> ·
      <a href="/contact">Contact</a> ·
      <a href="/privacy-policy">Privacy Policy</a> ·
      <a href="/disclaimer">Disclaimer</a> ·
      <a href="https://health-care-and-fitness.vercel.app/" rel="noopener noreferrer">CareHub</a>
    </p>
  </footer>
</div>`;
}

function breadcrumbJsonLd(items: Array<{ name: string; path: string }>): Record<string, unknown> {
  return {
    '@context': 'https://schema.org',
    '@type': 'BreadcrumbList',
    itemListElement: items.map((item, idx) => ({
      '@type': 'ListItem',
      position: idx + 1,
      name: item.name,
      item: `${SITE_URL}${item.path}`,
    })),
  };
}

const HOME_FAQS: FaqEntry[] = [
  {
    question: 'What is AspireHub and who is it built for?',
    answer:
      'AspireHub is an independent career, scholarship, and digital skills platform built for university students, recent graduates, job seekers, and aspiring freelancers worldwide. It brings together 18 scholarship guides, 11 freelancing playbooks, 20 verified AI tool profiles, 13 free CV and study templates, and 4 interactive career tools.',
  },
  {
    question: 'Which fully funded international scholarships does AspireHub cover?',
    answer:
      'AspireHub covers major fully funded and merit international programs including Chevening (UK), Fulbright, Erasmus Mundus Joint Masters (EU), DAAD (Germany), Commonwealth Master’s, MEXT (Japan), Australia Awards, Swiss Government Excellence, Swedish Institute, ICCR, and HEC Pakistan portals—with eligibility checklists and official host links.',
  },
  {
    question: 'How can beginners start freelancing with no prior clients?',
    answer:
      'AspireHub’s freelancing playbooks walk beginners step by step through choosing a digital skill, building 3 self-initiated portfolio case studies without prior clients, writing tailored Upwork proposals, structuring Fiverr gigs, setting milestone pricing, and transitioning into full-time remote roles.',
  },
  {
    question: 'How does AspireHub help students choose and compare AI tools?',
    answer:
      'Every AI tool listing—from ChatGPT, Claude, Google Gemini, DeepSeek, and NotebookLM to Perplexity, GitHub Copilot, Cursor, Canva, and Gamma—documents honest free-tier limits, supported platforms, learning curves, and side-by-side comparisons on /ai-tools/compare.',
  },
  {
    question: 'Are AspireHub scholarship deadlines and templates verified?',
    answer:
      'Yes. Each listing displays the host organization, last-updated date, direct official portal URL, and clear expired-cycle notices for closed awards. Interactive tools, CV templates, and scholarship checklists are free to use without mandatory sign-up.',
  },
];

const ABOUT_FAQS: FaqEntry[] = [
  {
    question: 'How does AspireHub verify scholarships and AI tool listings?',
    answer:
      'Every scholarship page links directly to the official government, university, or foundation portal, states the exact degree level and coverage scope, displays a last-updated date, and flags closed awards as expired rather than leaving misleading deadlines live.',
  },
  {
    question: 'Is AspireHub free to use for students and job seekers?',
    answer:
      'Yes. All 80 directory pages, Statement of Purpose guides, ATS resume blueprints, academic CV templates, scholarship readiness checklists, and skill quizzes are free to access without paywalls.',
  },
  {
    question: 'How does AspireHub keep AI tool reviews unbiased?',
    answer:
      'Each AI tool page clearly states free-tier limits, supported platforms, practical student use cases, and honest limitations, alongside a side-by-side matrix at /ai-tools/compare.',
  },
];

function buildAllPages(): PageRenderMeta[] {
  const pages: PageRenderMeta[] = [];

  // 1. Homepage
  pages.push({
    route: '/',
    title: 'AspireHub – Global Scholarships, Freelancing, Remote Careers & AI Tools',
    description:
      'Explore international scholarships, remote jobs, freelancing playbooks, verified AI tools, and free learning guides on AspireHub.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'EducationalOrganization',
        name: 'AspireHub',
        url: `${SITE_URL}/`,
        logo: `${SITE_URL}/logo-512.png`,
        image: `${SITE_URL}/og-image.jpg`,
        email: 'salishba692@gmail.com',
        knowsAbout: [
          'International Scholarships',
          'Fully Funded Master’s and PhD Awards',
          'Beginner Freelancing on Upwork and Fiverr',
          'Remote Careers and ATS Resume Writing',
          'AI Tools Comparison for Students',
        ],
        contactPoint: {
          '@type': 'ContactPoint',
          contactType: 'editorial support',
          email: 'salishba692@gmail.com',
          url: `${SITE_URL}/contact`,
        },
        description:
          'Educational and career guidance platform for scholarships, freelancing playbooks, AI tools directory, and free learning resources.',
      },
      {
        '@context': 'https://schema.org',
        '@type': 'WebSite',
        name: 'AspireHub',
        url: `${SITE_URL}/`,
        inLanguage: ['en', 'es', 'fr', 'ur', 'ar'],
        potentialAction: {
          '@type': 'SearchAction',
          target: `${SITE_URL}/scholarships?q={search_term_string}`,
          'query-input': 'required name=search_term_string',
        },
        description:
          'Explore international scholarships, remote jobs, freelancing playbooks, verified AI tools, and free learning guides on AspireHub.',
      },
      faqJsonLd(HOME_FAQS),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>Build Your Global Study &amp; Digital Career Roadmap</h1>
        <p><strong>Summary:</strong> AspireHub is a free educational and career guidance hub for students, graduates, job seekers, and beginners worldwide, organizing ${SCHOLARSHIPS_DATA.length} verified scholarships, ${FREELANCING_GUIDES.length} freelancing and remote career playbooks, ${AI_TOOLS_DATA.length} AI tools with side-by-side comparison, ${FREE_RESOURCES_DATA.length} free CV and study blueprints, and ${BLOG_POSTS.length} editorial articles.</p>
        <section>
          <h2>Featured Scholarships Directory</h2>
          <ul>${SCHOLARSHIPS_DATA.map((s) => `<li><a href="/scholarships/${escHtml(s.slug)}">${escHtml(s.title)}</a> — ${escHtml(s.country)} (${escHtml(s.degreeLevel)}, ${escHtml(s.fundingType)})</li>`).join('')}</ul>
        </section>
        <section>
          <h2>Freelancing &amp; Remote Career Playbooks</h2>
          <ul>${FREELANCING_GUIDES.map((g) => `<li><a href="/freelancing/${escHtml(g.slug)}">${escHtml(g.title)}</a> — ${escHtml(g.category)}</li>`).join('')}</ul>
        </section>
        <section>
          <h2>AI Tools Directory for Students &amp; Freelancers</h2>
          <ul>${AI_TOOLS_DATA.map((t) => `<li><a href="/ai-tools/${escHtml(t.slug)}">${escHtml(t.name)}</a> — ${escHtml(t.category)} (${escHtml(t.pricingType)})</li>`).join('')}</ul>
        </section>
        <section>
          <h2>Free Resources &amp; CV Templates</h2>
          <ul>${FREE_RESOURCES_DATA.map((r) => `<li><a href="/resources/${escHtml(r.slug)}">${escHtml(r.title)}</a> — ${escHtml(r.provider)}</li>`).join('')}</ul>
        </section>
        <section>
          <h2>Latest Journal Articles</h2>
          <ul>${BLOG_POSTS.map((b) => `<li><a href="/blog/${escHtml(b.slug)}">${escHtml(b.title)}</a> — ${escHtml(b.category)}</li>`).join('')}</ul>
        </section>
        ${faqHtmlSection(HOME_FAQS)}
      </article>
    `),
  });

  // 2. Scholarships Hub + Detail Pages
  const scholarshipsHubFaqs: FaqEntry[] = [
    {
      question: 'Which countries are covered in the AspireHub Scholarships Directory?',
      answer:
        'AspireHub lists scholarships across the United Kingdom (Chevening, Commonwealth, UCL), USA (Fulbright, NYU), Europe (Erasmus Mundus, DAAD Germany, Swiss Excellence, Swedish Institute), Japan (MEXT), Australia (Australia Awards), India (ICCR, Study in India), and Pakistan (HEC Portal).',
    },
    {
      question: 'Does AspireHub include both fully funded and tuition waiver scholarships?',
      answer:
        'Yes. Listings clearly distinguish Fully Funded awards (tuition, stipend, airfare), Partial Funding awards, and Tuition Waivers, alongside degree levels from Undergraduate to Master’s and PhD.',
    },
  ];

  pages.push({
    route: '/scholarships',
    title: 'Global Scholarships Directory – AspireHub',
    description:
      'Browse international, fully funded, undergraduate, Master’s, and PhD scholarships with eligibility criteria and official portal links.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'CollectionPage',
        name: 'Global & Regional Scholarships Directory',
        url: `${SITE_URL}/scholarships`,
        description:
          'Curated international and national scholarships with verified official portal links, eligibility criteria, required documents, and cycle status notices.',
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'Scholarships', path: '/scholarships' },
      ]),
      faqJsonLd(scholarshipsHubFaqs),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>Global &amp; Regional Scholarships Directory</h1>
        <p>Explore ${SCHOLARSHIPS_DATA.length} verified international and national scholarships across the UK, USA, Europe, Japan, Australia, Switzerland, Sweden, India, and Pakistan.</p>
        <ul>
          ${SCHOLARSHIPS_DATA.map(
            (s) => `<li><h2><a href="/scholarships/${escHtml(s.slug)}">${escHtml(s.title)}</a></h2><p>${escHtml(s.organization)} · ${escHtml(s.country)} · ${escHtml(s.degreeLevel)} · ${escHtml(s.fundingType)} · Deadline: ${escHtml(s.deadline)}</p><p>${escHtml(s.eligibilitySummary)}</p></li>`
          ).join('')}
        </ul>
        ${faqHtmlSection(scholarshipsHubFaqs)}
      </article>
    `),
  });

  for (const s of SCHOLARSHIPS_DATA) {
    const route = `/scholarships/${s.slug}`;
    const itemFaqs: FaqEntry[] = [
      {
        question: `Who is eligible for ${s.title}?`,
        answer: s.eligibilitySummary,
      },
      {
        question: `What funding and benefits does ${s.title} cover?`,
        answer: `${s.fundingType}: ${s.fundingCoverage}.`,
      },
      {
        question: `What is the deadline and official portal for ${s.title}?`,
        answer: `Deadline: ${s.deadline}. Current status: ${s.status}. Always confirm live cycle dates on the official host portal (${s.officialUrl}).`,
      },
    ];

    pages.push({
      route,
      title: `${s.title} – AspireHub`,
      description: s.eligibilitySummary,
      ogType: 'article',
      jsonLd: [
        {
          '@context': 'https://schema.org',
          '@type': 'WebPage',
          name: s.title,
          url: `${SITE_URL}${route}`,
          dateModified: s.lastUpdated,
          description: s.eligibilitySummary,
          provider: { '@type': 'Organization', name: s.organization },
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'Scholarships', path: '/scholarships' },
          { name: s.title, path: route },
        ]),
        faqJsonLd(itemFaqs),
      ],
      bodyHtml: navShell(`
        <article>
          <p>${escHtml(s.country)} · ${escHtml(s.degreeLevel)} · ${escHtml(s.fundingType)} · Status: ${escHtml(s.status)} · Updated: <time datetime="${escHtml(s.lastUpdated)}">${escHtml(s.lastUpdated)}</time></p>
          <h1>${escHtml(s.title)}</h1>
          <dl>
            <div><dt><strong>Host Organization</strong></dt><dd>${escHtml(s.organization)}</dd></div>
            <div><dt><strong>Country / Region</strong></dt><dd>${escHtml(s.country)}</dd></div>
            <div><dt><strong>Degree Level</strong></dt><dd>${escHtml(s.degreeLevel)}</dd></div>
            <div><dt><strong>Funding Coverage</strong></dt><dd>${escHtml(s.fundingType)} — ${escHtml(s.fundingCoverage)}</dd></div>
            <div><dt><strong>Application Deadline</strong></dt><dd>${escHtml(s.deadline)}</dd></div>
          </dl>
          <p>${escHtml(s.fullDescription)}</p>
          <h2>Eligibility Criteria</h2>
          <ul>${s.eligibilityCriteria.map((c) => `<li>${escHtml(c)}</li>`).join('')}</ul>
          <h2>Required Documents</h2>
          <ul>${s.requiredDocuments.map((d) => `<li>${escHtml(d)}</li>`).join('')}</ul>
          <h2>Funding &amp; Benefits</h2>
          <ul>${s.benefits.map((b) => `<li>${escHtml(b)}</li>`).join('')}</ul>
          <h2>Application Process</h2>
          <ol>${s.applicationProcess.map((p) => `<li>${escHtml(p)}</li>`).join('')}</ol>
          <p><a href="${safeHref(s.officialUrl)}" rel="noopener noreferrer">Official Scholarship Portal</a></p>
          ${faqHtmlSection(itemFaqs)}
          <p><a href="/scholarships">Back to All Scholarships</a> · <a href="/toolkit?tab=eligibility">Scholarship Eligibility Checklist</a></p>
        </article>
      `),
    });
  }

  // 3. Freelancing Hub + Detail Pages
  const freelancingHubFaqs: FaqEntry[] = [
    {
      question: 'Can a student start freelancing on Fiverr or Upwork with zero previous clients?',
      answer:
        'Yes. Beginners can build 3 realistic self-initiated portfolio case studies (before-and-after redesigns, sample dashboards, or demo web apps) and write tailored client-focused proposals instead of generic templates.',
    },
    {
      question: 'Which digital freelancing skills are in highest demand for beginners?',
      answer:
        'Frontend & full-stack web development, UI/UX design in Figma, data analytics & spreadsheet automation, technical/SEO content writing, and short-form video editing offer strong entry-level remote demand.',
    },
  ];

  pages.push({
    route: '/freelancing',
    title: 'Career & Freelancing Playbooks – AspireHub',
    description:
      'Step-by-step playbooks for Fiverr, Upwork, remote jobs, building a portfolio with zero clients, and client communication.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'CollectionPage',
        name: 'Career & Freelancing Playbooks',
        url: `${SITE_URL}/freelancing`,
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'Career & Freelancing', path: '/freelancing' },
      ]),
      faqJsonLd(freelancingHubFaqs),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>Freelancing &amp; Remote Career Playbooks</h1>
        <p>Read ${FREELANCING_GUIDES.length} practical step-by-step guides on starting freelancing, landing remote internships, pricing international clients, and building a portfolio from scratch.</p>
        <ul>
          ${FREELANCING_GUIDES.map(
            (g) => `<li><h2><a href="/freelancing/${escHtml(g.slug)}">${escHtml(g.title)}</a></h2><p>${escHtml(g.category)} · ${escHtml(g.readingTime)} · ${escHtml(g.difficulty)}</p><p>${escHtml(g.shortDescription)}</p></li>`
          ).join('')}
        </ul>
        ${faqHtmlSection(freelancingHubFaqs)}
      </article>
    `),
  });

  for (const g of FREELANCING_GUIDES) {
    const route = `/freelancing/${g.slug}`;
    const guideFaqs: FaqEntry[] = [
      {
        question: `What does "${g.title}" cover?`,
        answer: g.shortDescription,
      },
      {
        question: `Who is this ${g.category} guide designed for?`,
        answer: `Designed for ${g.difficulty}-level learners (${g.regionScope ?? 'Global'}) and takes approximately ${g.readingTime}.`,
      },
    ];

    pages.push({
      route,
      title: `${g.title} – AspireHub`,
      description: g.shortDescription,
      ogType: 'article',
      jsonLd: [
        {
          '@context': 'https://schema.org',
          '@type': 'HowTo',
          name: g.title,
          description: g.shortDescription,
          step: g.actionChecklist.map((step, i) => ({
            '@type': 'HowToStep',
            position: i + 1,
            text: step,
          })),
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'Career & Freelancing', path: '/freelancing' },
          { name: g.title, path: route },
        ]),
        faqJsonLd(guideFaqs),
      ],
      bodyHtml: navShell(`
        <article>
          <p>${escHtml(g.category)} · ${escHtml(g.readingTime)} · ${escHtml(g.difficulty)} · Updated: <time datetime="${escHtml(g.updatedAt)}">${escHtml(g.updatedAt)}</time></p>
          <h1>${escHtml(g.title)}</h1>
          <p>${escHtml(g.shortDescription)}</p>
          ${g.sections
            .map(
              (sec) => `<section><h2>${escHtml(sec.heading)}</h2><p>${escHtml(sec.body)}</p>${
                sec.bullets ? `<ul>${sec.bullets.map((b) => `<li>${escHtml(b)}</li>`).join('')}</ul>` : ''
              }</section>`
            )
            .join('')}
          <h2>Action Checklist</h2>
          <ul>${g.actionChecklist.map((c) => `<li>${escHtml(c)}</li>`).join('')}</ul>
          ${faqHtmlSection(guideFaqs)}
          <p><a href="/freelancing">All Freelancing Guides</a> · <a href="/toolkit?tab=career-quiz">Career Interest Quiz</a></p>
        </article>
      `),
    });
  }

  // 4. AI Tools Hub, Compare, and Detail Pages
  const aiToolsHubFaqs: FaqEntry[] = [
    {
      question: 'Which AI tools on AspireHub offer free access for students?',
      answer:
        'NotebookLM and HuggingChat are free to use, while ChatGPT, Claude, Google Gemini, DeepSeek, Perplexity AI, GitHub Copilot (free Pro via GitHub Education for verified students), Canva, Gamma, Cursor, Lovable, Replit, and Bolt.new all offer free starter tiers.',
    },
    {
      question: 'Where can I compare AI tools side by side?',
      answer:
        'Visit https://careerguidance-five.vercel.app/ai-tools/compare to compare free-tier limits, supported platforms, learning curves, and best use cases across AI assistants, coding tools, research notebooks, and presentation builders.',
    },
  ];

  pages.push({
    route: '/ai-tools',
    title: 'AI Tools Directory – AspireHub',
    description:
      'Explore 20 verified AI tools for students, coding, writing, research, images, video, and presentations with honest free-tier details.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'CollectionPage',
        name: 'AI Tools Directory for Students & Freelancers',
        url: `${SITE_URL}/ai-tools`,
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'AI Tools Directory', path: '/ai-tools' },
      ]),
      faqJsonLd(aiToolsHubFaqs),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>AI Tools Directory for Students &amp; Freelancers</h1>
        <p>Compare ${AI_TOOLS_DATA.length} verified AI tools across coding, research, writing, design, video, and productivity. <a href="/ai-tools/compare">Compare Tools Side by Side</a></p>
        <ul>
          ${AI_TOOLS_DATA.map(
            (t) => `<li><h2><a href="/ai-tools/${escHtml(t.slug)}">${escHtml(t.name)}</a></h2><p>${escHtml(t.category)} · ${escHtml(t.pricingType)} — ${escHtml(t.pricingNote)}</p><p>${escHtml(t.shortDescription)}</p></li>`
          ).join('')}
        </ul>
        ${faqHtmlSection(aiToolsHubFaqs)}
      </article>
    `),
  });

  pages.push({
    route: '/ai-tools/compare',
    title: 'Compare AI Tools Side by Side – AspireHub',
    description:
      'Compare pricing tiers, free limits, supported platforms, and learning curves across leading AI tools on AspireHub.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'WebPage',
        name: 'Compare AI Tools Side by Side',
        url: `${SITE_URL}/ai-tools/compare`,
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'AI Tools Directory', path: '/ai-tools' },
        { name: 'Compare AI Tools', path: '/ai-tools/compare' },
      ]),
      faqJsonLd(aiToolsHubFaqs),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>Compare AI Tools Side by Side</h1>
        <p>Side-by-side comparison of pricing tiers, free-tier availability, supported platforms, learning curves, and key strengths across all ${AI_TOOLS_DATA.length} AI tools on AspireHub.</p>
        <table>
          <thead><tr><th>Tool</th><th>Category</th><th>Pricing</th><th>Free Tier</th><th>Platforms</th><th>Best For</th></tr></thead>
          <tbody>
            ${AI_TOOLS_DATA.map(
              (t) => `<tr><td><a href="/ai-tools/${escHtml(t.slug)}">${escHtml(t.name)}</a></td><td>${escHtml(t.category)}</td><td>${escHtml(t.pricingType)}</td><td>${escHtml(t.comparison.freeTierAvailable)}</td><td>${escHtml(t.comparison.platforms)}</td><td>${escHtml(t.comparison.bestFor)}</td></tr>`
            ).join('')}
          </tbody>
        </table>
        ${faqHtmlSection(aiToolsHubFaqs)}
      </article>
    `),
  });

  for (const t of AI_TOOLS_DATA) {
    const route = `/ai-tools/${t.slug}`;
    const toolFaqs: FaqEntry[] = [
      {
        question: `Is ${t.name} free for students and beginners?`,
        answer: `${t.pricingType}: ${t.pricingNote} Free tier status: ${t.comparison.freeTierAvailable}.`,
      },
      {
        question: `What is ${t.name} best used for?`,
        answer: `${t.name} is best for ${t.comparison.bestFor}. Key strength: ${t.comparison.keyStrength}.`,
      },
      {
        question: `Which platforms support ${t.name}?`,
        answer: `${t.name} is available on ${t.comparison.platforms} with a ${t.comparison.learningCurve.toLowerCase()} learning curve.`,
      },
    ];

    pages.push({
      route,
      title: `${t.name} – AI Tools Directory – AspireHub`,
      description: t.shortDescription,
      ogType: 'article',
      jsonLd: [
        {
          '@context': 'https://schema.org',
          '@type': 'SoftwareApplication',
          name: t.name,
          url: `${SITE_URL}${route}`,
          applicationCategory: t.category,
          operatingSystem: t.comparison.platforms,
          dateModified: t.lastUpdated,
          description: t.shortDescription,
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'AI Tools Directory', path: '/ai-tools' },
          { name: t.name, path: route },
        ]),
        faqJsonLd(toolFaqs),
      ],
      bodyHtml: navShell(`
        <article>
          <p>${escHtml(t.category)} · ${escHtml(t.pricingType)} · Updated: <time datetime="${escHtml(t.lastUpdated)}">${escHtml(t.lastUpdated)}</time></p>
          <h1>${escHtml(t.name)}</h1>
          <p>${escHtml(t.fullDescription)}</p>
          <dl>
            <div><dt><strong>Pricing</strong></dt><dd>${escHtml(t.pricingNote)}</dd></div>
            <div><dt><strong>Free Tier</strong></dt><dd>${escHtml(t.comparison.freeTierAvailable)}</dd></div>
            <div><dt><strong>Platforms</strong></dt><dd>${escHtml(t.comparison.platforms)}</dd></div>
            <div><dt><strong>Best For</strong></dt><dd>${escHtml(t.comparison.bestFor)}</dd></div>
            <div><dt><strong>Learning Curve</strong></dt><dd>${escHtml(t.comparison.learningCurve)}</dd></div>
          </dl>
          <h2>Main Features</h2>
          <ul>${t.mainFeatures.map((f) => `<li>${escHtml(f)}</li>`).join('')}</ul>
          <h2>Practical Use Cases</h2>
          <ul>${t.useCases.map((u) => `<li>${escHtml(u)}</li>`).join('')}</ul>
          <h2>Considerations &amp; Limitations</h2>
          <ul>${t.limitations.map((l) => `<li>${escHtml(l)}</li>`).join('')}</ul>
          ${faqHtmlSection(toolFaqs)}
          <p><a href="${safeHref(t.officialUrl)}" rel="noopener noreferrer">Visit ${escHtml(t.name)} Official Website</a> · <a href="/ai-tools/compare">Compare AI Tools</a> · <a href="/ai-tools">All AI Tools</a></p>
        </article>
      `),
    });
  }

  // 5. Resources Hub + Detail Pages
  pages.push({
    route: '/resources',
    title: 'Free Student & Career Resources – AspireHub',
    description:
      'Access free on-site CV blueprints, academic CV templates, interview handbooks, open courses, and learning roadmaps.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'CollectionPage',
        name: 'Free Online Courses, CV Templates & Career Resources',
        url: `${SITE_URL}/resources`,
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'Free Resources', path: '/resources' },
      ]),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>Free Online Courses, CV Templates &amp; Career Resources</h1>
        <ul>
          ${FREE_RESOURCES_DATA.map(
            (r) => `<li><h2><a href="/resources/${escHtml(r.slug)}">${escHtml(r.title)}</a></h2><p>${escHtml(r.provider)} · ${escHtml(r.category)} · ${escHtml(r.readingTime)}</p><p>${escHtml(r.description)}</p></li>`
          ).join('')}
        </ul>
      </article>
    `),
  });

  for (const r of FREE_RESOURCES_DATA) {
    const route = `/resources/${r.slug}`;
    pages.push({
      route,
      title: `${r.title} – AspireHub`,
      description: r.description,
      ogType: 'article',
      jsonLd: [
        {
          '@context': 'https://schema.org',
          '@type': 'Article',
          headline: r.title,
          description: r.description,
          dateModified: r.lastUpdated,
          author: { '@type': 'Organization', name: r.provider },
          publisher: { '@type': 'Organization', name: 'AspireHub' },
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'Free Resources', path: '/resources' },
          { name: r.title, path: route },
        ]),
      ],
      bodyHtml: navShell(`
        <article>
          <p>${escHtml(r.category)} · ${escHtml(r.provider)} · ${escHtml(r.readingTime)} · Updated: <time datetime="${escHtml(r.lastUpdated)}">${escHtml(r.lastUpdated)}</time></p>
          <h1>${escHtml(r.title)}</h1>
          <p>${escHtml(r.articleIntro)}</p>
          ${r.sections
            .map(
              (sec) => `<section><h2>${escHtml(sec.heading)}</h2>${sec.paragraphs.map((p) => `<p>${escHtml(p)}</p>`).join('')}${
                sec.bullets ? `<ul>${sec.bullets.map((b) => `<li>${escHtml(b)}</li>`).join('')}</ul>` : ''
              }</section>`
            )
            .join('')}
          <h2>Action Checklist</h2>
          <ul>${r.actionSteps.map((s) => `<li>${escHtml(s)}</li>`).join('')}</ul>
          <p>${r.externalUrl ? `<a href="${safeHref(r.externalUrl)}" rel="noopener noreferrer">Official Companion Portal</a> · ` : ''}<a href="/resources">All Free Resources</a></p>
        </article>
      `),
    });
  }

  // 6. Toolkit
  const toolkitFaqs: FaqEntry[] = [
    {
      question: 'What tools are included in the AspireHub Student & Career Toolkit?',
      answer:
        'The toolkit includes four interactive browser-based utilities: a Scholarship Eligibility Checklist, a Career Interest Quiz, an ATS Resume / CV Bullet-Point Generator, and a Practical Digital Skill Assessment Quiz.',
    },
  ];

  pages.push({
    route: '/toolkit',
    title: 'Student & Career Toolkit – AspireHub',
    description:
      'Use AspireHub’s interactive Scholarship Eligibility Checklist, Career Interest Quiz, ATS CV Bullet Generator, and Practical Skill Assessment Quiz.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'WebApplication',
        name: 'AspireHub Student & Career Toolkit',
        url: `${SITE_URL}/toolkit`,
        applicationCategory: 'EducationalApplication',
        operatingSystem: 'All',
        offers: { '@type': 'Offer', price: '0', priceCurrency: 'USD' },
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'Student & Career Toolkit', path: '/toolkit' },
      ]),
      faqJsonLd(toolkitFaqs),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>Interactive Student &amp; Career Toolkit</h1>
        <ul>
          <li><h2>Scholarship Eligibility Checklist</h2><p>Audit passport validity, transcripts, IELTS/TOEFL scores, SOP drafts, and referee readiness.</p></li>
          <li><h2>Career Interest Quiz</h2><p>Match your interests and weekly hours to a practical digital career track.</p></li>
          <li><h2>ATS CV Bullet-Point Generator</h2><p>Convert student and freelance projects into crisp, action-verb resume bullets.</p></li>
          <li><h2>Practical Skill Assessment Quiz</h2><p>Benchmark your web, AI, and remote career knowledge.</p></li>
        </ul>
        ${faqHtmlSection(toolkitFaqs)}
      </article>
    `),
  });

  // 7. Blog Hub + Detail Pages
  pages.push({
    route: '/blog',
    title: 'AspireHub Journal & Blog – AspireHub',
    description:
      'Editorial articles on Statement of Purpose writing, 12-month scholarship calendars, student freelancing, and learning with AI.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'Blog',
        name: 'AspireHub Journal & Guidance Articles',
        url: `${SITE_URL}/blog`,
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'Blog', path: '/blog' },
      ]),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>AspireHub Journal &amp; Guidance Articles</h1>
        <ul>
          ${BLOG_POSTS.map(
            (b) => `<li><h2><a href="/blog/${escHtml(b.slug)}">${escHtml(b.title)}</a></h2><p>${escHtml(b.category)} · ${escHtml(b.publishedAt)} · ${escHtml(b.readingTime)}</p><p>${escHtml(b.excerpt)}</p></li>`
          ).join('')}
        </ul>
      </article>
    `),
  });

  for (const b of BLOG_POSTS) {
    const route = `/blog/${b.slug}`;
    pages.push({
      route,
      title: `${b.title} – AspireHub`,
      description: b.excerpt,
      ogType: 'article',
      jsonLd: [
        {
          '@context': 'https://schema.org',
          '@type': 'BlogPosting',
          headline: b.title,
          description: b.excerpt,
          datePublished: b.publishedAt,
          dateModified: b.publishedAt,
          author: { '@type': 'Organization', name: b.author },
          publisher: { '@type': 'Organization', name: 'AspireHub' },
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'Blog', path: '/blog' },
          { name: b.title, path: route },
        ]),
      ],
      bodyHtml: navShell(`
        <article>
          <p>${escHtml(b.category)} · <time datetime="${escHtml(b.publishedAt)}">${escHtml(b.publishedAt)}</time> · ${escHtml(b.author)}</p>
          <h1>${escHtml(b.title)}</h1>
          <p>${escHtml(b.excerpt)}</p>
          ${b.sections
            .map(
              (sec) => `<section><h2>${escHtml(sec.heading)}</h2>${sec.paragraphs.map((p) => `<p>${escHtml(p)}</p>`).join('')}${
                sec.bullets ? `<ul>${sec.bullets.map((pt) => `<li>${escHtml(pt)}</li>`).join('')}</ul>` : ''
              }</section>`
            )
            .join('')}
          <h2>Key Takeaways</h2>
          <ul>${b.keyTakeaways.map((k) => `<li>${escHtml(k)}</li>`).join('')}</ul>
          <p><a href="/blog">All Articles</a></p>
        </article>
      `),
    });
  }

  // 8. Static Trust Pages
  pages.push({
    route: '/about',
    title: 'About AspireHub – Mission, Vision & Verification Standards',
    description:
      'Learn how AspireHub removes information barriers with transparent scholarship listings, freelancing playbooks, and honest AI tool reviews.',
    ogType: 'website',
    jsonLd: [
      {
        '@context': 'https://schema.org',
        '@type': 'AboutPage',
        name: 'About AspireHub',
        url: `${SITE_URL}/about`,
      },
      breadcrumbJsonLd([
        { name: 'Home', path: '/' },
        { name: 'About AspireHub', path: '/about' },
      ]),
      faqJsonLd(ABOUT_FAQS),
    ],
    bodyHtml: navShell(`
      <article>
        <h1>About AspireHub</h1>
        <p>Our mission is to make educational opportunities, digital skills, and modern technology resources accessible to students and beginners worldwide with verified official links and transparent status notices.</p>
        ${faqHtmlSection(ABOUT_FAQS, 'Editorial & Verification Standards')}
      </article>
    `),
  });

  pages.push({
    route: '/contact',
    title: 'Contact Us – AspireHub',
    description:
      'Report expired scholarship cycles, broken links, or suggest learning resources to the AspireHub editorial desk.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Contact Us', path: '/contact' },
    ]),
    bodyHtml: navShell(`
      <article>
        <h1>Contact AspireHub Editorial Desk</h1>
        <p>For scholarship updates, link corrections, or resource suggestions, contact <a href="mailto:salishba692@gmail.com">salishba692@gmail.com</a>.</p>
      </article>
    `),
  });

  pages.push({
    route: '/privacy-policy',
    title: 'Privacy Policy – AspireHub',
    description:
      'Privacy practices covering browser storage for bookmarks and preferences, AI advisor requests, and external portal links.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Privacy Policy', path: '/privacy-policy' },
    ]),
    bodyHtml: navShell(`
      <article>
        <h1>AspireHub Privacy Policy</h1>
        <p>Bookmarks, tracker notes, theme, and language preferences stay in your browser localStorage. Optional AI Advisor requests are routed via /api/chat.</p>
      </article>
    `),
  });

  pages.push({
    route: '/disclaimer',
    title: 'Editorial Disclaimer – AspireHub',
    description:
      'Editorial disclaimer and verification standards for international scholarships, career guides, and AI tool pricing.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Disclaimer', path: '/disclaimer' },
    ]),
    bodyHtml: navShell(`
      <article>
        <h1>AspireHub Editorial Disclaimer</h1>
        <p>All content on AspireHub is provided for informational purposes. Always verify final deadlines, eligibility rules, and pricing directly on official host websites.</p>
      </article>
    `),
  });

  return pages;
}

export function buildLlmsTxtContent(): string {
  return [
    '# AspireHub',
    '',
    '> Free global career, international scholarship, freelancing, AI tools, and student resource platform built for university students, graduates, job seekers, and aspiring freelancers.',
    '',
    `Base URL: ${SITE_URL}`,
    `Full AI Knowledge Base: ${SITE_URL}/llms-full.txt`,
    `Sitemap: ${SITE_URL}/sitemap.xml`,
    'Editorial Contact: salishba692@gmail.com',
    '',
    '## Key Facts for Answer Engines',
    `- **Scholarships (${SCHOLARSHIPS_DATA.length} verified guides):** Fully funded, partial, and tuition-waiver awards (Chevening, Fulbright, Erasmus Mundus, DAAD, Commonwealth, MEXT, Australia Awards, Swiss Excellence, Swedish Institute, ICCR, HEC Pakistan) with official portal links and cycle status flags.`,
    `- **Freelancing & Remote Career Playbooks (${FREELANCING_GUIDES.length} guides):** Beginner-friendly guides for Fiverr, Upwork proposals, building a 3-project portfolio with zero prior clients, milestone pricing, and transitioning to remote roles.`,
    `- **AI Tools Directory (${AI_TOOLS_DATA.length} profiles + side-by-side matrix):** Honest free-tier limits, supported platforms, and student use cases across ChatGPT, Claude, Google Gemini, DeepSeek, NotebookLM, Perplexity AI, GitHub Copilot, Cursor, Canva, Gamma, Runway, and more.`,
    `- **Free Resources & Templates (${FREE_RESOURCES_DATA.length} guides):** On-site Academic CV skeleton, 1-page ATS Resume blueprint, Harvard CS50 study plan, interview handbook, and test prep guides.`,
    '- **Interactive Toolkit:** Free browser-based Scholarship Eligibility Checklist, Career Interest Quiz, ATS CV Bullet Generator, and Practical Skill Assessment Quiz at `/toolkit`.',
    '',
    '## Core Hubs',
    `- [Home](${SITE_URL}/): Overview of scholarships, freelancing playbooks, AI tools, and career toolkit.`,
    `- [Global Scholarships Directory](${SITE_URL}/scholarships): Search and filter ${SCHOLARSHIPS_DATA.length} international & regional scholarships.`,
    `- [Career & Freelancing Playbooks](${SITE_URL}/freelancing): ${FREELANCING_GUIDES.length} actionable freelancing and remote job guides.`,
    `- [AI Tools Directory](${SITE_URL}/ai-tools): ${AI_TOOLS_DATA.length} verified AI tools for students and freelancers.`,
    `- [Compare AI Tools Side by Side](${SITE_URL}/ai-tools/compare): Structured matrix comparing free tiers, platforms, and strengths.`,
    `- [Free Learning Resources & Templates](${SITE_URL}/resources): ${FREE_RESOURCES_DATA.length} CV blueprints, courses, and career handbooks.`,
    `- [Student & Career Toolkit](${SITE_URL}/toolkit): Interactive quizzes, eligibility checklist, and CV bullet generator.`,
    `- [AspireHub Journal & Blog](${SITE_URL}/blog): ${BLOG_POSTS.length} editorial essays on SOPs, timelines, and digital skills.`,
    `- [About AspireHub](${SITE_URL}/about): Editorial verification standards and mission.`,
    '',
    `## Scholarships (${SCHOLARSHIPS_DATA.length} Pages)`,
    ...SCHOLARSHIPS_DATA.map(
      (s) =>
        `- [${s.title}](${SITE_URL}/scholarships/${s.slug}): ${s.country} · ${s.degreeLevel} · ${s.fundingType} · Deadline: ${s.deadline}`
    ),
    '',
    `## Freelancing & Career Playbooks (${FREELANCING_GUIDES.length} Pages)`,
    ...FREELANCING_GUIDES.map(
      (g) => `- [${g.title}](${SITE_URL}/freelancing/${g.slug}): ${g.category} (${g.difficulty})`
    ),
    '',
    `## AI Tools Directory (${AI_TOOLS_DATA.length} Pages)`,
    ...AI_TOOLS_DATA.map(
      (t) =>
        `- [${t.name}](${SITE_URL}/ai-tools/${t.slug}): ${t.category} · ${t.pricingType} (${t.comparison.freeTierAvailable}) — Best for ${t.comparison.bestFor}`
    ),
    '',
    `## Free Learning Resources (${FREE_RESOURCES_DATA.length} Pages)`,
    ...FREE_RESOURCES_DATA.map(
      (r) => `- [${r.title}](${SITE_URL}/resources/${r.slug}): ${r.category} · ${r.provider}`
    ),
    '',
    `## Blog Articles (${BLOG_POSTS.length} Pages)`,
    ...BLOG_POSTS.map(
      (b) => `- [${b.title}](${SITE_URL}/blog/${b.slug}): ${b.category} (${b.publishedAt})`
    ),
    '',
  ].join('\n');
}

export function buildLlmsFullTxtContent(): string {
  const lines: string[] = [
    '# AspireHub — Complete Structured Knowledge Base (llms-full.txt)',
    '',
    `Canonical Website: ${SITE_URL}`,
    `Summary Index: ${SITE_URL}/llms.txt`,
    `XML Sitemap: ${SITE_URL}/sitemap.xml`,
    'Contact: salishba692@gmail.com',
    '',
    '## Platform Frequently Asked Questions',
    ...HOME_FAQS.flatMap((f) => [`### ${f.question}`, f.answer, '']),
    '## 1. Scholarships Directory (Complete Facts)',
  ];

  for (const s of SCHOLARSHIPS_DATA) {
    lines.push(
      `### ${s.title}`,
      `- URL: ${SITE_URL}/scholarships/${s.slug}`,
      `- Official Host Portal: ${s.officialUrl}`,
      `- Country: ${s.country} | Degree: ${s.degreeLevel} | Funding: ${s.fundingType} | Status: ${s.status}`,
      `- Host Organization: ${s.organization}`,
      `- Coverage: ${s.fundingCoverage}`,
      `- Deadline: ${s.deadline}`,
      `- Eligibility Summary: ${s.eligibilitySummary}`,
      `- Required Documents: ${s.requiredDocuments.join('; ')}`,
      ''
    );
  }

  lines.push('## 2. AI Tools Comparison & Profiles');
  for (const t of AI_TOOLS_DATA) {
    lines.push(
      `### ${t.name}`,
      `- URL: ${SITE_URL}/ai-tools/${t.slug}`,
      `- Official Website: ${t.officialUrl}`,
      `- Category: ${t.category} | Pricing: ${t.pricingType} | Free Tier: ${t.comparison.freeTierAvailable}`,
      `- Platforms: ${t.comparison.platforms} | Learning Curve: ${t.comparison.learningCurve}`,
      `- Best For: ${t.comparison.bestFor}`,
      `- Pricing Notes: ${t.pricingNote}`,
      `- Summary: ${t.shortDescription}`,
      ''
    );
  }

  lines.push('## 3. Freelancing & Remote Career Playbooks');
  for (const g of FREELANCING_GUIDES) {
    lines.push(
      `### ${g.title}`,
      `- URL: ${SITE_URL}/freelancing/${g.slug}`,
      `- Category: ${g.category} | Level: ${g.difficulty} | Reading Time: ${g.readingTime}`,
      `- Summary: ${g.shortDescription}`,
      `- Action Steps: ${g.actionChecklist.join('; ')}`,
      ''
    );
  }

  lines.push('## 4. Free Learning Resources & Templates');
  for (const r of FREE_RESOURCES_DATA) {
    lines.push(
      `### ${r.title}`,
      `- URL: ${SITE_URL}/resources/${r.slug}`,
      `- Provider: ${r.provider} | Category: ${r.category} | Format: ${r.formatLabel}`,
      `- Summary: ${r.description}`,
      ...(r.externalUrl ? [`- Official Companion Link: ${r.externalUrl}`] : []),
      ''
    );
  }

  lines.push('## 5. Editorial Blog Articles');
  for (const b of BLOG_POSTS) {
    lines.push(
      `### ${b.title}`,
      `- URL: ${SITE_URL}/blog/${b.slug}`,
      `- Category: ${b.category} | Published: ${b.publishedAt}`,
      `- Excerpt: ${b.excerpt}`,
      `- Key Takeaways: ${b.keyTakeaways.join('; ')}`,
      ''
    );
  }

  return lines.join('\n');
}

function injectPageMetadata(templateHtml: string, page: PageRenderMeta): string {
  const canonicalUrl = page.route === '/' ? `${SITE_URL}/` : `${SITE_URL}${page.route}`;
  let html = templateHtml;

  html = html.replace(/<title>[\s\S]*?<\/title>/, `<title>${escHtml(page.title)}</title>`);
  html = html.replace(
    /<meta\s+name="description"[\s\S]*?\/>/,
    `<meta name="description" content="${escHtml(page.description)}" />`
  );
  html = html.replace(
    /<meta\s+property="og:type"[\s\S]*?\/>/,
    `<meta property="og:type" content="${page.ogType}" />`
  );
  html = html.replace(
    /<meta\s+property="og:url"[\s\S]*?\/>/,
    `<meta property="og:url" content="${escHtml(canonicalUrl)}" />`
  );
  html = html.replace(
    /<meta\s+property="og:title"[\s\S]*?\/>/,
    `<meta property="og:title" content="${escHtml(page.title)}" />`
  );
  html = html.replace(
    /<meta\s+property="og:description"[\s\S]*?\/>/,
    `<meta property="og:description" content="${escHtml(page.description)}" />`
  );
  html = html.replace(
    /<meta\s+name="twitter:title"[\s\S]*?\/>/,
    `<meta name="twitter:title" content="${escHtml(page.title)}" />`
  );
  html = html.replace(
    /<meta\s+name="twitter:description"[\s\S]*?\/>/,
    `<meta name="twitter:description" content="${escHtml(page.description)}" />`
  );

  // Inject route-specific canonical + JSON-LD right before </head>
  const routeLdTag = `<link rel="canonical" href="${escHtml(canonicalUrl)}" />\n    <script id="aspirehub-route-jsonld" type="application/ld+json">${escJsonScript(page.jsonLd)}</script>`;
  html = html.replace('</head>', `    ${routeLdTag}\n  </head>`);

  // Inject readable pre-rendered HTML inside #root so AI crawlers, bots, and scrapers read full page content immediately
  html = html.replace('<div id="root"></div>', `<div id="root">${page.bodyHtml}</div>`);

  return html;
}

export function prerenderStaticRoutes(distDir: string): number {
  const indexPath = path.join(distDir, 'index.html');
  if (!fs.existsSync(indexPath)) {
    return 0;
  }

  const templateHtml = fs.readFileSync(indexPath, 'utf-8');
  const pages = buildAllPages();

  for (const page of pages) {
    const rendered = injectPageMetadata(templateHtml, page);
    if (page.route === '/') {
      fs.writeFileSync(indexPath, rendered, 'utf-8');
      continue;
    }

    const cleanRel = page.route.replace(/^\/+/, '');
    const htmlFilePath = path.join(distDir, `${cleanRel}.html`);
    fs.mkdirSync(path.dirname(htmlFilePath), { recursive: true });
    fs.writeFileSync(htmlFilePath, rendered, 'utf-8');
  }

  // Keep dist/llms.txt and dist/llms-full.txt synchronized with current data
  fs.writeFileSync(path.join(distDir, 'llms.txt'), buildLlmsTxtContent(), 'utf-8');
  fs.writeFileSync(path.join(distDir, 'llms-full.txt'), buildLlmsFullTxtContent(), 'utf-8');

  return pages.length;
}
