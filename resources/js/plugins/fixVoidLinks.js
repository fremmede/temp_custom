export default {
  install(app) {
    let observer = null; 

    const processed = new WeakSet();
    const handleClick = (e) => e.preventDefault();

    function fixVoidAndHashLinks() {
      const links = document.querySelectorAll(
        'a[href="javascript:void(0)" i], a[href="#"]'
      );

      links.forEach(link => {
        if (processed.has(link)) return;

        processed.add(link);

        link.style.cursor = "pointer";
        link.setAttribute("role", "button");
        link.removeAttribute("href");
        link.addEventListener("click", handleClick, { passive: false });
      });
    }

    const setupObserver = () => {
      if (observer) return;
      
      observer = new MutationObserver(() => {
        fixVoidAndHashLinks();
      });

      observer.observe(document.body, {
        childList: true,
        subtree: true,
      });
    };

    const initialize = () => {
      if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", () => {
          fixVoidAndHashLinks();
          setupObserver();
        }, { once: true });
      } else {
        fixVoidAndHashLinks();
        setupObserver();
      }
    };

    initialize();

    // Exponer en global
    app.config.globalProperties.$fixLinks = fixVoidAndHashLinks;
  },
};
