// KolkataBricks Mock Property Database
// All properties are strictly located in Kolkata
const getBackendUrl = () => {
  if (window.location.protocol === 'file:') {
    return 'http://localhost/real_estate-main/backend/api';
  }
  const path = window.location.pathname;
  const dir = path.substring(0, path.lastIndexOf('/'));
  return `${window.location.origin}${dir}/backend/api`;
};
const BACKEND_URL = getBackendUrl();

let properties = [
  {
    id: 23,
    title: "Premium 7,000 Sq.Ft. Commercial Space / Warehouse in Rubi Anandopur",
    locality: "Rubi Anandopur",
    price: 180000, // Monthly Rent in Rs
    bhk: "Industrial",
    type: "Warehouse",
    mode: "rent",
    area: 7000,
    image: "rubi-anandopur_images/RubiAnandopur1.jpeg",
    images: [
      "rubi-anandopur_images/RubiAnandopur1.jpeg",
      "rubi-anandopur_images/RubiAnandopur2.jpeg",
      "rubi-anandopur_images/RubiAnandopur3.jpeg",
      "rubi-anandopur_images/RubiAnandopur4.jpeg",
      "rubi-anandopur_images/RubiAnandopur5.jpeg",
      "rubi-anandopur_images/RubiAnandopur6.jpeg",
      "rubi-anandopur_images/RubiAnandopur7.jpeg",
      "rubi-anandopur_images/RubiAnandopur8.jpeg",
      "rubi-anandopur_images/RubiAnandopur9.jpeg"
    ],
    owner: "Anandopur Commercial Developments",
    description: "Highly functional 7,000 sq.ft. commercial space/industrial shed available for rent in Rubi Anandopur, South Kolkata. The facility features standard industrial ceiling height, robust reinforced concrete flooring, wide rolling shutters, 3-phase electricity connection, good ventilation, and a dedicated loading area. Excellent connectivity to EM Bypass and nearby commercial zones.",
    badge: "verified"
  },
  {
    id: 22,
    title: "Mega 18,000 Sq.Ft. Commercial Warehouse / Shed on Boral Main Road",
    locality: "Boral Main Road",
    price: 270000, // Monthly Rent in Rs (18000 sqft @ Rs 15/sqft)
    bhk: "Industrial",
    type: "Warehouse",
    mode: "rent",
    area: 18000,
    image: "boral-mainroad_images/BoralMainroad1.jpeg",
    images: [
      "boral-mainroad_images/BoralMainroad1.jpeg",
      "boral-mainroad_images/BoralMainroad2.jpeg",
      "boral-mainroad_images/BoralMainroad3.jpeg",
      "boral-mainroad_images/BoralMainroad4.jpeg",
      "boral-mainroad_images/BoralMainroad5.jpeg",
      "boral-mainroad_images/BoralMainroad6.jpeg",
      "boral-mainroad_images/BoralMainroad7.jpeg",
      "boral-mainroad_images/BoralMainroad8.jpeg",
      "boral-mainroad_images/BoralMainroad9.jpeg",
      "boral-mainroad_images/BoralMainroad10.jpeg"
    ],
    owner: "Boral Logistics & Warehousing Hub",
    description: "Spacious and heavy-duty 18,000 sq.ft. commercial warehouse/industrial shed located on Boral Main Road, South Kolkata. Features 26 ft high ceilings, durable concrete flooring, wide rolling shutters, 3-phase heavy industrial power connection, standard fire hydrants, and excellent accessibility for heavy vehicles and multi-axle trucks. Perfect for distribution hubs, manufacturing units, or logistics warehousing.",
    badge: "verified"
  },
  {
    id: 21,
    title: "Mega 11,000 Sq.Ft. Industrial Shed / Warehouse in Rubi Najirabad",
    locality: "Rubi Najirabad",
    price: 330000, // Monthly Rent in Rs
    bhk: "Industrial",
    type: "Warehouse",
    mode: "rent",
    area: 11000,
    image: "rubi-najirabad_images/RubiNajirabad1.jpeg",
    images: [
      "rubi-najirabad_images/RubiNajirabad1.jpeg",
      "rubi-najirabad_images/RubiNajirabad2.jpeg",
      "rubi-najirabad_images/RubiNajirabad3.jpeg",
      "rubi-najirabad_images/RubiNajirabad4.jpeg"
    ],
    owner: "Najirabad Industrial Parks",
    description: "Massive 11,000 sq.ft. industrial warehouse/factory shed space available for lease at Rubi Najirabad. Features high ceilings (25+ ft), durable floor load rating, wide access doors, 3-phase heavy power capacity, standard fire safety systems, and dedicated security gates. Highly ideal for warehousing, logistics sorting, or fabrication workshops. Prominently connected to EM Bypass and South Kolkata hubs.",
    badge: "verified"
  },
  {
    id: 20,
    title: "Premium 2,500 Sq.Ft. Commercial Office Space in Ruby",
    locality: "Ruby",
    price: 55000, // Monthly Rent in Rs
    bhk: "Commercial Office",
    type: "Office",
    mode: "rent",
    area: 2500,
    image: "Ruby_images/Ruby1.jpeg",
    images: [
      "Ruby_images/Ruby1.jpeg",
      "Ruby_images/Ruby2.jpeg",
      "Ruby_images/Ruby3.jpeg",
      "Ruby_images/Ruby4.jpeg",
      "Ruby_images/Ruby5.jpeg",
      "Ruby_images/Ruby6.jpeg",
      "Ruby_images/Ruby7.jpeg",
      "Ruby_images/Ruby8.jpeg",
      "Ruby_images/Ruby9.jpeg",
      "Ruby_images/Ruby10.jpeg",
      "Ruby_images/Ruby11.jpeg",
      "Ruby_images/Ruby12.jpeg",
      "Ruby_images/Ruby13.jpeg",
      "Ruby_images/Ruby14.jpeg",
      "Ruby_images/Ruby15.jpeg",
      "Ruby_images/Ruby16.jpeg",
      "Ruby_images/Ruby17.jpeg",
      "Ruby_images/Ruby18.jpeg",
      "Ruby_images/Ruby19.jpeg"
    ],
    owner: "Ruby Commercial Hubs",
    description: "Fully furnished 2,500 sq.ft. commercial office space in the highly sought-after business district of Ruby, South Kolkata. Features 30 workstations, 2 manager cabins, 1 conference room, reception lobby, pantry, and private washrooms. Centrally air-conditioned with 100% power backup and round-the-clock security. Walkable distance from Ruby Crossing and major transport linkages.",
    badge: "verified"
  },
  {
    id: 19,
    title: "Premium 5,000 Sq.Ft. Commercial Warehouse in Liluah",
    locality: "Liluah",
    price: 75000, // Monthly Rent in Rs
    bhk: "Industrial",
    type: "Warehouse",
    mode: "rent",
    area: 5000,
    image: "Liluah_images/Liluah1.jpeg",
    images: [
      "Liluah_images/Liluah1.jpeg",
      "Liluah_images/Liluah2.jpeg",
      "Liluah_images/Liluah3.jpeg",
      "Liluah_images/Liluah4.jpeg",
      "Liluah_images/Liluah5.jpeg",
      "Liluah_images/Liluah6.jpeg",
      "Liluah_images/Liluah7.jpeg",
      "Liluah_images/Liluah8.jpeg",
      "Liluah_images/Liluah9.jpeg",
      "Liluah_images/Liluah10.jpeg"
    ],
    owner: "Howrah Logistics & Warehousing",
    description: "Spacious 5,000 sq.ft. commercial warehouse/industrial shed available for rent in Liluah. Featuring 22 ft ceiling height, solid concrete flooring, 3-phase power supply, rolling shutters, gated security, and direct truck access. Excellent for storage, light manufacturing, or distribution setup. Highly accessible from Kona Expressway and GT Road.",
    badge: "verified"
  },
  {
    id: 11,
    title: "Mega 20,000 Sq.Ft. Industrial Warehouse in Dhulagarh",
    locality: "Dhulagarh",
    price: 400000, // Monthly Rent in Rs
    bhk: "Industrial",
    type: "Warehouse",
    mode: "rent",
    area: 20000,
    image: "Dhulagarh_images/Dhulagarh1.jpeg",
    images: [
      "Dhulagarh_images/Dhulagarh1.jpeg",
      "Dhulagarh_images/Dhulagarh2.jpeg",
      "Dhulagarh_images/Dhulagarh3.jpeg",
      "Dhulagarh_images/Dhulagarh4.jpeg",
      "Dhulagarh_images/Dhulagarh5.jpeg",
      "Dhulagarh_images/Dhulagarh6.jpeg",
      "Dhulagarh_images/Dhulagarh7.jpeg",
      "Dhulagarh_images/Dhulagarh8.jpeg",
      "Dhulagarh_images/Dhulagarh9.jpeg",
      "Dhulagarh_images/Dhulagarh10.jpeg",
      "Dhulagarh_images/Dhulagarh11.jpeg",
      "Dhulagarh_images/Dhulagarh12.jpeg",
      "Dhulagarh_images/Dhulagarh13.jpeg"
    ],
    owner: "Kolkata Logistics Corp",
    description: "Massive 20,000 sq.ft. industrial warehouse space available for rent in the prime logistics hub of Dhulagarh. Features high ceilings (30+ ft clear height), heavy-duty concrete flooring, multiple loading bays, wide dock doors, 24x7 security control, CCTV surveillance, robust power backup, and ample parking space for trucks and commercial vehicles. Excellent connectivity to NH-16 (formerly NH-6) and major transportation corridors.",
    badge: "verified"
  },
  {
    id: 12,
    title: "15 Katha Commercial Land Plot in Sector V, Salt Lake",
    locality: "Salt Lake Sector V",
    price: 650, // in Lakhs
    bhk: "Commercial Land",
    type: "Plot",
    mode: "buy",
    area: 10800,
    image: "Dhulagarh_images/Dhulagarh5.jpeg",
    owner: "S. K. Realty Group",
    description: "Premium commercial land plot situated in the commercial heart of Salt Lake Sector V. Ideal for building IT parks, corporate offices, or multi-storey retail hubs. 100 ft wide road frontage, ready for immediate registration.",
    badge: "featured"
  },
  {
    id: 13,
    title: "5,000 Sq.Ft. Corporate Office Space in New Town Sector III",
    locality: "New Town",
    price: 250000, // Monthly Rent in Rs
    bhk: "IT Park",
    type: "Office",
    mode: "rent",
    area: 5000,
    image: "Dhulagarh_images/Dhulagarh6.jpeg",
    owner: "Bose Business Parks",
    description: "Plug-and-play corporate office space in New Town with 60 workstations, 3 manager cabins, a conference room, server room, and cafeteria. 100% power backup and centrally air-conditioned.",
    badge: "verified"
  },
  {
    id: 14,
    title: "Premium 1,800 Sq.Ft. Retail Showroom in Ballygunge",
    locality: "Alipore",
    price: 350000, // Monthly Rent in Rs
    bhk: "Retail",
    type: "Retail",
    mode: "rent",
    area: 1800,
    image: "Dhulagarh_images/Dhulagarh10.jpeg",
    owner: "South Kolkata Commercials",
    description: "High-visibility ground floor showroom space available for lease. Excellent corner location with 40 ft glass facade, heavy footfall, ideal for luxury brands, fashion boutiques, or upscale cafes.",
    badge: "featured"
  },
  {
    id: 15,
    title: "1 Acre Industrial Land Plot near Rajarhat Chowmatha",
    locality: "Rajarhat",
    price: 1200, // in Lakhs
    bhk: "Industrial",
    type: "Plot",
    mode: "buy",
    area: 43560,
    image: "Dhulagarh_images/Dhulagarh7.jpeg",
    owner: "Bengal Industrial Development",
    description: "Prime 1-acre industrial land plot suitable for setting up factories, MSME units, warehouses, or cold storages. Gated boundary wall, water connection, high-tension power line nearby, clear title deeds.",
    badge: "owner"
  },
  {
    id: 16,
    title: "Modern 3,200 Sq.Ft. Commercial Office in Sector V",
    locality: "Salt Lake Sector V",
    price: 160000, // Monthly Rent in Rs
    bhk: "IT Park",
    type: "Office",
    mode: "rent",
    area: 3200,
    image: "Dhulagarh_images/Dhulagarh12.jpeg",
    owner: "Amit Sen Corp",
    description: "Semi-furnished office space near Sector V Metro Station. Includes 35 modular desks, meeting cabin, reception area, and private restrooms. Low maintenance charges.",
    badge: "verified"
  },
  {
    id: 17,
    title: "8,500 Sq.Ft. Heavy Duty Industrial Shed in Taratala",
    locality: "Taratala",
    price: 170000, // Monthly Rent in Rs
    bhk: "Industrial",
    type: "Warehouse",
    mode: "rent",
    area: 8500,
    image: "Dhulagarh_images/Dhulagarh3.jpeg",
    owner: "Industrial Assets Kolkata",
    description: "Industrial shed with 25-feet ceiling height, heavy concrete floor load capacity, 3-phase high power supply, and standard safety features. Ideal for manufacturing, distribution, or logistics.",
    badge: "verified"
  },
  {
    id: 18,
    title: "Classic 2,500 Sq.Ft. Commercial Office in Dalhousie",
    locality: "Dalhousie",
    price: 125000, // Monthly Rent in Rs
    bhk: "Commercial",
    type: "Office",
    mode: "rent",
    area: 2500,
    image: "Dhulagarh_images/Dhulagarh13.jpeg",
    owner: "Heritage Office Spaces",
    description: "Spacious office space in the historical central business district of Dalhousie. Excellent connectivity to metro and railway. High ceiling, wooden floors, ideal for professional consultancy firms.",
    badge: "owner"
  }
];

