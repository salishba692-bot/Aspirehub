(function () {
  // 1. Eligibility Checklist
  var ELIG_KEY = 'aspirehub_php_eligibility';
  var ELIG_ITEMS = [
    { id: 'passport', label: 'Valid passport / national ID verified (6+ months validity).' },
    { id: 'transcripts', label: 'Official academic transcripts and degree certificates translated/attested.' },
    { id: 'english', label: 'IELTS, TOEFL, or English Proficiency Certificate checked against target portal.' },
    { id: 'sop', label: 'Tailored Statement of Purpose (SOP) connecting past projects to future goals.' },
    { id: 'referees', label: 'Two academic or professional referees briefed with your updated CV.' },
    { id: 'deadline', label: 'Confirmed exact intake deadline directly on the official host portal.' }
  ];

  var eligContainer = document.getElementById('eligChecklistContainer');
  var eligBadge = document.getElementById('eligScoreBadge');
  var eligBar = document.getElementById('eligProgressBar');

  function loadEligState() {
    try {
      var raw = localStorage.getItem(ELIG_KEY);
      return raw ? JSON.parse(raw) : {};
    } catch (e) {
      return {};
    }
  }

  function renderElig() {
    if (!eligContainer) return;
    var state = loadEligState();
    eligContainer.innerHTML = '';
    var done = 0;

    ELIG_ITEMS.forEach(function (item) {
      var checked = Boolean(state[item.id]);
      if (checked) done++;

      var label = document.createElement('label');
      label.className = 'ah-subcard p-3 d-flex align-items-center gap-3 mb-0 cursor-pointer';

      var input = document.createElement('input');
      input.type = 'checkbox';
      input.className = 'form-check-input m-0 flex-shrink-0';
      input.checked = checked;
      input.addEventListener('change', function () {
        var next = loadEligState();
        next[item.id] = input.checked;
        try { localStorage.setItem(ELIG_KEY, JSON.stringify(next)); } catch (e) {}
        renderElig();
      });

      var span = document.createElement('span');
      span.className = 'small ' + (checked ? 'text-decoration-line-through ah-text-muted' : 'fw-medium');
      span.textContent = item.label;

      label.appendChild(input);
      label.appendChild(span);
      eligContainer.appendChild(label);
    });

    var pct = Math.round((done / ELIG_ITEMS.length) * 100);
    if (eligBadge) eligBadge.textContent = done + ' / ' + ELIG_ITEMS.length + ' Ready';
    if (eligBar) eligBar.style.width = pct + '%';
  }
  renderElig();

  // 2. Career Interest Quiz
  var careerForm = document.getElementById('careerQuizForm');
  var careerRes = document.getElementById('careerQuizResult');
  var TRACK_INFO = {
    dev: {
      title: 'Full-Stack Web & WordPress / Custom UI Development',
      plan: 'Build 3 real-world responsive projects (HTML, CSS, Bootstrap, PHP/MySQL or JS) and showcase live demos before pitching clients.'
    },
    design: {
      title: 'UI/UX Design & High-Converting Landing Page Systems',
      plan: 'Create 3 before/after redesign case studies in Figma/Canva and package clear scope deliverables for startups.'
    },
    writing: {
      title: 'Technical Writing, Documentation & SEO Content Strategy',
      plan: 'Publish 4 structured long-form tutorials or product breakdowns and pitch SaaS / education teams.'
    },
    data: {
      title: 'Data Analysis, SQL Reporting & Automation Workflows',
      plan: 'Build SQL + Excel/Looker dashboards on public datasets and offer cleanup + reporting retainers.'
    }
  };

  if (careerForm && careerRes) {
    careerForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var interest = careerForm.interest.value;
      var hours = careerForm.hours.value;
      var info = TRACK_INFO[interest] || TRACK_INFO.dev;
      careerRes.classList.remove('d-none');
      careerRes.innerHTML = '';

      var h = document.createElement('h3');
      h.className = 'h6 fw-bold ah-text-accent mb-1';
      h.textContent = 'Recommended Track: ' + info.title;

      var p = document.createElement('p');
      p.className = 'small mb-0';
      p.textContent = info.plan + ' With ' + hours + '+ hrs/week, aim to ship your first portfolio case study in 3 weeks.';

      careerRes.appendChild(h);
      careerRes.appendChild(p);
    });
  }

  // 3. ATS CV Bullet Generator
  var cvForm = document.getElementById('cvGenForm');
  var cvBox = document.getElementById('cvGenOutputBox');
  var cvOut = document.getElementById('cvGenOutputText');
  var cvCopy = document.getElementById('copyCvBulletBtn');

  if (cvForm && cvBox && cvOut) {
    cvForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var verb = document.getElementById('cvVerb').value;
      var task = document.getElementById('cvTask').value.trim();
      var tools = document.getElementById('cvTools').value.trim();
      var impact = document.getElementById('cvImpact').value.trim();
      var bullet = verb + ' ' + task + ' using ' + tools + ', ' + impact + '.';
      cvOut.textContent = bullet;
      cvBox.classList.remove('d-none');
    });
  }

  if (cvCopy && cvOut) {
    cvCopy.addEventListener('click', function () {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(cvOut.textContent || '');
        if (window.aspireToast) window.aspireToast('ATS bullet copied!');
      }
    });
  }

  // 4. Skill Assessment Quiz
  var QUESTIONS = [
    {
      q: '1. Why use PDO prepared statements in PHP + MySQL?',
      options: ['Faster CSS loading', 'Prevent SQL injection safely', 'Replace HTML forms'],
      answer: 1
    },
    {
      q: '2. What makes a freelance proposal stand out on Upwork?',
      options: ['Copy-pasting a 500-word bio', 'Addressing the client problem in line 1 with a relevant sample', 'Offering the lowest price blindly'],
      answer: 1
    },
    {
      q: '3. Which practice protects scholarship applicants from missed deadlines?',
      options: ['Relying on random social posts', 'Verifying dates directly on the official host portal', 'Submitting unverified drafts'],
      answer: 1
    },
    {
      q: '4. What should you do with AI-generated study notes or code?',
      options: ['Submit without checking', 'Verify facts, test code, and understand core logic', 'Ignore official documentation'],
      answer: 1
    },
    {
      q: '5. How can beginners build a portfolio with zero prior clients?',
      options: ['Wait indefinitely', 'Create 3 realistic self-initiated case studies solving real problems', 'Use fake testimonials'],
      answer: 1
    }
  ];

  var qWrap = document.getElementById('skillQuizQuestions');
  var gradeBtn = document.getElementById('gradeSkillQuizBtn');
  var scoreBox = document.getElementById('skillQuizScoreBox');

  if (qWrap) {
    QUESTIONS.forEach(function (item, idx) {
      var card = document.createElement('div');
      card.className = 'ah-subcard p-3';

      var title = document.createElement('div');
      title.className = 'small fw-bold mb-2';
      title.textContent = item.q;
      card.appendChild(title);

      item.options.forEach(function (opt, optIdx) {
        var lbl = document.createElement('label');
        lbl.className = 'd-flex align-items-center gap-2 small mb-1';
        var radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'sq_' + idx;
        radio.value = String(optIdx);
        radio.className = 'form-check-input m-0';
        var txt = document.createElement('span');
        txt.textContent = opt;
        lbl.appendChild(radio);
        lbl.appendChild(txt);
        card.appendChild(lbl);
      });

      qWrap.appendChild(card);
    });
  }

  if (gradeBtn && scoreBox) {
    gradeBtn.addEventListener('click', function () {
      var score = 0;
      QUESTIONS.forEach(function (item, idx) {
        var picked = document.querySelector('input[name="sq_' + idx + '"]:checked');
        if (picked && Number(picked.value) === item.answer) {
          score++;
        }
      });
      scoreBox.classList.remove('d-none');
      scoreBox.textContent = 'You scored ' + score + ' / ' + QUESTIONS.length + '. ' +
        (score >= 4 ? 'Strong foundation! Explore Freelancing Playbooks or Scholarships next.' : 'Review our Freelancing and AI Workflows guides to sharpen your fundamentals.');
    });
  }
})();
