(() => {
  const placeholderImage = "/images/placeholder-person.png";
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";

  const parseResponse = async (response) => {
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) {
      const error = new Error(payload.message || "We couldn't complete that request. Please try again.");
      error.status = response.status;
      error.errors = payload.errors || {};
      throw error;
    }
    return payload;
  };

  const sendJson = async (url, method, values) => {
    const response = await fetch(url, {
      method,
      credentials: "same-origin",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken
      },
      body: JSON.stringify(values)
    });
    return parseResponse(response);
  };

  const setMessage = (element, text, isError = false) => {
    if (!element) return;
    element.textContent = text;
    element.classList.toggle("message-error", isError);
  };

  const wireHeader = () => {
    document.querySelectorAll(".dropdown-trigger").forEach((trigger) => {
      trigger.addEventListener("click", () => {
        const menu = trigger.parentElement.querySelector(".dropdown-menu");
        const shouldOpen = menu.hidden;
        document.querySelectorAll(".dropdown-menu").forEach((item) => {
          item.hidden = true;
        });
        document.querySelectorAll(".dropdown-trigger").forEach((item) => {
          item.setAttribute("aria-expanded", "false");
        });
        menu.hidden = !shouldOpen;
        trigger.setAttribute("aria-expanded", String(shouldOpen));
      });
    });

    document.addEventListener("click", (event) => {
      if (!event.target.closest(".dropdown")) {
        document.querySelectorAll(".dropdown-menu").forEach((menu) => {
          menu.hidden = true;
        });
        document.querySelectorAll(".dropdown-trigger").forEach((trigger) => {
          trigger.setAttribute("aria-expanded", "false");
        });
      }
    });

    const menuToggle = document.querySelector(".menu-toggle");
    const nav = document.querySelector(".app-nav");
    menuToggle?.addEventListener("click", () => {
      const isOpen = nav.classList.toggle("menu-open");
      menuToggle.setAttribute("aria-expanded", String(isOpen));
      menuToggle.setAttribute("aria-label", isOpen ? "Close navigation" : "Open navigation");
    });
  };

  const wireSiteHeader = () => {
    const header = document.querySelector(".site-header");
    if (!header) return;

    const toggle = header.querySelector(".site-menu-toggle");

    const setMenu = (open) => {
      header.classList.toggle("is-menu-open", open);
      toggle?.setAttribute("aria-expanded", String(open));
      toggle?.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
    };

    toggle?.addEventListener("click", () => {
      setMenu(!header.classList.contains("is-menu-open"));
    });

    document.addEventListener("click", (event) => {
      if (!header.classList.contains("is-menu-open")) return;
      if (event.target.closest(".site-header")) return;
      setMenu(false);
    });

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape" || !header.classList.contains("is-menu-open")) return;
      setMenu(false);
      toggle?.focus();
    });

    let compact = null;
    const applyScrollState = () => {
      const shouldCompact = window.scrollY > 40;
      if (shouldCompact === compact) return;
      compact = shouldCompact;
      header.classList.toggle("is-compact", shouldCompact);
    };

    applyScrollState();
    window.addEventListener("scroll", applyScrollState, { passive: true });
  };

  const wireTermsModal = () => {
    const modal = document.querySelector("#terms-modal");
    if (!modal) return;

    const tabs = [...modal.querySelectorAll("[data-terms-tab]")];
    const panels = [...modal.querySelectorAll("[data-terms-panel]")];
    const title = modal.querySelector("#terms-title");
    const loginTerms = document.querySelector("#terms-checkbox");
    const signupTerms = document.querySelector("#signup-terms-checkbox");
    let returnFocus = null;

    const selectTab = (name, focus = false) => {
      const selectedTab = tabs.find((tab) => tab.dataset.termsTab === name) || tabs[0];
      if (!selectedTab) return;
      tabs.forEach((tab) => {
        const active = tab === selectedTab;
        tab.setAttribute("aria-selected", String(active));
        tab.tabIndex = active ? 0 : -1;
      });
      panels.forEach((panel) => {
        panel.hidden = panel.dataset.termsPanel !== selectedTab.dataset.termsTab;
        if (!panel.hidden) panel.scrollTop = 0;
      });
      title.textContent = selectedTab.textContent.trim();
      if (focus) selectedTab.focus();
    };

    document.querySelectorAll("[data-open-terms]").forEach((link) => {
      link.addEventListener("click", (event) => {
        event.preventDefault();
        returnFocus = link;
        selectTab(link.dataset.openTerms);
        modal.hidden = false;
        document.body.classList.add("modal-open");
        modal.querySelector(".modal-close").focus();
      });
    });

    tabs.forEach((tab, index) => {
      tab.addEventListener("click", () => selectTab(tab.dataset.termsTab));
      tab.addEventListener("keydown", (event) => {
        if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
        event.preventDefault();
        const step = event.key === "ArrowRight" ? 1 : -1;
        selectTab(tabs[(index + step + tabs.length) % tabs.length].dataset.termsTab, true);
      });
    });

    const close = () => {
      modal.hidden = true;
      document.body.classList.remove("modal-open");
      returnFocus?.focus();
    };

    modal.querySelector(".modal-close")?.addEventListener("click", close);
    modal.querySelector(".modal-accept")?.addEventListener("click", () => {
      [loginTerms, signupTerms].filter(Boolean).forEach((checkbox) => {
        checkbox.checked = true;
        checkbox.dispatchEvent(new Event("change", { bubbles: true }));
      });
      close();
    });
    modal.addEventListener("click", (event) => {
      if (event.target === modal) close();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && !modal.hidden) close();
    });
  };

  const wireProfile = () => {
    const modal = document.querySelector("#profile-modal");
    const form = document.querySelector("#profile-form");
    const openLink = document.querySelector("[data-open-profile]");
    if (!modal || !form || !openLink) return;

    const nameInput = form.elements.name;
    const accountType = form.elements.account_type;
    const message = document.querySelector("#profile-message");
    const nameError = form.querySelector('[data-profile-error="name"]');
    let returnFocus = null;

    openLink.addEventListener("click", (event) => {
      event.preventDefault();
      returnFocus = openLink;
      setMessage(message, "");
      nameError.textContent = "";
      modal.hidden = false;
      document.body.classList.add("modal-open");
      nameInput.focus();
    });

    const close = () => {
      modal.hidden = true;
      document.body.classList.remove("modal-open");
      returnFocus?.focus();
    };
    modal.querySelector(".modal-close")?.addEventListener("click", close);
    modal.addEventListener("click", (event) => {
      if (event.target === modal) close();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && !modal.hidden) close();
    });

    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      setMessage(message, "");
      nameError.textContent = "";

      try {
        const result = await sendJson(form.action, "PATCH", {
          name: nameInput.value.trim(),
          account_type: accountType.value
        });
        const profileName = document.querySelector(".profile-name");
        const profileButton = document.querySelector(".profile-button");
        profileName.textContent = result.profile.name;
        profileButton.setAttribute("aria-label", `Profile menu for ${result.profile.name}`);
        setMessage(message, result.message);
      } catch (error) {
        nameError.textContent = error.errors?.name?.[0] || "";
        setMessage(message, nameError.textContent ? "" : error.message, !nameError.textContent);
      }
    });
  };

  const inputError = (input) => {
    if (input.type === "checkbox" && input.required && !input.checked) {
      return "Please accept the Terms of Service and Policies & Regulations.";
    }
    if (input.required && !input.value.trim()) return "This field is required.";
    if (input.type === "email" && input.value.trim() && !input.validity.valid) {
      return "Please enter a valid email address.";
    }
    if (input.minLength > 0 && input.value.length < input.minLength) {
      return `Password must be at least ${input.minLength} characters.`;
    }
    if (input.id === "signup-confirm-password" &&
      input.value !== document.querySelector("#signup-password")?.value) {
      return "Passwords do not match.";
    }
    if (input.id === "new-password-confirmation" &&
      input.value !== document.querySelector("#new-password")?.value) {
      return "Passwords do not match.";
    }
    return "";
  };

  const fieldMessage = (input) => document.getElementById(`${input.id}-error`) ||
    (input.id === "terms-checkbox" ? document.querySelector("#terms-error") : null) ||
    document.querySelector(`[data-reset-error="${input.name}"]`);

  const setFieldError = (input, text) => {
    const target = fieldMessage(input);
    if (target) target.textContent = text;
    input.setAttribute("aria-invalid", String(Boolean(text)));
  };

  const validateForm = (form) => {
    let firstInvalid = null;
    form.querySelectorAll("input[required]").forEach((input) => {
      const error = inputError(input);
      setFieldError(input, error);
      if (error && !firstInvalid) firstInvalid = input;
    });
    firstInvalid?.focus();
    return !firstInvalid;
  };

  const wireValidation = () => {
    document.querySelectorAll("form input[required]").forEach((input) => {
      input.addEventListener("input", () => {
        if (input.getAttribute("aria-invalid") === "true") setFieldError(input, inputError(input));
        if (input.id === "signup-password") {
          const confirmation = document.querySelector("#signup-confirm-password");
          if (confirmation?.value) setFieldError(confirmation, inputError(confirmation));
        }
        if (input.id === "new-password") {
          const confirmation = document.querySelector("#new-password-confirmation");
          if (confirmation?.value) setFieldError(confirmation, inputError(confirmation));
        }
      });
      input.addEventListener("change", () => {
        if (input.getAttribute("aria-invalid") === "true") setFieldError(input, inputError(input));
      });
    });
  };

  const readForm = (form) => {
    const data = new FormData(form);
    const values = Object.fromEntries(data.entries());
    if (form.querySelector('input[type="checkbox"][name="terms"]')) {
      values.terms = form.querySelector('input[type="checkbox"][name="terms"]').checked;
    }
    return values;
  };

  const showServerErrors = (form, error, globalMessage) => {
    let firstInvalid = null;
    Object.entries(error.errors || {}).forEach(([name, messages]) => {
      if (form.id === "login-form" && name === "email") {
        setMessage(globalMessage, messages[0], true);
        return;
      }
      const input = form.elements.namedItem(name);
      if (name === "terms") {
        setMessage(globalMessage, messages[0], true);
        return;
      }
      if (!input || !messages.length) return;
      setFieldError(input, messages[0]);
      firstInvalid ||= input;
    });
    if (firstInvalid) firstInvalid.focus();
    else setMessage(globalMessage, error.message, true);
  };

  const wireAuthViews = () => {
    const panels = [...document.querySelectorAll("[data-auth-panel]")];
    if (!panels.length) return;

    const title = document.querySelector("#auth-title");
    const subtitle = document.querySelector("#auth-subtitle");
    const headingCopy = {
      login: ["Welcome back", "Sign in to SorSU ProfRate"],
      signup: ["Create your account", "Join SorSU ProfRate"],
      reset: ["Reset password", "We'll email you a reset link"]
    };
    const showView = (name, moveFocus = true) => {
      const selected = panels.find((panel) => panel.dataset.authPanel === name);
      if (!selected) return;
      panels.forEach((panel) => { panel.hidden = panel !== selected; });
      [title.textContent, subtitle.textContent] = headingCopy[name];
      if (moveFocus) selected.querySelector("input")?.focus();
    };

    document.querySelectorAll("[data-auth-view]").forEach((link) => {
      link.addEventListener("click", (event) => {
        event.preventDefault();
        if (link.dataset.authView === "reset") {
          const resetEmail = document.querySelector("#reset-email");
          if (resetEmail && !resetEmail.value) resetEmail.value = document.querySelector("#username")?.value || "";
        }
        showView(link.dataset.authView);
      });
    });
    showView(document.body.dataset.initialView || "login", false);

    const loginForm = document.querySelector("#login-form");
    const signupForm = document.querySelector("#signup-form");
    const resetForm = document.querySelector("#reset-form");
    const termsCheckbox = document.querySelector("#terms-checkbox");
    const loginButton = document.querySelector("#login-button");
    const socialButtons = [...document.querySelectorAll(".social-button[data-provider]")];
    const loginMessage = document.querySelector("#form-message");

    const updateTermsGate = () => {
      const accepted = Boolean(termsCheckbox?.checked);
      if (loginButton) loginButton.disabled = !accepted;
      socialButtons.forEach((button) => { button.disabled = !accepted; });
      if (accepted) setMessage(loginMessage, "");
    };
    termsCheckbox?.addEventListener("change", updateTermsGate);
    updateTermsGate();

    document.querySelectorAll(".guarded-action").forEach((wrapper) => {
      wrapper.addEventListener("pointerdown", () => {
        if (termsCheckbox?.checked) return;
        setMessage(loginMessage, "Please accept the terms to continue.", true);
        const row = document.querySelector("#terms-row");
        row?.classList.remove("shake");
        void row?.offsetWidth;
        row?.classList.add("shake");
        window.setTimeout(() => row?.classList.remove("shake"), 400);
      });
    });

    const submitJsonForm = (form, messageElement, { redirect = true } = {}) => {
      form?.addEventListener("submit", async (event) => {
        event.preventDefault();
        setMessage(messageElement, "");
        form.querySelectorAll("input[required]").forEach((input) => setFieldError(input, ""));
        if (!validateForm(form)) return;

        try {
          const result = await sendJson(form.action, "POST", readForm(form));
          if (result.redirect && redirect) {
            window.location.assign(result.redirect);
          } else {
            setMessage(messageElement, result.message || "Request completed.");
          }
        } catch (error) {
          showServerErrors(form, error, messageElement);
        }
      });
    };

    submitJsonForm(loginForm, loginMessage);
    submitJsonForm(signupForm, document.querySelector("#signup-message"));
    submitJsonForm(resetForm, document.querySelector("#reset-message"), { redirect: false });

    socialButtons.forEach((button) => {
      button.addEventListener("click", () => {
        if (!termsCheckbox?.checked) {
          setMessage(loginMessage, "Please accept the terms to continue.", true);
          const row = document.querySelector("#terms-row");
          row?.classList.remove("shake");
          void row?.offsetWidth;
          row?.classList.add("shake");
          window.setTimeout(() => row?.classList.remove("shake"), 400);
          return;
        }
        const provider = button.dataset.provider;
        const url = new URL(`/auth/${encodeURIComponent(provider)}/redirect`, window.location.origin);
        url.searchParams.set("terms", "1");
        window.location.assign(url.href);
      });
    });

    document.querySelector(".password-toggle")?.addEventListener("click", (event) => {
      const button = event.currentTarget;
      const password = document.querySelector("#password");
      const reveal = password.type === "password";
      password.type = reveal ? "text" : "password";
      button.setAttribute("aria-pressed", String(reveal));
      button.setAttribute("aria-label", reveal ? "Hide password" : "Show password");
    });
  };

  const wirePasswordReset = () => {
    const form = document.querySelector("#password-reset-form");
    if (!form) return;
    const message = document.querySelector("#password-reset-message");
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      setMessage(message, "");
      form.querySelectorAll("input[required]").forEach((input) => setFieldError(input, ""));
      if (!validateForm(form)) return;
      try {
        const result = await sendJson(form.action, "POST", readForm(form));
        setMessage(message, result.message || "Your password was reset.");
        if (result.redirect) window.setTimeout(() => window.location.assign(result.redirect), 900);
      } catch (error) {
        showServerErrors(form, error, message);
      }
    });
  };

  const wireAdminLogin = () => {
    const form = document.querySelector("#admin-login-form");
    if (!form) return;

    const message = document.querySelector("#admin-login-message");
    const password = document.querySelector("#admin-password");
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      setMessage(message, "");
      if (!form.reportValidity()) return;

      try {
        const result = await sendJson(form.action, "POST", readForm(form));
        if (result.redirect) window.location.assign(result.redirect);
      } catch (error) {
        setMessage(message, error.status === 422 ? "Invalid credentials" : error.message, true);
      }
    });

    document.querySelector(".password-toggle")?.addEventListener("click", (event) => {
      const button = event.currentTarget;
      const reveal = password.type === "password";
      password.type = reveal ? "text" : "password";
      button.setAttribute("aria-pressed", String(reveal));
      button.setAttribute("aria-label", reveal ? "Hide password" : "Show password");
    });
  };

  const ratingWords = ["Poor", "Fair", "Good", "Very good", "Excellent"];

  const renderStars = (container, rating) => {
    const count = Math.max(0, Math.min(5, Math.round(Number(rating) || 0)));
    container.replaceChildren();
    for (let index = 0; index < 5; index += 1) {
      const star = document.createElement("span");
      star.className = index < count ? "star is-filled" : "star is-empty";
      star.textContent = "★";
      container.append(star);
    }
  };

  const createRatingSummary = (person) => {
    const summary = document.createElement("span");
    summary.className = "person-rating";
    const count = Number(person.reviews_count) || 0;

    if (count < 1) {
      summary.classList.add("person-rating-empty");
      summary.textContent = "No ratings yet";
      return summary;
    }

    const star = document.createElement("span");
    star.className = "rating-star";
    star.setAttribute("aria-hidden", "true");
    star.textContent = "★";
    const value = document.createElement("span");
    value.className = "rating-value";
    value.textContent = (Number(person.avg_rating) || 0).toFixed(1);
    const tally = document.createElement("span");
    tally.className = "rating-tally";
    tally.textContent = `(${count})`;

    summary.append(star, value, tally);
    return summary;
  };

  const ratingSummaryText = (person) => {
    const count = Number(person.reviews_count) || 0;
    if (count < 1) return "No ratings yet";
    const label = count === 1 ? "review" : "reviews";
    return `${(Number(person.avg_rating) || 0).toFixed(1)} out of 5 stars, ${count} ${label}`;
  };

  const groupSlug = (label) =>
    String(label || "")
      .trim()
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, "-")
      .replace(/^-|-$/g, "");

  const peopleById = new Map();
  const cardsById = new Map();
  let openDetailPanel = () => {};

  const createPersonCard = (person, compact, groupLabel = "") => {
    const card = document.createElement("button");
    card.type = "button";
    card.className = `person-card${compact ? " small-card" : " professor-card"}`;
    const role = person.department_or_role || person.department || person.role || "";
    card.dataset.group = groupSlug(groupLabel);
    card.dataset.search = `${person.name} ${role} ${groupLabel}`.toLowerCase().trim();
    card.dataset.personId = String(person.id);
    card.dataset.baseLabel = `${person.name}, ${role || "SorSU"}`;
    card.setAttribute("aria-label", `${card.dataset.baseLabel}, ${ratingSummaryText(person)}`);

    peopleById.set(Number(person.id), person);
    cardsById.set(Number(person.id), card);

    const image = document.createElement("img");
    image.className = "person-image";
    const photo = person.image_url || person.image;
    if (!photo || person.is_placeholder) image.classList.add("placeholder-image");
    image.src = photo || placeholderImage;
    image.alt = person.name;
    image.loading = "lazy";
    image.addEventListener("error", () => {
      image.src = placeholderImage;
      image.classList.add("placeholder-image");
    }, { once: true });
    card.append(image);

    const info = document.createElement("span");
    info.className = "person-info";
    const name = document.createElement("span");
    name.className = "person-name";
    name.textContent = person.name;
    const roleLabel = document.createElement("span");
    roleLabel.className = "person-role";
    roleLabel.textContent = role;
    info.append(name, roleLabel, createRatingSummary(person));

    card.addEventListener("click", () => openDetailPanel(person, card));
    card.append(info);
    return card;
  };

  let offlineDirectory = null;

  const fetchOfflineDirectory = async () => {
    if (!offlineDirectory) {
      offlineDirectory = fetch("/data/people.json", { headers: { Accept: "application/json" } })
        .then(async (response) => {
          if (!response.ok) throw new Error("The offline directory file is missing.");
          const payload = await response.json();
          if (!payload || typeof payload !== "object") throw new Error("The offline directory file is invalid.");
          return payload;
        })
        .catch((error) => {
          offlineDirectory = null;
          throw error;
        });
    }
    return offlineDirectory;
  };

  const loadPeople = async (category) => {
    try {
      const response = await fetch(`/api/people?category=${encodeURIComponent(category)}`, {
        credentials: "same-origin",
        headers: { Accept: "application/json" }
      });
      const people = await parseResponse(response);
      if (!Array.isArray(people)) throw new Error("The directory returned an invalid response.");
      return people;
    } catch (error) {
      const payload = await fetchOfflineDirectory();
      const people = payload[category];
      if (!Array.isArray(people)) throw error;
      return people;
    }
  };

  const wireDirectoryFilters = (groupLabels) => {
    const filterHost = document.querySelector("#directory-filters");
    const searchInput = document.querySelector("#directory-search");
    if (!filterHost && !searchInput) return;

    let activeGroup = "all";

    const applyFilters = () => {
      const query = (searchInput?.value || "").trim().toLowerCase();
      let visible = 0;

      document.querySelectorAll(".person-card[data-search]").forEach((card) => {
        const matchesGroup = activeGroup === "all" || card.dataset.group === activeGroup;
        const matchesQuery = !query || card.dataset.search.includes(query);
        const show = matchesGroup && matchesQuery;
        card.classList.toggle("is-hidden", !show);
        if (show) visible += 1;
      });

      document.querySelectorAll(".group-block").forEach((block) => {
        const any = block.querySelector(".person-card:not(.is-hidden)");
        block.classList.toggle("is-hidden", !any);
      });

      document.querySelectorAll(".people-row").forEach((row) => {
        const any = row.querySelector(".person-card:not(.is-hidden)");
        row.classList.toggle("is-hidden", !any);
      });

      const empty = document.querySelector("#no-results");
      if (empty) empty.hidden = visible > 0;
    };

    if (filterHost) {
      const addChip = (value, label) => {
        const chip = document.createElement("button");
        chip.type = "button";
        chip.className = "filter-chip";
        chip.dataset.group = value;
        chip.textContent = label;
        chip.setAttribute("aria-pressed", String(value === activeGroup));
        chip.addEventListener("click", () => {
          activeGroup = value;
          filterHost.querySelectorAll(".filter-chip").forEach((item) => {
            item.setAttribute("aria-pressed", String(item.dataset.group === activeGroup));
          });
          applyFilters();
        });
        filterHost.append(chip);
      };

      addChip("all", "Everyone");
      groupLabels.forEach((label) => addChip(groupSlug(label), label));
    }

    searchInput?.addEventListener("input", applyFilters);
    applyFilters();
  };

  const renderPeople = async () => {
    const professorHost = document.querySelector("#professor-list");
    if (!professorHost) return;

    const plan = [
      ["professor", professorHost, false, "Professors"],
      ["staff", document.querySelector("#staff-list"), true, "Staff"],
      ["guard", document.querySelector("#guard-list"), true, "Security Guards"]
    ];

    const results = await Promise.all(plan.map(async ([category, host, compact, fallbackLabel]) => {
      if (!host) return { category, host, compact, fallbackLabel, people: [], failed: false };
      try {
        const people = await loadPeople(category);
        return { category, host, compact, fallbackLabel, people, failed: false };
      } catch (error) {
        console.error(`Could not load ${category} directory data:`, error);
        return { category, host, compact, fallbackLabel, people: [], failed: true };
      }
    }));

    const groupLabels = [];
    let hasPeople = false;
    let failed = false;

    results.forEach(({ category, host, compact, fallbackLabel, people, failed: itemFailed }) => {
      if (itemFailed) {
        failed = true;
        return;
      }
      if (!host) return;
      hasPeople ||= people.length > 0;

      if (category === "professor") {
        const groups = new Map();
        people.forEach((person) => {
          const label = person.group_label || fallbackLabel;
          if (!groups.has(label)) {
            groups.set(label, []);
            groupLabels.push(label);
          }
          groups.get(label).push(person);
        });

        groups.forEach((groupPeople, label) => {
          const block = document.createElement("section");
          block.className = "group-block";
          block.dataset.group = groupSlug(label);
          const title = document.createElement("h3");
          title.className = "group-title";
          title.append(document.createTextNode(label));
          const count = document.createElement("span");
          count.className = "group-count";
          count.textContent = groupPeople.length;
          title.append(count);
          const grid = document.createElement("div");
          grid.className = "professor-grid";
          groupPeople.forEach((person) => grid.append(createPersonCard(person, false, label)));
          block.append(title, grid);
          professorHost.append(block);
        });

        return;
      }

      const label = people[0]?.group_label || fallbackLabel;
      if (people.length && !groupLabels.includes(label)) groupLabels.push(label);
      people.forEach((person) => host.append(createPersonCard(person, compact, person.group_label || label)));
    });

    wireDirectoryFilters(groupLabels);

    const notice = document.querySelector("#data-notice");
    if (notice && failed) notice.textContent = "Campus directory data could not be loaded. Please try again later.";
    else if (notice && !hasPeople) notice.textContent = "There are no campus directory records yet.";
  };

  const wireDetailPanel = () => {
    const panel = document.querySelector("#detail-panel");
    const backdrop = document.querySelector("#detail-backdrop");
    if (!panel || !backdrop) return;

    const closeButton = panel.querySelector(".detail-close");
    const photo = document.querySelector("#detail-photo");
    const nameField = document.querySelector("#detail-name");
    const roleField = document.querySelector("#detail-role");
    const groupField = document.querySelector("#detail-group");
    const score = document.querySelector("#detail-score");
    const scoreStar = document.querySelector("#detail-score-star");
    const scoreValue = document.querySelector("#detail-score-value");
    const scoreCount = document.querySelector("#detail-score-count");
    const form = document.querySelector("#review-form");
    const starsHost = document.querySelector("#rating-stars");
    const caption = document.querySelector("#rating-caption");
    const ratingError = document.querySelector("#rating-error");
    const comment = document.querySelector("#review-comment");
    const counter = document.querySelector("#comment-counter");
    const message = document.querySelector("#review-message");
    const submitButton = document.querySelector("#review-submit");
    const deleteButton = document.querySelector("#review-delete");
    const reviewList = document.querySelector("#review-list");
    const reviewEmpty = document.querySelector("#review-empty");

    if (!starsHost || !form) return;

    const radios = [...starsHost.querySelectorAll('input[name="rating"]')];
    const starLabels = [...starsHost.querySelectorAll("label")];

    let activePerson = null;
    let returnFocus = null;
    let hasMyReview = false;

    const selectedRating = () => {
      const checked = radios.find((radio) => radio.checked);
      return checked ? Number(checked.value) : 0;
    };

    const paintStars = (count) => {
      starLabels.forEach((label, index) => {
        label.classList.toggle("is-filled", index < count);
      });
    };

    const paintCaption = (count) => {
      caption.textContent = count > 0 ? ratingWords[count - 1] : "Select a rating";
    };

    const applyRating = (value) => {
      const count = Number(value) || 0;
      radios.forEach((radio) => {
        radio.checked = Number(radio.value) === count;
      });
      paintStars(count);
      paintCaption(count);
    };

    const updateCounter = () => {
      counter.textContent = `${comment.value.length}/500`;
    };

    const setScore = (avg, count) => {
      const total = Number(count) || 0;
      if (total < 1) {
        score.classList.add("is-empty");
        scoreStar.hidden = true;
        scoreValue.textContent = "No ratings yet";
        scoreCount.textContent = "";
        return;
      }
      score.classList.remove("is-empty");
      scoreStar.hidden = false;
      scoreValue.textContent = (Number(avg) || 0).toFixed(1);
      scoreCount.textContent = `(${total})`;
    };

    const renderReviews = (reviews) => {
      reviewList.replaceChildren();
      if (!reviews.length) {
        reviewEmpty.hidden = false;
        return;
      }
      reviewEmpty.hidden = true;
      reviews.forEach((review) => {
        const item = document.createElement("li");
        item.className = "review-item";

        const stars = document.createElement("span");
        stars.className = "review-stars";
        stars.setAttribute("aria-label", `${review.rating} out of 5 stars`);
        renderStars(stars, review.rating);

        const meta = document.createElement("div");
        meta.className = "review-meta";
        const author = document.createElement("span");
        author.className = "review-author";
        author.textContent = review.author_label;
        const date = document.createElement("span");
        date.className = "review-date";
        date.textContent = review.created_at;
        meta.append(author, date);

        item.append(stars, meta);

        if (review.comment) {
          const text = document.createElement("p");
          text.className = "review-comment";
          text.textContent = review.comment;
          item.append(text);
        }

        reviewList.append(item);
      });
    };

    const applyMyReview = (myReview) => {
      hasMyReview = Boolean(myReview);
      if (myReview) {
        applyRating(myReview.rating);
        comment.value = myReview.comment || "";
        submitButton.textContent = "Update review";
        deleteButton.hidden = false;
      } else {
        applyRating(0);
        comment.value = "";
        submitButton.textContent = "Submit review";
        deleteButton.hidden = true;
      }
      updateCounter();
    };

    const updateCard = (personId, avg, count) => {
      const id = Number(personId);
      const person = peopleById.get(id);
      if (person) {
        person.avg_rating = avg;
        person.reviews_count = count;
      }
      const card = cardsById.get(id);
      if (!card) return;
      const holder = card.querySelector(".person-rating");
      if (holder) {
        holder.replaceWith(createRatingSummary({ avg_rating: avg, reviews_count: count }));
      }
      const base = card.dataset.baseLabel || "";
      card.setAttribute("aria-label", base
        ? `${base}, ${ratingSummaryText({ avg_rating: avg, reviews_count: count })}`
        : ratingSummaryText({ avg_rating: avg, reviews_count: count }));
    };

    const loadReviews = async (person) => {
      try {
        const response = await fetch(`/api/people/${person.id}/reviews`, {
          credentials: "same-origin",
          headers: { Accept: "application/json" }
        });
        const payload = await parseResponse(response);
        renderReviews(payload.reviews || []);
        applyMyReview(payload.my_review);
        setScore(payload.avg_rating, payload.reviews_count);
        updateCard(person.id, payload.avg_rating, payload.reviews_count);
      } catch (error) {
        setMessage(message, "The reviews could not be loaded. Please try again.", true);
      }
    };

    const setOpen = (open) => {
      panel.classList.toggle("is-open", open);
      backdrop.classList.toggle("is-open", open);
      panel.setAttribute("aria-hidden", String(!open));
      document.body.classList.toggle("detail-open", open);
    };

    const close = () => {
      setOpen(false);
      activePerson = null;
      const target = returnFocus;
      returnFocus = null;
      target?.focus();
    };

    openDetailPanel = async (person, card) => {
      activePerson = person;
      returnFocus = card;
      nameField.textContent = person.name;
      roleField.textContent = person.department_or_role || "";
      const group = person.group_label || "";
      groupField.textContent = group;
      groupField.hidden = !group;
      photo.src = person.image_url || placeholderImage;
      photo.alt = person.name;
      photo.classList.toggle("placeholder-image", !person.image_url || Boolean(person.is_placeholder));
      setScore(person.avg_rating, person.reviews_count);
      setMessage(message, "");
      ratingError.textContent = "";
      applyMyReview(null);
      setOpen(true);
      closeButton.focus();
      await loadReviews(person);
    };

    closeButton.addEventListener("click", close);
    backdrop.addEventListener("click", close);
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && panel.classList.contains("is-open")) close();
    });

    radios.forEach((radio) => {
      radio.addEventListener("change", () => {
        ratingError.textContent = "";
        applyRating(radio.value);
      });
    });

    starLabels.forEach((label, index) => {
      label.addEventListener("mouseenter", () => {
        paintStars(index + 1);
        paintCaption(index + 1);
      });
    });

    starsHost.addEventListener("mouseleave", () => {
      const current = selectedRating();
      paintStars(current);
      paintCaption(current);
    });

    comment.addEventListener("input", updateCounter);

    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      setMessage(message, "");
      ratingError.textContent = "";

      const rating = selectedRating();
      if (!rating) {
        ratingError.textContent = "Please choose a rating before submitting.";
        radios[0]?.focus();
        return;
      }

      if (!activePerson) return;

      submitButton.disabled = true;
      submitButton.textContent = "Saving…";

      try {
        const result = await sendJson(`/api/people/${activePerson.id}/reviews`, "POST", {
          rating,
          comment: comment.value.trim()
        });
        setMessage(message, result.message || "Your review has been saved.");
        await loadReviews(activePerson);
      } catch (error) {
        const ratingMessage = error.errors?.rating?.[0];
        if (ratingMessage) ratingError.textContent = ratingMessage;
        setMessage(message, ratingMessage ? "Your review could not be saved." : error.message, true);
      } finally {
        submitButton.disabled = false;
        submitButton.textContent = hasMyReview ? "Update review" : "Submit review";
      }
    });

    deleteButton.addEventListener("click", async () => {
      if (!activePerson) return;
      deleteButton.disabled = true;
      setMessage(message, "");
      try {
        const result = await sendJson(`/api/people/${activePerson.id}/reviews`, "DELETE", {});
        setMessage(message, result.message || "Your review has been deleted.");
        await loadReviews(activePerson);
      } catch (error) {
        setMessage(message, error.message, true);
      } finally {
        deleteButton.disabled = false;
      }
    });
  };

  wireHeader();
  wireSiteHeader();
  wireTermsModal();
  wireProfile();
  wireValidation();
  wireAuthViews();
  wireAdminLogin();
  wirePasswordReset();
  wireDetailPanel();
  document.querySelectorAll("[data-confirm-delete]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!window.confirm("Delete this person from the directory?")) event.preventDefault();
    });
  });
  void renderPeople();
})();