// Kolkata local areas list for search autocomplete
const kolkataLocalities = [
  "Dhulagarh",
  "Liluah",
  "Ruby",
  "Rubi Najirabad",
  "Boral Main Road",
  "Rubi Anandopur",
  "Salt Lake Sector V",
  "New Town",
  "Rajarhat",
  "Taratala",
  "Alipore",
  "Park Street",
  "Dalhousie",
  "Howrah",
  "Kona Expressway",
  "Dankuni"
];

// State variables
let activeSearchMode = "rent"; // buy, rent, commercial
let favoriteProperties = new Set();

// DOM Elements
const propertyGrid = document.getElementById("propertyGrid");
const propertiesCounter = document.getElementById("propertiesCounter");
const searchTabs = document.querySelectorAll(".search-tab");
const localitySearchInput = document.getElementById("localitySearchInput");
const localitySuggestions = document.getElementById("localitySuggestions");
const propertyTypeSelect = document.getElementById("propertyTypeSelect");
const areaSelect = document.getElementById("areaSelect");
const budgetSelect = document.getElementById("budgetSelect");
const searchPropertiesBtn = document.getElementById("searchPropertiesBtn");

// Navigation elements
const navBuyBtn = document.getElementById("navBuyBtn");
const navRentBtn = document.getElementById("navRentBtn");
const navSellBtn = document.getElementById("navSellBtn");
const navAdvisoryBtn = document.getElementById("navAdvisoryBtn");

