// sticky hedderstickyHeader();

// search controller
search();

// mobile menu
drawer();

// accordion
accordions();

// slider js
silder();

// counter up
const counters = document.querySelectorAll(".counter");
counters.forEach((counter) => {
    new countUp(counter);
});

// service cards
service();

// nice select
const selects = document.querySelectorAll(".selectize");
if (selects?.length) {
    selects.forEach((select) => NiceSelect.bind(select));
}

// quick view modal
modal();

// tab
tabsController();

//glightbox
GLightbox({
    touchNavigation: true,
    loop: true,
    autoplayVideos: false,
    selector: ".glightbox",
    slideEffect: "fade",
    videosWidth: "800px",
});
GLightbox({
    touchNavigation: true,
    loop: true,
    autoplayVideos: false,
    selector: ".glightbox2",
    slideEffect: "fade",
    videosWidth: "800px",
});
GLightbox({
    touchNavigation: true,
    loop: true,
    autoplayVideos: false,
    selector: ".glightbox3",
    slideEffect: "fade",
    videosWidth: "800px",
});

// scrollUp
scrollUp();

// smooth scroll
smoothScroll();

// appart card hover action

const apartCards = document.querySelectorAll(".apart-card");

if (apartCards?.length) {
    apartCards.forEach((apartCard, idx) => {
        apartCard.addEventListener("mouseenter", () => {
            apartCard.querySelector(".card-quick-area").classList.add("active");
        });
    });
}

// isotop filters
filter();

// nice checkbox
nice_checkbox();

// count input
count();

// countdown
const countContainers = document.querySelectorAll(".countdown");
if (countContainers?.length) {
    countDown();
}

// jQuery UI Touch Punch - Enable touch support for jQuery UI
(function ($) {
    if (!$.support.touch) {
        $.support.touch =
            "ontouchend" in document ||
            "ontouchstart" in document ||
            "ontouchmove" in document;
    }

    if ($.support.touch) {
        var mouseProto = $.ui.mouse.prototype,
            _mouseInit = mouseProto._mouseInit,
            _mouseDestroy = mouseProto._mouseDestroy,
            touchHandled;

        function simulateMouseEvent(event, simulatedType) {
            if (event.originalEvent.touches.length > 1) {
                return;
            }
            event.preventDefault();
            var touch = event.originalEvent.changedTouches[0],
                simulatedEvent = document.createEvent("MouseEvents");
            simulatedEvent.initMouseEvent(
                simulatedType,
                true,
                true,
                window,
                1,
                touch.screenX,
                touch.screenY,
                touch.clientX,
                touch.clientY,
                false,
                false,
                false,
                false,
                0,
                null
            );
            event.target.dispatchEvent(simulatedEvent);
        }

        mouseProto._touchStart = function (event) {
            var self = this;
            if (
                touchHandled ||
                !self._mouseCapture(event.originalEvent.changedTouches[0])
            ) {
                return;
            }
            touchHandled = true;
            self._touchMoved = false;
            simulateMouseEvent(event, "mouseover");
            simulateMouseEvent(event, "mousemove");
            simulateMouseEvent(event, "mousedown");
        };

        mouseProto._touchMove = function (event) {
            if (!touchHandled) {
                return;
            }
            this._touchMoved = true;
            simulateMouseEvent(event, "mousemove");
        };

        mouseProto._touchEnd = function (event) {
            if (!touchHandled) {
                return;
            }
            simulateMouseEvent(event, "mouseup");
            simulateMouseEvent(event, "mouseout");
            if (!this._touchMoved) {
                simulateMouseEvent(event, "click");
            }
            touchHandled = false;
        };

        mouseProto._mouseInit = function () {
            var self = this;
            self.element.bind({
                touchstart: $.proxy(self, "_touchStart"),
                touchmove: $.proxy(self, "_touchMove"),
                touchend: $.proxy(self, "_touchEnd"),
            });
            _mouseInit.call(self);
        };

        mouseProto._mouseDestroy = function () {
            var self = this;
            self.element.unbind({
                touchstart: $.proxy(self, "_touchStart"),
                touchmove: $.proxy(self, "_touchMove"),
                touchend: $.proxy(self, "_touchEnd"),
            });
            _mouseDestroy.call(self);
        };
    }
})(jQuery);

// price slider
const range_sliders = document.querySelectorAll(".slider-range");

