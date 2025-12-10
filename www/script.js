const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu");
const navbar = document.querySelector(".navbar");

if (hamburger) {
    hamburger.addEventListener("click", () => {
        hamburger.classList.toggle("active");
        navMenu.classList.toggle("active");
    });
}

document.querySelectorAll(".nav-link").forEach(n => n.addEventListener("click", () => {
    if (hamburger) {
        hamburger.classList.remove("active");
        navMenu.classList.remove("active");
    }
}));

if (navbar) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

function openTab(evt, tabName) {
    let tabcontent = document.getElementsByClassName("tab-content");
    for (let i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
        tabcontent[i].classList.remove("active");
    }

    let tablinks = document.getElementsByClassName("tab-link");
    for (let i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }

    const currentTab = document.getElementById(tabName);
    if (currentTab) {
        currentTab.style.display = "block";
        currentTab.classList.add("active");
        evt.currentTarget.className += " active";
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const firstTab = document.querySelector(".tab-link");
    if (firstTab) {
        firstTab.click();
    }

    const pageLinks = document.querySelectorAll('a:not([href^="#"]):not([target="_blank"])');
    pageLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href !== '#' && !href.startsWith('javascript:')) {
                e.preventDefault();
                document.body.classList.add('fade-out');
                setTimeout(() => {
                    window.location.href = href;
                }, 400);
            }
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1
    });

    const elementsToAnimate = document.querySelectorAll('.section-title, .page-title, .section-subtitle, .card, .event-item');
    elementsToAnimate.forEach(el => {
        observer.observe(el);
    });
});

(function(){
  const $ = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));

  function absURL(relativeOrAbs){
    try {
      return new URL(relativeOrAbs, location.origin).toString();
    } catch { return location.href; }
  }

  function showToast(msg='Link disalin!'){
    const t = $('#toast'); if(!t) return;
    t.textContent = msg;
    t.hidden = false;
    t.classList.remove('show');
    void t.offsetWidth;
    t.classList.add('show');
    setTimeout(()=>{ t.hidden = true; }, 2500);
  }

  async function handleShare(btn){
    const title = btn.dataset.title || document.title;
    const text  = btn.dataset.text  || '';
    const url   = absURL(btn.dataset.url || location.href);

    if (navigator.share) {
      try { await navigator.share({ title, text, url }); return; }
      catch (e) {}
    }
    try {
      await navigator.clipboard.writeText(url);
      showToast('Link disalin!');
    } catch {
      window.prompt('Salin tautan ini:', url);
    }
  }

  document.addEventListener('DOMContentLoaded', ()=>{
    $$('.share-btn').forEach(b=>{
      b.addEventListener('click', ()=>handleShare(b));
    });
  });
})();

(function(){
  const $$ = (s, r=document)=>Array.from(r.querySelectorAll(s));
  const $  = (s, r=document)=>r.querySelector(s);
  const LS_KEY = 'wob_reviews'; // { [itemKey]: Review[] }
  const read = () => { try { return JSON.parse(localStorage.getItem(LS_KEY)||'{}'); } catch { return {}; } };
  const write = (obj) => localStorage.setItem(LS_KEY, JSON.stringify(obj));
  const keyOf = (id, type) => `${type}:${id}`;

  function getList(itemKey){ const all=read(); return Array.isArray(all[itemKey]) ? all[itemKey] : []; }
  function setList(itemKey, list){ const all=read(); all[itemKey]=list; write(all); }

  function fmtDate(ts){
    const d = new Date(ts);
    return d.toLocaleDateString(undefined, { year:'numeric', month:'short', day:'numeric' });
  }
  function stars(n){ return '★'.repeat(n) + '☆'.repeat(5-n); }

  document.addEventListener('DOMContentLoaded', ()=>{
    const box = $('.reviews'); if(!box) return;
    const id   = box.dataset.id;
    const type = box.dataset.type || 'item';
    const itemKey = keyOf(id, type);

    const elAvg   = $('#revAvg', box);
    const elCount = $('#revCount', box);
    const elSort  = $('#revSort', box);
    const elList  = $('#revList', box);
    const form    = $('#revForm', box);
    const nameI   = $('#revName', box);
    const textI   = $('#revText', box);
    const ratingI = $('#revRating', box);
    const starsBox= $('#revStars', box);
    const btnClear= $('#revClearMine', box);

    function paintPicker(val){
      $$('.rev-stars button', box).forEach(b=>{
        b.classList.toggle('active', Number(b.dataset.val) <= val);
      });
    }
    $$('.rev-stars button', box).forEach(b=>{
      b.addEventListener('click', ()=>{
        const v = Number(b.dataset.val);
        ratingI.value = v;
        paintPicker(v);
      });
    });

    function render(){
      let data = getList(itemKey);
      const mode = elSort.value || 'newest';
      data = data.slice().sort((a,b)=>{
        if(mode==='newest') return b.ts - a.ts;
        if(mode==='highest') return b.rating - a.rating || b.ts - a.ts;
        if(mode==='lowest') return a.rating - b.rating || b.ts - a.ts;
        return 0;
      });

      const n = data.length;
      const avg = n ? data.reduce((s,x)=>s+x.rating,0)/n : 0;
      elAvg.textContent = avg.toFixed(1);
      elCount.textContent = n;

      elList.innerHTML = n ? data.map(x=>`
        <li class="rev-item ${x.mine?'rev-mine':''}">
          <div class="rev-head">
            <span class="rev-name">${x.name || 'Anonim'}</span>
            <span class="rev-stars--small" aria-hidden="true">${stars(x.rating)}</span>
            <span class="rev-date">${fmtDate(x.ts)}</span>
          </div>
          <div class="rev-text">${x.text.replace(/[<>&]/g, c=>({ '<':'&lt;','>':'&gt;','&':'&amp;' }[c]))}</div>
        </li>`).join('') : `<li class="rev-item"><div class="rev-text">Belum ada ulasan. Jadilah yang pertama!</div></li>`;

      btnClear.hidden = !data.some(x=>x.mine);
    }

    function upsertMine(name, rating, text){
      const list = getList(itemKey);
      const ts = Date.now();
      const idx = list.findIndex(x=>x.mine===true);
      const item = { name, rating, text, ts, mine:true };
      if(idx>=0) list[idx] = item; else list.push(item);
      setList(itemKey, list);
      render();
    }

    elSort.addEventListener('change', render);

    form.addEventListener('submit', (e)=>{
      e.preventDefault();
      const name = (nameI.value || '').trim();
      const text = (textI.value || '').trim();
      const rating = Number(ratingI.value || 0);
      if(rating<1 || rating>5){ alert('Pilih rating 1-5.'); return; }
      if(text.length < 3){ alert('Tulis komentar minimal 3 karakter.'); return; }
      upsertMine(name, rating, text);
      form.reset();
      ratingI.value = 0; paintPicker(0);
    });

    btnClear.addEventListener('click', ()=>{
      const list = getList(itemKey).filter(x=>!x.mine);
      setList(itemKey, list);
      render();
    });

    const seed = getList(itemKey);
    if(seed.length===0){
      setList(itemKey, [
        { name:'Rina', rating:5, text:'Airnya bening banget! Anak-anak suka banget snorkel.', ts: Date.now()-86400000*3 },
        { name:'Budi', rating:4, text:'Akses jalannya lumayan, tapi view terbayar.', ts: Date.now()-86400000*6 }
      ]);
    }

    render();
  });
})();