// Modals
const postPropertyModal = document.getElementById("postPropertyModal");
const detailPropertyModal = document.getElementById("detailPropertyModal");
const openPostModalBtn = document.getElementById("openPostModalBtn");
const promoPostBtn = document.getElementById("promoPostBtn");
const closePostModalBtn = document.getElementById("closePostModalBtn");
const closeDetailModalBtn = document.getElementById("closeDetailModalBtn");
const postPropertyForm = document.getElementById("postPropertyForm");
const contactAgentForm = document.getElementById("contactAgentForm");
const footerPostLink = document.getElementById("footerPostLink");
const autoBookingModal = document.getElementById("autoBookingModal");
const closeBookingModalBtn = document.getElementById("closeBookingModalBtn");
const autoBookingForm = document.getElementById("autoBookingForm");

// Init application
document.addEventListener("DOMContentLoaded", () => {
  updateBudgetDropdownOptions(activeSearchMode);
  executeFilterSearch();
  setupAutocomplete();
  setupEventListeners();
  checkUserSession();

  // Auto-booking popup on first visit
  setTimeout(() => {
    const bookingDismissed = localStorage.getItem("bookingPopupDismissed");
    if (!bookingDismissed) {
      if (autoBookingModal) {
        openModal(autoBookingModal);
      }
    }
  }, 1500); // 1.5s delay
});