if (range_sliders?.length) {
    // Get dynamic price range from the page data
    const priceData = window.priceRange || {
        min: 10000,
        max: 500000,
        defaultMin: 25000,
        defaultMax: 150000,
    };

    // Mobile detection
    const isMobile =
        /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
            navigator.userAgent
        ) || window.innerWidth <= 768;

    $(".slider-range").slider({
        range: true,
        min: priceData.min,
        max: priceData.max,
        values: [priceData.defaultMin, priceData.defaultMax],
        slide: function (event, ui) {
            $(".amount").val(
                "KSh " +
                    ui.values[0].toLocaleString() +
                    " - KSh " +
                    ui.values[1].toLocaleString()
            );
            // Update hidden fields for AJAX submission
            $(".min-price").val(ui.values[0]);
            $(".max-price").val(ui.values[1]);
        },
        create: function () {
            // Mobile-specific enhancements
            if (isMobile) {
                // Make handles larger for better touch interaction
                $(this).find(".ui-slider-handle").css({
                    width: "20px",
                    height: "20px",
                    "margin-left": "-10px",
                    "margin-top": "-8px",
                    "border-radius": "50%",
                    border: "2px solid var(--secondary-color)",
                    background: "var(--white)",
                    "box-shadow": "0 2px 6px rgba(0,0,0,0.2)",
                    cursor: "pointer",
                    "touch-action": "manipulation",
                });

                // Make the slider track taller for easier interaction
                $(this).css({
                    height: "6px",
                    margin: "15px 0",
                    "touch-action": "manipulation",
                });

                // Enhance the range bar
                $(this).find(".ui-slider-range").css({
                    height: "6px",
                    "border-radius": "3px",
                });

                // Add mobile-specific class to body for additional styling
                $("body").addClass("mobile-device");
            }
        },
    });

    const initialMin = $(".slider-range").slider("values", 0);
    const initialMax = $(".slider-range").slider("values", 1);

    $(".amount").val(
        "KSh " +
            initialMin.toLocaleString() +
            " - KSh " +
            initialMax.toLocaleString()
    );

    // Set initial values for hidden fields
    $(".min-price").val(initialMin);
    $(".max-price").val(initialMax);

    // Additional mobile optimizations
    if (isMobile) {
        $(document).ready(function () {
            // Ensure proper viewport handling
            if (!$('meta[name="viewport"]').length) {
                $("head").append(
                    '<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">'
                );
            }

            // Improve touch responsiveness
            $(".slider-range")
                .on("touchstart", function () {
                    $(this).addClass("touching");
                })
                .on("touchend touchcancel", function () {
                    $(this).removeClass("touching");
                });

            // Handle orientation change
            $(window).on("orientationchange", function () {
                setTimeout(function () {
                    $(".slider-range").slider("refresh");
                }, 100);
            });
        });
    }
}

// AJAX search functionality
document.addEventListener("DOMContentLoaded", function () {
    const heroForm = document.querySelector(".hero-form");

    if (heroForm) {
        heroForm.addEventListener("submit", function (e) {
            // Check if CSRF token exists (required for AJAX)
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                // If no CSRF token, set form to submit normally to search route
                heroForm.action = "/search";
                heroForm.method = "GET";
                return true;
            }

            e.preventDefault(); // Prevent default form submission

            // Show loading state
            const submitButton = heroForm.querySelector(
                'button[type="submit"]'
            );
            const originalText = submitButton.textContent;
            submitButton.textContent = "Searching...";
            submitButton.disabled = true;

            // Collect form data
            const formData = new FormData(heroForm);

            // Convert FormData to URLSearchParams for fetch
            const searchParams = new URLSearchParams();
            for (let [key, value] of formData.entries()) {
                if (
                    value &&
                    value !== "Select" &&
                    value !== "Location" &&
                    value !== "Bedrooms" &&
                    value !== "Property Type"
                ) {
                    searchParams.append(key, value);
                }
            }

            // Make AJAX request
            fetch("/search-ajax", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "X-CSRF-TOKEN": csrfToken.getAttribute("content"),
                },
                body: searchParams,
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then((data) => {
                    if (data.success) {
                        displaySearchResults(data.properties, data.message);
                    } else {
                        showErrorMessage("Search failed. Please try again.");
                    }
                })
                .catch((error) => {
                    console.error("Search error:", error);
                    // Fallback to normal form submission
                    submitButton.textContent = originalText;
                    submitButton.disabled = false;

                    // Set form attributes for normal submission
                    heroForm.action = "/search";
                    heroForm.method = "GET";
                    heroForm.submit();
                })
                .finally(() => {
                    // Reset button state
                    submitButton.textContent = originalText;
                    submitButton.disabled = false;
                });
        });
    }
});

