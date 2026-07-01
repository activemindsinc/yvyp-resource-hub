import "flowbite";

window.htmx = require("htmx.org");

document.addEventListener("DOMContentLoaded", function () {
  initExpandableWidgets();
});


// Cards with expandable text.
function initExpandableWidgets() {
  const expandableTextWidgets = document.querySelectorAll(
    ".expandable-text",
  );

  expandableTextWidgets.forEach((node) => {
    const button = node.querySelector(".expandable-text--button");
    const content = node.querySelector(".expandable-text--content");

    if (!button || !content) {
      return;
    }

    button.addEventListener("click", function () {
      // Use `aria-expanded` property to track state.
      const isExpanded = button.getAttribute("aria-expanded") === "true";
      const readMoreSpan = button.querySelector("span.read-more");
      const readLessSpan = button.querySelector("span.read-less");

      if (!readMoreSpan || !readLessSpan) {
        return;
      }

      if (!isExpanded) {
        content.classList.remove("line-clamp-3");
        content.classList.add("line-clamp-none");
        readMoreSpan.classList.add("hidden");
        readLessSpan.classList.remove("hidden");
        button.setAttribute("aria-expanded", "true");
      } else {
        content.classList.remove("line-clamp-none");
        content.classList.add("line-clamp-3");
        readMoreSpan.classList.remove("hidden");
        readLessSpan.classList.add("hidden");
        button.setAttribute("aria-expanded", "false");
      }
    });
  });
}