// Update budget options depending on buy or rent mode
function updateBudgetDropdownOptions(mode) {
  budgetSelect.innerHTML = "";
  if (mode === "buy") {
    budgetSelect.innerHTML = `
      <option value="all">Any Budget</option>
      <option value="low">Under ₹1 Crore</option>
      <option value="mid">₹1 Cr - ₹5 Cr</option>
      <option value="high">₹5 Cr - ₹10 Cr</option>
      <option value="luxury">Above ₹10 Cr</option>
    `;
  } else {
    budgetSelect.innerHTML = `
      <option value="all">Any Rent</option>
      <option value="low">Under ₹1,00,000/mo</option>
      <option value="mid">₹1,00,000 - ₹3,00,000/mo</option>
      <option value="high">₹3,00,000 - ₹5,00,000/mo</option>
      <option value="luxury">Above ₹5,00,000/mo</option>
    `;
  }
}

// Render property grid card items
function renderProperties(list) {
  propertyGrid.innerHTML = "";
  propertiesCounter.textContent = `Showing ${list.length} verified propert${list.length === 1 ? 'y' : 'ies'}`;

  if (list.length === 0) {
    propertyGrid.innerHTML = `
      <div class="no-properties" style="grid-column: 1/-1; text-align: center; padding: 4rem 1.5rem; background-color: var(--bg-purple); border-radius: var(--radius-md); border: 1px dashed var(--primary);">
        <i class="fa-solid fa-house-circle-exclamation" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">No Properties Found</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">No properties match your current filter settings in Kolkata.</p>
        <button class="btn-solid" style="max-width: 200px; margin: 0 auto;" onclick="resetSearchFilters()">Reset Filters</button>
      </div>
    `;
    return;
  }

  list.forEach(prop => {
    // Generate card badges HTML
    let badgeHTML = "";
    if (prop.badge === "verified") {
      badgeHTML = `<span class="badge-item badge-verified"><i class="fa-solid fa-circle-check"></i> Verified</span>`;
    } else if (prop.badge === "featured") {
      badgeHTML = `<span class="badge-item badge-featured"><i class="fa-solid fa-star"></i> Featured</span>`;
    } else if (prop.badge === "owner") {
      badgeHTML = `<span class="badge-item badge-owner"><i class="fa-solid fa-user-tie"></i> Owner</span>`;
    }

    // Format price tag
    let priceText = "";
    if (prop.mode === "buy") {
      priceText = prop.price >= 100 ? `₹${(prop.price / 100).toFixed(2)} Cr` : `₹${prop.price} L`;
    } else {
      priceText = `₹${prop.price.toLocaleString("en-IN")}/mo`;
    }

    const isLiked = favoriteProperties.has(prop.id);
    const likeIconClass = isLiked ? "fa-solid fa-heart" : "fa-regular fa-heart";
    const likeStyle = isLiked ? "color: var(--danger);" : "";

    const card = document.createElement("article");
    card.className = "property-card";
    card.id = `property-card-${prop.id}`;

    card.innerHTML = `
      <div class="card-img-wrapper">
        <div class="badge-container">
          ${badgeHTML}
        </div>
        <img src="${prop.image}" alt="${prop.title}" class="card-img">
      </div>
      <div class="card-details">
        <div>
          <div class="card-top">
            <div class="card-price-section">
              <span class="card-price">${priceText}</span>
              <span class="card-rate-sqft">₹${Math.round((prop.price * (prop.mode === 'buy' ? 100000 : 1)) / prop.area)}/sq.ft</span>
            </div>
            <button class="card-like-btn" onclick="toggleLikeProperty(${prop.id})" aria-label="Add to favorites">
              <i class="${likeIconClass}" style="${likeStyle}"></i>
            </button>
          </div>
          <h3 class="card-title" onclick="openPropertyDetail(${prop.id})">${prop.title}</h3>
          <p class="card-location"><i class="fa-solid fa-location-dot"></i> ${prop.locality}, Kolkata</p>
        </div>
        <div>
          <div class="card-specs">
            <div class="spec-item">
              <span class="spec-label">Usage</span>
              <span class="spec-val">${isNaN(prop.bhk) ? prop.bhk : prop.bhk + ' BHK'}</span>
            </div>
            <div class="spec-item">
              <span class="spec-label">Area</span>
              <span class="spec-val">${prop.area.toLocaleString()} sqft</span>
            </div>
            <div class="spec-item">
              <span class="spec-label">Type</span>
              <span class="spec-val">${prop.type}</span>
            </div>
          </div>
          <div class="card-actions">
            <button class="btn-outline" onclick="openPropertyDetail(${prop.id})">View Details</button>
            <button class="btn-solid" onclick="openContactOwner(${prop.id})">Contact ${prop.badge === 'owner' ? 'Owner' : 'Agent'}</button>
          </div>
        </div>
      </div>
    `;

    propertyGrid.appendChild(card);
  });
}

