function switchLang(lang) {
    document.querySelectorAll("[data-lang-en]").forEach(el => {
      el.textContent = lang === 'am' ? el.dataset.langAm : el.dataset.langEn;
    });
  }
  