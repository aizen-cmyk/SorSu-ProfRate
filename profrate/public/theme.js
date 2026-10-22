(() => {
  const storageKey = "sorsu-theme";
  const root = document.documentElement;

  let savedTheme = "day";
  try {
    savedTheme = localStorage.getItem(storageKey) === "night" ? "night" : "day";
  } catch (error) {
    console.warn("Theme preference could not be read from local storage.", error);
  }

  root.dataset.theme = savedTheme;

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".theme-toggle").forEach((button) => {
      const updateLabel = () => {
        const isNight = root.dataset.theme === "night";
        button.setAttribute("aria-label", `Switch to ${isNight ? "day" : "night"} mode`);
        button.title = `Switch to ${isNight ? "day" : "night"} mode`;
      };

      updateLabel();
      button.addEventListener("click", () => {
        const nextTheme = root.dataset.theme === "night" ? "day" : "night";
        root.dataset.theme = nextTheme;
        updateLabel();
        try {
          localStorage.setItem(storageKey, nextTheme);
        } catch (error) {
          console.warn("Theme preference could not be saved to local storage.", error);
        }
      });
    });
  });
})();