// Setup locality search auto-completion
function setupAutocomplete() {
  localitySearchInput.addEventListener("input", () => {
    const query = localitySearchInput.value.trim().toLowerCase();
    localitySuggestions.innerHTML = "";

    if (!query) {
      localitySuggestions.style.display = "none";
      return;
    }

    const matches = kolkataLocalities.filter(loc => loc.toLowerCase().includes(query));

    if (matches.length === 0) {
      localitySuggestions.style.display = "none";
      return;
    }

    matches.forEach(match => {
      const item = document.createElement("div");
      item.className = "autocomplete-item";
      item.innerHTML = `<i class="fa-solid fa-location-dot" style="color:var(--primary)"></i> <span>${match}</span>`;
      item.addEventListener("click", () => {
        localitySearchInput.value = match;
        localitySuggestions.style.display = "none";
      });
      localitySuggestions.appendChild(item);
    });

    localitySuggestions.style.display = "block";
  });

  // Close suggestions if clicked outside
  document.addEventListener("click", (e) => {
    if (e.target !== localitySearchInput && e.target !== localitySuggestions) {
      localitySuggestions.style.display = "none";
    }
  });
}

// Toggle property like/favorite button
window.toggleLikeProperty = function(id) {
  if (favoriteProperties.has(id)) {
    favoriteProperties.delete(id);
    showToast("Property removed from Favorites", "info");
  } else {
    favoriteProperties.add(id);
    showToast("Property added to Favorites!", "success");
  }
  // Re-render only to refresh state
  executeFilterSearch();
};

// Helper to update active mobile navigation state
function updateMobileNavActiveState(tabId) {
  document.querySelectorAll(".mobile-nav-item").forEach(item => {
    if (item.id === tabId) {
      item.classList.add("active");
    } else {
      item.classList.remove("active");
    }
  });
}

// Switch active search tab (Buy / Rent)
function switchSearchTab(mode) {
  activeSearchMode = mode;
  searchTabs.forEach(t => {
    if (t.dataset.mode === mode) {
      t.classList.add("active");
    } else {
      t.classList.remove("active");
    }
  });

  // Sync Nav Links in Header
  navBuyBtn.classList.remove("active");
  navRentBtn.classList.remove("active");

  if (mode === "buy") {
    navBuyBtn.classList.add("active");
    document.getElementById("listingsMainTitle").innerHTML = "Commercial Properties for <span>Sale</span>";
    updateMobileNavActiveState("mobileNavBuy");
  } else if (mode === "rent") {
    navRentBtn.classList.add("active");
    document.getElementById("listingsMainTitle").innerHTML = "Commercial Spaces for <span>Lease / Rent</span>";
    updateMobileNavActiveState("mobileNavRent");
  }

  updateBudgetDropdownOptions(mode);
  resetSearchFilters();
}

// Execute Property Filtering based on Form options
function executeFilterSearch() {
  const query = localitySearchInput.value.trim().toLowerCase();
  const propType = propertyTypeSelect.value;
  const areaRange = areaSelect.value;
  const budget = budgetSelect.value;

  let filtered = properties.filter(p => p.mode === activeSearchMode);

  // Locality Query filter
  if (query) {
    filtered = filtered.filter(p => p.locality.toLowerCase().includes(query) || query.includes(p.locality.toLowerCase()));
  }

  // Property Type filter
  if (propType !== "all") {
    filtered = filtered.filter(p => p.type === propType);
  }

  // Area Size filter
  if (areaRange !== "all") {
    if (areaRange === "small") filtered = filtered.filter(p => p.area < 1000);
    else if (areaRange === "medium") filtered = filtered.filter(p => p.area >= 1000 && p.area <= 5000);
    else if (areaRange === "large") filtered = filtered.filter(p => p.area > 5000 && p.area <= 10000);
    else if (areaRange === "xlarge") filtered = filtered.filter(p => p.area > 10000);
  }

  // Budget filter
  if (budget !== "all") {
    if (activeSearchMode === "buy") {
      if (budget === "low") filtered = filtered.filter(p => p.price < 100); // Under 1 Cr (100 Lakhs)
      else if (budget === "mid") filtered = filtered.filter(p => p.price >= 100 && p.price <= 500); // 1 Cr - 5 Cr
      else if (budget === "high") filtered = filtered.filter(p => p.price > 500 && p.price <= 1000); // 5 Cr - 10 Cr
      else if (budget === "luxury") filtered = filtered.filter(p => p.price > 1000); // Above 10 Cr
    } else { // Rent Scale
      if (budget === "low") filtered = filtered.filter(p => p.price < 100000); // Under 1L
      else if (budget === "mid") filtered = filtered.filter(p => p.price >= 100000 && p.price <= 300000); // 1L - 3L
      else if (budget === "high") filtered = filtered.filter(p => p.price > 300000 && p.price <= 500000); // 3L - 5L
      else if (budget === "luxury") filtered = filtered.filter(p => p.price > 500000); // Above 5L
    }
  }

  renderProperties(filtered);
}

