import Glide from "@glidejs/glide";

// Modify these according to your controls
const controlClasses = {
  container: "glide__arrows",
  prev: "glide__prev",
  next: "glide__next",
};

function ControlDisabler(Glide, Components) {
  return {
    mount() {
      // Only in effect when rewinding is disabled
      if (Glide.settings.rewind) {
        return;
      }

      Glide.on(["mount.after", "run"], () => {
        // Filter out arrows_control
        for (let controlItem of Components.Controls.items) {
          if (!controlItem.classList.contains(controlClasses.container)) {
            continue;
          }

          // Set left arrow state
          var left = controlItem.querySelector("." + controlClasses.prev);
          if (left) {
            if (Glide.index === 0) {
              left.setAttribute("disabled", ""); // Disable on first slide
            } else {
              left.removeAttribute("disabled"); // Enable on other slides
            }
          }

          // Set right arrow state
          var right = controlItem.querySelector("." + controlClasses.next);
          if (right) {
            // Glide.index is based on the active slide
            // For bound: true, there will be no empty space & the last slide will never become active
            // Hence add perView to correctly calculate the last slide
            const lastSlideIndex = Glide.settings.bound
              ? Glide.index + (Glide.settings.perView - 1)
              : Glide.index;

            if (lastSlideIndex === Components.Sizes.length - 1) {
              right.setAttribute("disabled", ""); // Disable on last slide
            } else {
              right.removeAttribute("disabled"); // Disable on other slides
            }
          }
        }
      });
    },
  };
}

document.addEventListener("DOMContentLoaded", function () {
  const containerClass = ".card-carousel";

  // Number of pixels to show from prev/next view on each side,
  // allowing a native mobile feel to the carousel
  const peek = 25;
  const options = {
    bound: true,
    perView: 3,
    rewind: false,
    breakpoints: {
      // Switch to 2 cards wide at md screen size and below.
      1023: {
        perView: 2,
      },
      // Introduce peek at the max-width of container at sm screen size,
      // ensuring container does not have additional horizontal margin.
      575: {
        perView: 2,
        peek,
      },
      // Switch to 1 card wide when there's not room for 2 cards.
      549: {
        perView: 1,
        peek,
      },
    },
  };

  const carousels = document.querySelectorAll(containerClass);

  carousels.forEach((item) => {
    // Remove mobile container so carousel can preview next/previous slide at screen edge
    item.querySelector(".glide__container").classList.remove("container");

    // Replace carousel classes in js so grid can display when js isn't loaded
    item.querySelector("[data-glide-el=track]").classList = "glide__track";
    item.querySelector("ul").classList = "glide__slides";
    item.querySelectorAll("li").forEach((slide) =>
      slide.classList = "glide__slide"
    );
    item.querySelectorAll(".glide__controls").forEach((arrows) =>
      arrows.classList.remove("hidden")
    );

    new Glide(item, options).mount({ ControlDisabler });
  });
});
