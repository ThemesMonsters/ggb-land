// Year
const yearEl = document.getElementById('year');
if (yearEl) {
  yearEl.textContent = new Date().getFullYear();
}

// Sticky header
const header = document.getElementById('site-header');
const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 8);
onScroll();
window.addEventListener('scroll', onScroll, { passive: true });

// Mobile menu
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('open'));
mobileMenu?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mobileMenu.classList.remove('open')));

/* =========================================================
   DEMOS
   ========================================================= */

const categories = [
  { id: 'all', label: 'All', icon: 'bi-grid-3x3-gap' },
  { id: 'hospitality', label: 'Hospitality', icon: 'bi-buildings' },
  { id: 'food', label: 'Food & Drink', icon: 'bi-cup-hot' },
  { id: 'workspace', label: 'Workspace', icon: 'bi-laptop' },
  { id: 'sport', label: 'Sport & Active', icon: 'bi-trophy' },
  { id: 'events', label: 'Events', icon: 'bi-ticket-perforated' },
  { id: 'beauty', label: 'Beauty', icon: 'bi-star-fill' },
  { id: 'medical', label: 'Medical', icon: 'bi-heart-pulse' },
  { id: 'auto', label: 'Auto & EV', icon: 'bi-ev-front' },
  { id: 'entertainment', label: 'Entertainment', icon: 'bi-controller' },
  { id: 'education', label: 'Education', icon: 'bi-mortarboard' },
];

const demos = [
  {
    id: 'hotel',
    title: 'Hotels',
    desc: 'Pick the room on a property map with seasonal pricing.',
    cat: 'hospitality',
    image: themeData.themeUrl + '/images/demos/visual-booker-layout-hotels-preview.png',
    url: 'https://visualbooker.gogetthemes.com/hotels-visual-booking/'
  },
    { 
    id: 'football',
    title: 'Football fields',
    desc: 'Per-field schedules and equipment add-ons.',
    cat: 'sport',
    image: themeData.themeUrl + '/images/demos/visual-booker-layout-football-preview.png',
    url: 'https://visualbooker.gogetthemes.com/football-visual-booking-demo/'
  },
  {
    id: 'restaurant',
    title: 'Restaurants',
    desc: 'Real floor plan, table picking, deposits.',
    cat: 'food',
    image: themeData.themeUrl + '/images/demos/visual-booker-layout-restaurant-preview.png',
    url: 'https://visualbooker.gogetthemes.com/restaurant-visual-booking-demo/'
  },
  {
    id: 'sunbed',
    title: 'Sunbeds',
    desc: 'Sunbed picker, hourly or daily booking.',
    cat: 'workspace',
    image: themeData.themeUrl + '/images/demos/visual-booker-layout-sunbet-preview.png',
    url: 'https://visualbooker.gogetthemes.com/sunbed-booking-demo/'
  },

  {
    id: 'salon',
    title: 'Beauty salons',
    desc: 'Master, chair and service in one flow.',
    cat: 'beauty',
    image: themeData.themeUrl + '/images/demos/visual-booker-layout-beauty-salon-preview.png',
    url: 'https://visualbooker.gogetthemes.com/beauty-salon-visual-booking-demo/'
  },
  {
    id: 'bungalow',
    title: 'Bungalow',
    desc: 'Bungalows, villas or room.',
    cat: 'medical',
    image: themeData.themeUrl + '/images/demos/visual-booker-layout-bungalows-preview.png',
    url: 'https://visualbooker.gogetthemes.com/bungalow-visual-booking-demo/'
  },
  {
    id: 'cinema',
    title: 'Cinema',
    desc: 'Per-seat picker with snack add-ons.',
    cat: 'entertainment',
    image: themeData.themeUrl + './images/demos/cinema.jpg'
  },
  {
    id: 'courses',
    title: 'Courses',
    desc: 'Sell seats per group or session.',
    cat: 'education',
    image: themeData.themeUrl + './images/demos/courses.jpg'
  },
  {
    id: 'ev',
    title: 'EV charging',
    desc: 'Per-charger sessions billed by kWh or time.',
    cat: 'auto',
    image: themeData.themeUrl + './images/demos/ev.jpg'
  },
  {
    id: 'conference',
    title: 'Conferences',
    desc: 'Numbered halls, badge printing, QR.',
    cat: 'events',
    image: themeData.themeUrl + './images/demos/conference.jpg'
  }
];

const filtersBox = document.getElementById('demoFilters');
const gridBox = document.getElementById('demoGrid');
const emptyBox = document.getElementById('demoEmpty');
const searchEl = document.getElementById('demoSearch');
const statTotal = document.getElementById('statTotal');

if (statTotal) statTotal.textContent = demos.length + '+';

let activeCat = 'all';
let query = '';