// Reset Search Filters back to defaults
window.resetSearchFilters = function() {
  localitySearchInput.value = "";
  propertyTypeSelect.value = "all";
  areaSelect.value = "all";
  budgetSelect.value = "all";
  executeFilterSearch();
};

// Quick search tag helper
window.quickSearch = function(locality) {
  localitySearchInput.value = locality;
  executeFilterSearch();
  // Scroll slightly to view listings
  document.getElementById("listingsMainTitle").scrollIntoView({ behavior: 'smooth', block: 'start' });
};

// Setup DOM Event Listeners
function setupEventListeners() {
  // Search tab switcher
  searchTabs.forEach(tab => {
    tab.addEventListener("click", () => {
      switchSearchTab(tab.dataset.mode);
    });
  });

  // Nav link triggers
  navBuyBtn.addEventListener("click", () => switchSearchTab("buy"));
  navRentBtn.addEventListener("click", () => switchSearchTab("rent"));
  
  navSellBtn.addEventListener("click", () => {
    openModal(postPropertyModal);
  });
  
  navAdvisoryBtn.addEventListener("click", () => {
    document.getElementById("adviceBox").scrollIntoView({ behavior: 'smooth' });
    showToast("Scrolled to Real Estate Advisory Section", "info");
  });

  // Filter Trigger
  searchPropertiesBtn.addEventListener("click", () => {
    executeFilterSearch();
    document.getElementById("listingsMainTitle").scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  // Modal Open Buttons
  openPostModalBtn.addEventListener("click", () => openModal(postPropertyModal));
  promoPostBtn.addEventListener("click", () => openModal(postPropertyModal));
  if(footerPostLink) footerPostLink.addEventListener("click", (e) => { e.preventDefault(); openModal(postPropertyModal); });

  // Modal Close Buttons
  closePostModalBtn.addEventListener("click", () => closeModal(postPropertyModal));
  closeDetailModalBtn.addEventListener("click", () => closeModal(detailPropertyModal));

  if (closeBookingModalBtn && autoBookingModal) {
    closeBookingModalBtn.addEventListener("click", () => {
      closeModal(autoBookingModal);
      localStorage.setItem("bookingPopupDismissed", "true");
    });
  }

  // Dismiss modal on clicking outside overlay
  window.addEventListener("click", (e) => {
    if (e.target === postPropertyModal) closeModal(postPropertyModal);
    if (e.target === detailPropertyModal) closeModal(detailPropertyModal);
    if (e.target === autoBookingModal) {
      closeModal(autoBookingModal);
      localStorage.setItem("bookingPopupDismissed", "true");
    }
  });

  // Post Property Form Submit
  postPropertyForm.addEventListener("submit", (e) => {
    e.preventDefault();
    handlePostPropertySubmit();
  });

  // Contact Lister Form Submit
  contactAgentForm.addEventListener("submit", (e) => {
    e.preventDefault();
    handleContactSubmit();
  });

  if (autoBookingForm) {
    autoBookingForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      
      const name = document.getElementById("bookingName").value;
      const email = document.getElementById("bookingEmail").value;
      const phone = document.getElementById("bookingPhone").value;
      const space_type = document.getElementById("bookingBhk").value;
      const budget = document.getElementById("bookingBudget").value;
      
      const submitBtn = autoBookingForm.querySelector("button[type='submit']");
      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Booking...';

      try {
        const response = await fetch(`${BACKEND_URL}/bookings`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({ name, email, phone, space_type, budget })
        });

        const data = await response.json();

        if (response.ok && data.success) {
          showToast(data.message || "Consultation booked successfully!", "success");
        } else {
          showToast(data.message || "Failed to submit booking.", "error");
        }
      } catch (error) {
        console.warn("Backend server offline, falling back to local simulation:", error);
        showToast("Consultation booked successfully! Our property advisor will contact you shortly.", "success");
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        localStorage.setItem("bookingPopupDismissed", "true");
        closeModal(autoBookingModal);
      }
    });
  }

  // Scroll to Top visibility and functionality
  const scrollToTopBtn = document.getElementById("scrollToTopBtn");
  if (scrollToTopBtn) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 300) {
        scrollToTopBtn.classList.add("show");
      } else {
        scrollToTopBtn.classList.remove("show");
      }
    });

    scrollToTopBtn.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });
  }

  // Mobile Bottom Navigation Events
  const mobileNavHome = document.getElementById("mobileNavHome");
  const mobileNavBuy = document.getElementById("mobileNavBuy");
  const mobileNavRent = document.getElementById("mobileNavRent");
  const mobileNavSell = document.getElementById("mobileNavSell");
  const mobileNavAdvisory = document.getElementById("mobileNavAdvisory");

  if (mobileNavHome) {
    mobileNavHome.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
      switchSearchTab("rent");
      updateMobileNavActiveState("mobileNavHome");
    });
  }

  if (mobileNavBuy) {
    mobileNavBuy.addEventListener("click", () => {
      switchSearchTab("buy");
      document.getElementById("listingsMainTitle").scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  if (mobileNavRent) {
    mobileNavRent.addEventListener("click", () => {
      switchSearchTab("rent");
      document.getElementById("listingsMainTitle").scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  if (mobileNavSell) {
    mobileNavSell.addEventListener("click", () => {
      openModal(postPropertyModal);
    });
  }

  if (mobileNavAdvisory) {
    mobileNavAdvisory.addEventListener("click", () => {
      const adviceBox = document.getElementById("adviceBox");
      if (adviceBox) {
        adviceBox.scrollIntoView({ behavior: "smooth" });
        updateMobileNavActiveState("mobileNavAdvisory");
        showToast("Scrolled to Real Estate Advisory Section", "info");
      }
    });
  }

  // Profile dropdown toggle and clicks
  const userProfileBtn = document.getElementById("userProfileBtn");
  const profileDropdown = document.getElementById("profileDropdown");
  const menuLogoutBtn = document.getElementById("menuLogoutBtn");
  
  if (userProfileBtn && profileDropdown) {
    userProfileBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      const currentUser = localStorage.getItem("currentUser");
      if (!currentUser) {
        // Redirect to sign in page
        window.location.href = "login-signup.html";
      } else {
        // Toggle dropdown open
        profileDropdown.classList.toggle("active");
      }
    });

    // Close dropdown on clicking outside
    window.addEventListener("click", () => {
      profileDropdown.classList.remove("active");
    });
  }

  // Handle Logout
  if (menuLogoutBtn) {
    menuLogoutBtn.addEventListener("click", (e) => {
      e.preventDefault();
      localStorage.removeItem("currentUser");
      showToast("Logged out successfully!", "info");
      checkUserSession();
      if (profileDropdown) profileDropdown.classList.remove("active");
    });
  }

  // Dashboard & Favorites dropdown actions
  const menuDashboardBtn = document.getElementById("menuDashboardBtn");
  const menuFavoritesBtn = document.getElementById("menuFavoritesBtn");
  const menuPostBtn = document.getElementById("menuPostBtn");

  if (menuDashboardBtn) {
    menuDashboardBtn.addEventListener("click", (e) => {
      e.preventDefault();
      showToast("Opening Lister Dashboard... (Prototype Only)", "info");
    });
  }
  if (menuFavoritesBtn) {
    menuFavoritesBtn.addEventListener("click", (e) => {
      e.preventDefault();
      showToast("Filtering your favorites...", "info");
      const favs = Array.from(favoriteProperties);
      if (favs.length === 0) {
        showToast("You haven't added any favorites yet!", "info");
      } else {
        const filtered = properties.filter(p => favoriteProperties.has(p.id));
        renderProperties(filtered);
      }
    });
  }
  if (menuPostBtn) {
    menuPostBtn.addEventListener("click", (e) => {
      e.preventDefault();
      openModal(postPropertyModal);
    });
  }
}

// Modal control helpers
function openModal(modal) {
  modal.classList.add("active");
  document.body.style.overflow = "hidden"; // Prevent backpage scrolling
}

function closeModal(modal) {
  modal.classList.remove("active");
  document.body.style.overflow = "auto";
}

// Open property full details modal
window.openPropertyDetail = function(id) {
  const prop = properties.find(p => p.id === id);
  if (!prop) return;

  // Set modal details
  document.getElementById("detailModalImg").src = prop.image;
  document.getElementById("detailModalTitle").textContent = prop.title;
  document.getElementById("detailModalLocation").innerHTML = `<i class="fa-solid fa-location-dot"></i> ${prop.locality}, Kolkata`;
  document.getElementById("detailModalBhk").textContent = isNaN(prop.bhk) ? prop.bhk : `${prop.bhk} BHK`;
  document.getElementById("detailModalArea").textContent = prop.area.toLocaleString();
  document.getElementById("detailModalType").textContent = prop.type;
  document.getElementById("detailModalMode").textContent = prop.mode.toUpperCase();
  document.getElementById("detailModalDesc").textContent = prop.description;
  
  // Format price
  let priceText = "";
  if (prop.mode === "buy") {
    priceText = prop.price >= 100 ? `₹${(prop.price / 100).toFixed(2)} Crore` : `₹${prop.price} Lakhs`;
  } else {
    priceText = `₹${prop.price.toLocaleString("en-IN")} / Month`;
  }
  document.getElementById("detailModalPrice").textContent = priceText;

  // Setup Lister info
  document.getElementById("detailContactTitle").textContent = `Contact ${prop.badge === 'owner' ? 'Owner' : 'Agent'} (${prop.owner})`;
  document.getElementById("contactMsg").value = `Hi ${prop.owner}, I am interested in your property "${prop.title}" in ${prop.locality}. Please contact me soon.`;

  // Setup gallery thumbnails if available
  const thumbnailsContainer = document.getElementById("detailThumbnails");
  thumbnailsContainer.innerHTML = "";
  
  const galleryImages = prop.images || [prop.image];
  if (galleryImages.length > 1) {
    thumbnailsContainer.style.display = "flex";
    galleryImages.forEach((imgSrc, index) => {
      const img = document.createElement("img");
      img.src = imgSrc;
      img.alt = `Thumbnail ${index + 1}`;
      img.className = `detail-thumbnail${imgSrc === prop.image ? ' active' : ''}`;
      img.addEventListener("click", () => {
        // Remove active class from all thumbnails
        document.querySelectorAll(".detail-thumbnail").forEach(t => t.classList.remove("active"));
        // Add active class to clicked thumbnail
        img.classList.add("active");
        // Change main image
        document.getElementById("detailModalImg").src = imgSrc;
      });
      thumbnailsContainer.appendChild(img);
    });
  } else {
    thumbnailsContainer.style.display = "none";
  }

  // Save properties references inside Form
  contactAgentForm.dataset.propId = id;

  openModal(detailPropertyModal);
};

// Directly open contact section of a card
window.openContactOwner = function(id) {
  openPropertyDetail(id);
  // Focus on contact form inside modal
  setTimeout(() => {
    document.getElementById("contactName").focus();
    document.getElementById("contactAgentForm").scrollIntoView({ behavior: 'smooth', block: 'end' });
  }, 350);
};

// Handling Lister Post Property Request
function handlePostPropertySubmit() {
  const title = document.getElementById("formTitle").value;
  const locality = document.getElementById("formLocality").value;
  const mode = document.getElementById("formMode").value;
  const type = document.getElementById("formPropType").value;
  const bhk = document.getElementById("formBhk").value;
  const price = parseFloat(document.getElementById("formPrice").value);
  const area = parseInt(document.getElementById("formArea").value);
  const image = document.getElementById("formImg").value;
  const owner = document.getElementById("formContact").value;
  const description = document.getElementById("formDesc").value;

  const newProperty = {
    id: properties.length + 1,
    title,
    locality,
    price,
    bhk,
    type,
    mode,
    area,
    image,
    owner,
    description,
    badge: "owner"
  };

  // Add to database
  properties.unshift(newProperty);

  // Sync to matches
  if (activeSearchMode !== mode) {
    switchSearchTab(mode);
  } else {
    executeFilterSearch();
  }

  postPropertyForm.reset();
  closeModal(postPropertyModal);
  showToast("Your property has been listed successfully!", "success");
}

// Handling interest form submit
function handleContactSubmit() {
  const name = document.getElementById("contactName").value;
  const phone = document.getElementById("contactPhone").value;
  const propId = contactAgentForm.dataset.propId;
  const prop = properties.find(p => p.id === parseInt(propId));

  contactAgentForm.reset();
  closeModal(detailPropertyModal);
  
  if (prop) {
    showToast(`Request sent successfully! ${prop.owner} will contact you at ${phone}.`, "success");
  } else {
    showToast("Request submitted successfully!", "success");
  }
}

// Toast Notifications Helper
function showToast(message, type = "success") {
  const toastContainer = document.getElementById("toastContainer");
  const toast = document.createElement("div");
  toast.className = `toast toast-${type}`;
  
  let icon = "fa-circle-check";
  if (type === "error") icon = "fa-circle-xmark";
  if (type === "info") icon = "fa-circle-info";

  toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
  toastContainer.appendChild(toast);

  // Remove toast after 4s
  setTimeout(() => {
    toast.style.animation = "slideIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) reverse forwards";
    setTimeout(() => {
      toast.remove();
    }, 300);
  }, 4000);
}

// Check and render current user authentication session
function checkUserSession() {
  const currentUser = localStorage.getItem("currentUser");
  const userProfileBtn = document.getElementById("userProfileBtn");
  const dropdown = document.getElementById("profileDropdown");
  
  if (!userProfileBtn) return;

  let user = null;
  if (currentUser) {
    try {
      user = JSON.parse(currentUser);
    } catch (err) {
      console.error("Error parsing current user session:", err);
      localStorage.removeItem("currentUser");
    }
  }

  if (user) {
    const initial = user.name ? user.name.charAt(0).toUpperCase() : "U";
    userProfileBtn.innerHTML = initial;
    userProfileBtn.classList.add("profile-btn-avatar");

    const dropdownName = document.getElementById("dropdownUserName");
    const dropdownEmail = document.getElementById("dropdownUserEmail");
    if (dropdownName) dropdownName.textContent = user.name || "Commercial User";
    if (dropdownEmail) dropdownEmail.textContent = user.email || "";
  } else {
    userProfileBtn.innerHTML = '<i class="fa-regular fa-user"></i>';
    userProfileBtn.classList.remove("profile-btn-avatar");
    
    const dropdownName = document.getElementById("dropdownUserName");
    const dropdownEmail = document.getElementById("dropdownUserEmail");
    if (dropdownName) dropdownName.textContent = "Guest User";
    if (dropdownEmail) dropdownEmail.textContent = "Sign in to list properties";
  }
}