// Function to display search results
function displaySearchResults(properties, message) {
    // Create or get results container
    let resultsContainer = document.getElementById("search-results");
    if (!resultsContainer) {
        resultsContainer = document.createElement("div");
        resultsContainer.id = "search-results";
        resultsContainer.className = "search-results-container mt-50px";

        // Insert after the hero form section
        const heroSection = document
            .querySelector(".hero-form")
            .closest("section");
        heroSection.insertAdjacentElement("afterend", resultsContainer);
    }

    // Generate HTML for properties
    let propertiesHTML = "";
    if (properties.length > 0) {
        propertiesHTML = `
            <div class="container">
                <div class="text-center mb-30px">
                    <h3 class="text-heading-color font-bold">${message}</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-30px">
                    ${properties
                        .map(
                            (property) => `
                        <div class="apart-card">
                            <div class="group border border-border-color-13 shadow-box-shadow-4">
                                <div class="relative leading-1">
                                    <a href="${
                                        property.url
                                    }" class="overflow-hidden">
                                        <img src="${property.image_url}" 
                                             class="w-full h-200px object-cover group-hover:scale-110 transition-all duration-700" 
                                             alt="${property.title}">
                                    </a>
                                    ${
                                        property.is_featured
                                            ? `
                                        <div class="text-xs text-white px-10px py-1 bg-green uppercase font-semibold absolute top-[15px] left-[18px]">
                                            <span class="leading-5 block">featured</span>
                                        </div>
                                    `
                                            : ""
                                    }
                                </div>
                                <div class="px-5 pt-30px pb-20px">
                                    <p class="text-secondary-color font-semibold mb-15px uppercase">
                                        <span class="leading-25px">For Rent</span>
                                    </p>
                                    <h4 class="text-lg font-semibold text-heading-color mb-15px">
                                        <a href="${
                                            property.url
                                        }" class="hover:text-secondary-color leading-1.3">
                                            ${property.title}
                                        </a>
                                    </h4>
                                    <div class="text-sm mb-15px">
                                        <i class="flaticon-pin text-secondary-color mr-0.5"></i>
                                        ${property.location}
                                    </div>
                                    <ul class="flex flex-wrap gap-15px mb-20px">
                                        <li>
                                            <p class="leading-1.8 font-bold text-sm">
                                                ${
                                                    property.bedrooms
                                                } <span class="font-normal">${
                                property.bedrooms == 1 ? "Bed" : "Beds"
                            }</span>
                                            </p>
                                        </li>
                                        <li>
                                            <p class="leading-1.8 font-bold text-sm">
                                                ${
                                                    property.bathrooms
                                                } <span class="font-normal">${
                                property.bathrooms == 1 ? "Bath" : "Baths"
                            }</span>
                                            </p>
                                        </li>
                                        ${
                                            property.area_sqft
                                                ? `
                                            <li>
                                                <p class="leading-1.8 font-bold text-sm">
                                                    ${property.area_sqft} <span class="font-normal">Sq Ft</span>
                                                </p>
                                            </li>
                                        `
                                                : ""
                                        }
                                    </ul>
                                    <div class="flex justify-between items-center">
                                        <div class="text-lg font-bold text-secondary-color">
                                            ${property.currency} ${
                                property.monthly_rent
                            }/month
                                        </div>
                                        <a href="${
                                            property.url
                                        }" class="text-sm bg-secondary-color text-white px-4 py-2 hover:bg-primary-color transition-colors">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                        )
                        .join("")}
                </div>
                <div class="text-center mt-30px">
                    <a href="/search?${new URLSearchParams(
                        getCurrentSearchParams()
                    ).toString()}" 
                       class="bg-secondary-color text-white px-6 py-3 hover:bg-primary-color transition-colors">
                        View All Results
                    </a>
                </div>
            </div>
        `;
    } else {
        propertiesHTML = `
            <div class="container text-center py-50px">
                <h3 class="text-heading-color font-bold mb-4">${message}</h3>
                <p class="text-paragraph-color">Try adjusting your search criteria or browse all properties.</p>
            </div>
        `;
    }

    resultsContainer.innerHTML = propertiesHTML;

    // Smooth scroll to results
    resultsContainer.scrollIntoView({ behavior: "smooth" });
}

// Function to show error messages
function showErrorMessage(message) {
    let resultsContainer = document.getElementById("search-results");
    if (!resultsContainer) {
        resultsContainer = document.createElement("div");
        resultsContainer.id = "search-results";
        resultsContainer.className = "search-results-container mt-50px";

        const heroSection = document
            .querySelector(".hero-form")
            .closest("section");
        heroSection.insertAdjacentElement("afterend", resultsContainer);
    }

    resultsContainer.innerHTML = `
        <div class="container text-center py-50px">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                ${message}
            </div>
        </div>
    `;
}

// Function to get current search parameters
function getCurrentSearchParams() {
    const form = document.querySelector(".hero-form");
    const formData = new FormData(form);
    const params = {};

    for (let [key, value] of formData.entries()) {
        if (value) {
            params[key] = value;
        }
    }

    return params;
}

// price