function renderFilters() {
  filtersBox.innerHTML = categories.map(c => {
    const count = c.id === 'all' ? demos.length : demos.filter(d => d.cat === c.id).length;
    return `
      <button class="demo-filter ${c.id === activeCat ? 'active' : ''}" data-cat="${c.id}">
        <i class="bi ${c.icon}"></i> ${c.label}
        <span class="count">${count}</span>
      </button>
    `;
  }).join('');

  filtersBox.querySelectorAll('.demo-filter').forEach(btn => {
    btn.addEventListener('click', () => {
      activeCat = btn.dataset.cat;
      renderFilters();
      renderGrid();
    });
  });
}

function renderGrid() {
  const q = query.trim().toLowerCase();

  const list = demos.filter(d => {
    const inCat = activeCat === 'all' || d.cat === activeCat;
    if (!inCat) return false;
    if (!q) return true;
    return (d.title + d.desc + d.cat).toLowerCase().includes(q);
  });

  if (!list.length) {
    gridBox.innerHTML = '';
    emptyBox.hidden = false;
    return;
  }

  emptyBox.hidden = true;

  gridBox.innerHTML = list.map(d => `
    <a href="${d.url || '#'}" 
       class="demo-card" 
       data-id="${d.id}"
       ${d.url ? 'target="_blank"' : ''}>
      
      <div class="demo-bg" style="
        background-image: url('${d.image || ''}');
        background-size: cover;
        background-position: center;
      "></div>

      <div class="demo-content">
        <h6>${d.title}</h6>
        <p>${d.desc}</p>
        <i class="bi bi-arrow-up-right arrow"></i>
      </div>

    </a>
  `).join('');
}

if (filtersBox && gridBox && emptyBox && searchEl) {
  renderFilters();
  renderGrid();

  searchEl.addEventListener('input', e => {
    query = e.target.value;
    renderGrid();
  });
}



document.addEventListener("DOMContentLoaded", () => {
  // 1. УМНЫЙ СПЛИТ ТЕКСТА (Сначала на слова, потом на буквы)
  const textContainers = document.querySelectorAll('.float-card .fw-semibold, .float-card .text-muted');
  
  textContainers.forEach(container => {
      const text = container.textContent.trim();
      container.innerHTML = ''; // Очищаем старый текст
      
      // Разделяем строку на слова по пробелам
      const words = text.split(' ');
      let globalLetterIndex = 0; // Общий счетчик букв для плавной задержки всей строки

      words.forEach((word, wordIndex) => {
          // Создаем обертку для каждого слова
          const wordSpan = document.createElement('span');
          wordSpan.classList.add('word-span');
          
          // Разбираем слово на буквы
          const letters = Array.from(word);
          letters.forEach((char) => {
              const letterSpan = document.createElement('span');
              letterSpan.textContent = char;
              letterSpan.classList.add('letter-span');
              
              // Базовая задержка 0.3s + шаг 0.02s на каждую букву в строке
              const delay = 0.3 + (globalLetterIndex * 0.02);
              letterSpan.style.animationDelay = `${delay}s`;
              
              wordSpan.appendChild(letterSpan);
              globalLetterIndex++;
          });
          
          container.appendChild(wordSpan);
          
          // Если это не последнее слово, добавляем правильный пробел между словами
          if (wordIndex < words.length - 1) {
              const space = document.createTextNode(' ');
              container.appendChild(space);
              globalLetterIndex++; // Небольшая микро-пауза на месте пробела
          }
      });
  });
// 2. ЛОГИКА ПЕРЕКЛЮЧЕНИЯ СЛАЙДОВ
const cards = document.querySelectorAll('.float-card');

cards.forEach((card) => {
    const slides = card.querySelectorAll('.card-slide');

    if (!slides.length) return;

    function applySlideStyles(slide) {
        if (slide.dataset.bg) {
            card.style.backgroundColor = slide.dataset.bg;
        }

        if (slide.dataset.color) {
            const color = slide.dataset.color;

            card.querySelectorAll(
                '.fw-semibold, .text-muted, .small, .letter-span, i'
            ).forEach(el => {
                el.style.setProperty('color', color, 'important');
            });
        }
    }

    let currentIndex = 0;

    // Первый слайд
    applySlideStyles(slides[currentIndex]);

    if (slides.length <= 1) {
        return;
    }

    setInterval(() => {
        const currentSlide = slides[currentIndex];

        currentSlide.classList.remove('active');
        currentSlide.classList.add('exit');

        setTimeout(() => {
            currentSlide.classList.remove('exit');
        }, 600);

        currentIndex = (currentIndex + 1) % slides.length;

        const nextSlide = slides[currentIndex];

        nextSlide.classList.add('active');

        applySlideStyles(nextSlide);

    }, 4000);
});
});