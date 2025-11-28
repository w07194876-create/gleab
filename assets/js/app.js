// Mobile nav toggle and small UI helpers
document.addEventListener('DOMContentLoaded', function(){
  const btn = document.getElementById('nav-toggle');
  const mobile = document.getElementById('mobileNav');
  if(btn){
    btn.addEventListener('click', () => {
      mobile.classList.toggle('hidden');
    });
  }

  // Course filtering (if present on page)
  const searchInput = document.getElementById('course-search');
  if(searchInput){
    searchInput.addEventListener('input', (e) => {
      const q = e.target.value.toLowerCase().trim();
      document.querySelectorAll('.course-card').forEach(card => {
        const text = card.innerText.toLowerCase();
        card.style.display = text.includes(q) ? '' : 'none';
      });
    });
  }
});
