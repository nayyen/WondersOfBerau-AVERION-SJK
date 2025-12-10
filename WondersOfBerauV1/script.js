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
        
        moveSlider(evt.currentTarget);
    }
}

function moveSlider(activeTab) {
    const tabsContainer = activeTab.parentElement;
    const slider = tabsContainer.querySelector('::after') || tabsContainer;
    
    if (slider && activeTab) {
        const tabRect = activeTab.getBoundingClientRect();
        const containerRect = tabsContainer.getBoundingClientRect();
        const left = tabRect.left - containerRect.left;
        const width = tabRect.width;
        
        tabsContainer.style.setProperty('--slider-width', width + 'px');
        tabsContainer.style.setProperty('--slider-left', left + 'px');
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const firstTab = document.querySelector(".tab-link");
    if (firstTab) {
        firstTab.click();
        setTimeout(() => moveSlider(firstTab), 100);
    }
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

    const elementsToAnimate = document.querySelectorAll('.section-title, .page-title, .section-subtitle, .card, .event-item, .timeline-item');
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

(function() {
    const modal = document.getElementById('feedbackModal');
    if (!modal) return;

    const closeBtn = document.getElementById('closeFeedback');
    const fillSurveyBtn = document.getElementById('fillSurvey');

    function closeModal() {
        modal.classList.add('closing');
        setTimeout(() => {
            modal.classList.remove('show', 'closing');
        }, 300);
    }
    
    setTimeout(() => {
        modal.classList.add('show');
    }, 2000);

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    if (fillSurveyBtn) {
        fillSurveyBtn.addEventListener('click', function() {
            closeModal();
        });
    }

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
})();

(function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;
    
    const isDarkMode = localStorage.getItem('darkMode') === 'true';
    
    if (isDarkMode) {
        body.classList.add('dark-mode');
    }
    
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            body.classList.toggle('dark-mode');
            
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', isDark);
            
            this.style.transform = 'rotate(360deg)';
            setTimeout(() => {
                this.style.transform = 'rotate(0deg)';
            }, 300);
        });
    }
})();
