import fs from 'fs';
import path from 'path';
import { AI_TOOLS_DATA } from '../src/data/aiToolsData';
import { BLOG_POSTS } from '../src/data/blogData';
import { FREELANCING_GUIDES } from '../src/data/freelancingData';
import { FREE_RESOURCES_DATA } from '../src/data/resourcesData';
import { SCHOLARSHIPS_DATA } from '../src/data/scholarshipsData';

const SITE_URL = 'https://careerguidance-five.vercel.app';

interface PageRenderMeta {
  route: string; // e.g. '/' or '/scholarships' or '/scholarships/chevening-uk-government-scholarships'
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
      <a href="/disclaimer">Disclaimer</a>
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
        url: SITE_URL,
        logo: `${SITE_URL}/logo-512.png`,
        image: `${SITE_URL}/og-image.jpg`,
        description:
          'Educational and career guidance platform for scholarships, freelancing playbooks, AI tools directory, and free learning resources.',
      },
      {
        '@context': 'https://schema.org',
        '@type': 'WebSite',
        name: 'AspireHub',
        url: `${SITE_URL}/`,
        inLanguage: ['en', 'es', 'fr', 'ur', 'ar'],
        description:
          'Explore international scholarships, remote jobs, freelancing playbooks, verified AI tools, and free learning guides on AspireHub.',
      },
    ],
    bodyHtml: navShell(`
      <h1>Build Your Global Study &amp; Digital Career Roadmap</h1>
      <p>AspireHub brings together ${SCHOLARSHIPS_DATA.length} verified scholarships, ${FREELANCING_GUIDES.length} freelancing &amp; remote career playbooks, ${AI_TOOLS_DATA.length} AI tools with side-by-side comparison, ${FREE_RESOURCES_DATA.length} free CV &amp; learning guides, and ${BLOG_POSTS.length} editorial articles.</p>
      <section>
        <h2>Featured Scholarships</h2>
        <ul>${SCHOLARSHIPS_DATA.map((s) => `<li><a href="/scholarships/${escHtml(s.slug)}">${escHtml(s.title)}</a> — ${escHtml(s.country)} (${escHtml(s.degreeLevel)}, ${escHtml(s.fundingType)})</li>`).join('')}</ul>
      </section>
      <section>
        <h2>Freelancing &amp; Remote Career Playbooks</h2>
        <ul>${FREELANCING_GUIDES.map((g) => `<li><a href="/freelancing/${escHtml(g.slug)}">${escHtml(g.title)}</a> — ${escHtml(g.category)}</li>`).join('')}</ul>
      </section>
      <section>
        <h2>AI Tools Directory</h2>
        <ul>${AI_TOOLS_DATA.map((t) => `<li><a href="/ai-tools/${escHtml(t.slug)}">${escHtml(t.name)}</a> — ${escHtml(t.category)} (${escHtml(t.pricingType)})</li>`).join('')}</ul>
      </section>
      <section>
        <h2>Free Resources &amp; Templates</h2>
        <ul>${FREE_RESOURCES_DATA.map((r) => `<li><a href="/resources/${escHtml(r.slug)}">${escHtml(r.title)}</a> — ${escHtml(r.provider)}</li>`).join('')}</ul>
      </section>
      <section>
        <h2>Latest Journal Articles</h2>
        <ul>${BLOG_POSTS.map((b) => `<li><a href="/blog/${escHtml(b.slug)}">${escHtml(b.title)}</a> — ${escHtml(b.category)}</li>`).join('')}</ul>
      </section>
    `),
  });

  // 2. Scholarships Hub + Detail Pages
  pages.push({
    route: '/scholarships',
    title: 'Global Scholarships Directory – AspireHub',
    description:
      'Browse international, fully funded, undergraduate, Master’s, and PhD scholarships with eligibility criteria and official portal links.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Scholarships', path: '/scholarships' },
    ]),
    bodyHtml: navShell(`
      <h1>Global &amp; Regional Scholarships Directory</h1>
      <p>Explore ${SCHOLARSHIPS_DATA.length} verified scholarships across the UK, USA, Europe, Japan, Australia, Switzerland, Sweden, India, and Pakistan.</p>
      <ul>
        ${SCHOLARSHIPS_DATA.map(
          (s) => `<li><h2><a href="/scholarships/${escHtml(s.slug)}">${escHtml(s.title)}</a></h2><p>${escHtml(s.organization)} · ${escHtml(s.country)} · ${escHtml(s.degreeLevel)} · ${escHtml(s.fundingType)} · Deadline: ${escHtml(s.deadline)}</p><p>${escHtml(s.eligibilitySummary)}</p></li>`
        ).join('')}
      </ul>
    `),
  });

  for (const s of SCHOLARSHIPS_DATA) {
    const route = `/scholarships/${s.slug}`;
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
          description: s.eligibilitySummary,
          provider: { '@type': 'Organization', name: s.organization },
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'Scholarships', path: '/scholarships' },
          { name: s.title, path: route },
        ]),
      ],
      bodyHtml: navShell(`
        <p>${escHtml(s.country)} · ${escHtml(s.degreeLevel)} · ${escHtml(s.fundingType)} · Status: ${escHtml(s.status)}</p>
        <h1>${escHtml(s.title)}</h1>
        <p><strong>Organization:</strong> ${escHtml(s.organization)} | <strong>Deadline:</strong> ${escHtml(s.deadline)} | <strong>Coverage:</strong> ${escHtml(s.fundingCoverage)}</p>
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
        <p><a href="/scholarships">Back to All Scholarships</a> · <a href="/toolkit?tab=eligibility">Scholarship Eligibility Checklist</a></p>
      `),
    });
  }

  // 3. Freelancing Hub + Detail Pages
  pages.push({
    route: '/freelancing',
    title: 'Career & Freelancing Playbooks – AspireHub',
    description:
      'Step-by-step playbooks for Fiverr, Upwork, remote jobs, building a portfolio with zero clients, and client communication.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Career & Freelancing', path: '/freelancing' },
    ]),
    bodyHtml: navShell(`
      <h1>Freelancing &amp; Remote Career Playbooks</h1>
      <p>Read ${FREELANCING_GUIDES.length} practical guides on starting freelancing, landing remote internships, pricing, and building a portfolio.</p>
      <ul>
        ${FREELANCING_GUIDES.map(
          (g) => `<li><h2><a href="/freelancing/${escHtml(g.slug)}">${escHtml(g.title)}</a></h2><p>${escHtml(g.category)} · ${escHtml(g.readingTime)} · ${escHtml(g.difficulty)}</p><p>${escHtml(g.shortDescription)}</p></li>`
        ).join('')}
      </ul>
    `),
  });

  for (const g of FREELANCING_GUIDES) {
    const route = `/freelancing/${g.slug}`;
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
      ],
      bodyHtml: navShell(`
        <p>${escHtml(g.category)} · ${escHtml(g.readingTime)} · ${escHtml(g.difficulty)}</p>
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
        <p><a href="/freelancing">All Freelancing Guides</a> · <a href="/toolkit?tab=career-quiz">Career Interest Quiz</a></p>
      `),
    });
  }

  // 4. AI Tools Hub, Compare, and Detail Pages
  pages.push({
    route: '/ai-tools',
    title: 'AI Tools Directory – AspireHub',
    description:
      'Explore 20 verified AI tools for students, coding, writing, research, images, video, and presentations with honest free-tier details.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'AI Tools Directory', path: '/ai-tools' },
    ]),
    bodyHtml: navShell(`
      <h1>AI Tools Directory for Students &amp; Freelancers</h1>
      <p>Compare ${AI_TOOLS_DATA.length} verified AI tools across coding, research, writing, design, video, and productivity. <a href="/ai-tools/compare">Compare Tools Side by Side</a></p>
      <ul>
        ${AI_TOOLS_DATA.map(
          (t) => `<li><h2><a href="/ai-tools/${escHtml(t.slug)}">${escHtml(t.name)}</a></h2><p>${escHtml(t.category)} · ${escHtml(t.pricingType)} — ${escHtml(t.pricingNote)}</p><p>${escHtml(t.shortDescription)}</p></li>`
        ).join('')}
      </ul>
    `),
  });

  pages.push({
    route: '/ai-tools/compare',
    title: 'Compare AI Tools Side by Side – AspireHub',
    description:
      'Compare pricing tiers, free limits, supported platforms, and learning curves across leading AI tools on AspireHub.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'AI Tools Directory', path: '/ai-tools' },
      { name: 'Compare AI Tools', path: '/ai-tools/compare' },
    ]),
    bodyHtml: navShell(`
      <h1>Compare AI Tools Side by Side</h1>
      <p>Side-by-side comparison of free tiers, platforms, learning curve, and key strengths across our verified AI directory.</p>
      <table>
        <thead><tr><th>Tool</th><th>Category</th><th>Pricing</th><th>Free Tier</th><th>Best For</th></tr></thead>
        <tbody>
          ${AI_TOOLS_DATA.map(
            (t) => `<tr><td><a href="/ai-tools/${escHtml(t.slug)}">${escHtml(t.name)}</a></td><td>${escHtml(t.category)}</td><td>${escHtml(t.pricingType)}</td><td>${escHtml(t.comparison.freeTierAvailable)}</td><td>${escHtml(t.comparison.bestFor)}</td></tr>`
          ).join('')}
        </tbody>
      </table>
    `),
  });

  for (const t of AI_TOOLS_DATA) {
    const route = `/ai-tools/${t.slug}`;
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
          description: t.shortDescription,
        },
        breadcrumbJsonLd([
          { name: 'Home', path: '/' },
          { name: 'AI Tools Directory', path: '/ai-tools' },
          { name: t.name, path: route },
        ]),
      ],
      bodyHtml: navShell(`
        <p>${escHtml(t.category)} · ${escHtml(t.pricingType)}</p>
        <h1>${escHtml(t.name)}</h1>
        <p>${escHtml(t.fullDescription)}</p>
        <p><strong>Pricing:</strong> ${escHtml(t.pricingNote)} | <strong>Free Tier:</strong> ${escHtml(t.comparison.freeTierAvailable)} | <strong>Platforms:</strong> ${escHtml(t.comparison.platforms)}</p>
        <h2>Main Features</h2>
        <ul>${t.mainFeatures.map((f) => `<li>${escHtml(f)}</li>`).join('')}</ul>
        <h2>Practical Use Cases</h2>
        <ul>${t.useCases.map((u) => `<li>${escHtml(u)}</li>`).join('')}</ul>
        <h2>Considerations &amp; Limitations</h2>
        <ul>${t.limitations.map((l) => `<li>${escHtml(l)}</li>`).join('')}</ul>
        <p><a href="${safeHref(t.officialUrl)}" rel="noopener noreferrer">Visit ${escHtml(t.name)} Official Website</a> · <a href="/ai-tools/compare">Compare AI Tools</a> · <a href="/ai-tools">All AI Tools</a></p>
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
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Free Resources', path: '/resources' },
    ]),
    bodyHtml: navShell(`
      <h1>Free Online Courses, CV Templates &amp; Career Resources</h1>
      <ul>
        ${FREE_RESOURCES_DATA.map(
          (r) => `<li><h2><a href="/resources/${escHtml(r.slug)}">${escHtml(r.title)}</a></h2><p>${escHtml(r.provider)} · ${escHtml(r.category)} · ${escHtml(r.readingTime)}</p><p>${escHtml(r.description)}</p></li>`
        ).join('')}
      </ul>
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
        <p>${escHtml(r.category)} · ${escHtml(r.provider)} · ${escHtml(r.readingTime)}</p>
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
      `),
    });
  }

  // 6. Toolkit
  pages.push({
    route: '/toolkit',
    title: 'Student & Career Toolkit – AspireHub',
    description:
      'Use AspireHub’s interactive Scholarship Eligibility Checklist, Career Interest Quiz, ATS CV Bullet Generator, and Practical Skill Assessment Quiz.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Student & Career Toolkit', path: '/toolkit' },
    ]),
    bodyHtml: navShell(`
      <h1>Interactive Student &amp; Career Toolkit</h1>
      <ul>
        <li><h2>Scholarship Eligibility Checklist</h2><p>Audit passport validity, transcripts, IELTS/TOEFL scores, SOP drafts, and referee readiness.</p></li>
        <li><h2>Career Interest Quiz</h2><p>Match your interests and weekly hours to a practical digital career track.</p></li>
        <li><h2>ATS CV Bullet-Point Generator</h2><p>Convert student and freelance projects into crisp, action-verb resume bullets.</p></li>
        <li><h2>Practical Skill Assessment Quiz</h2><p>Benchmark your web, AI, and remote career knowledge.</p></li>
      </ul>
    `),
  });

  // 7. Blog Hub + Detail Pages
  pages.push({
    route: '/blog',
    title: 'AspireHub Journal & Blog – AspireHub',
    description:
      'Editorial articles on Statement of Purpose writing, 12-month scholarship calendars, student freelancing, and learning with AI.',
    ogType: 'website',
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'Blog', path: '/blog' },
    ]),
    bodyHtml: navShell(`
      <h1>AspireHub Journal &amp; Guidance Articles</h1>
      <ul>
        ${BLOG_POSTS.map(
          (b) => `<li><h2><a href="/blog/${escHtml(b.slug)}">${escHtml(b.title)}</a></h2><p>${escHtml(b.category)} · ${escHtml(b.publishedAt)} · ${escHtml(b.readingTime)}</p><p>${escHtml(b.excerpt)}</p></li>`
        ).join('')}
      </ul>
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
        <p>${escHtml(b.category)} · ${escHtml(b.publishedAt)} · ${escHtml(b.author)}</p>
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
    jsonLd: breadcrumbJsonLd([
      { name: 'Home', path: '/' },
      { name: 'About AspireHub', path: '/about' },
    ]),
    bodyHtml: navShell(`
      <h1>About AspireHub</h1>
      <p>Our mission is to make educational opportunities, digital skills, and modern technology resources accessible to students and beginners worldwide with verified official links and transparent status notices.</p>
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
      <h1>Contact AspireHub Editorial Desk</h1>
      <p>For scholarship updates, link corrections, or resource suggestions, contact <a href="mailto:salishba692@gmail.com">salishba692@gmail.com</a>.</p>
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
      <h1>AspireHub Privacy Policy</h1>
      <p>Bookmarks, tracker notes, theme, and language preferences stay in your browser localStorage. Optional AI Advisor requests are routed via /api/chat.</p>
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
      <h1>AspireHub Editorial Disclaimer</h1>
      <p>All content on AspireHub is provided for informational purposes. Always verify final deadlines, eligibility rules, and pricing directly on official host websites.</p>
    `),
  });

  return pages;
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

  return pages.length;
}
