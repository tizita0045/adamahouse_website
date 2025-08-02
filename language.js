function switchLang(lang) {
  document.querySelectorAll("[data-lang-en]").forEach(el => {
    el.textContent = lang === 'en' ? el.dataset.langEn : el.dataset.langAm;
  });
}
