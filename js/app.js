/**
 * Samreddhi Properties - Core Standalone Front-end Engine (Separate JS)
 */

const SEED_PROPERTIES = [
  {
    id: 'prop-1',
    title: 'The Vertex Corporate Headquarters',
    slug: 'the-vertex-corporate-headquarters',
    description: 'A striking premium architectural marvel situated in the heart of the financial district. Featuring high-efficiency building designs, glass atriums, and top automation security.',
    propertyType: 'office',
    purpose: 'sale',
    price: 48500000,
    city: 'New York',
    address: '77 Wall Street',
    area: 154000,
    bedrooms: 0,
    bathrooms: 24,
    image: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=800'
  },
  {
    id: 'prop-2',
    title: 'Metro Hub Smart Distribution Center',
    slug: 'metro-hub-smart-distribution-center',
    description: 'A modern state-of-the-art clear-span warehouse and logistics center. Direct highway entry coordinates.',
    propertyType: 'warehouse',
    purpose: 'lease',
    price: 36000,
    city: 'Chicago',
    address: '400 Logistics Blvd',
    area: 85000,
    bedrooms: 0,
    bathrooms: 8,
    image: 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=800'
  }
];

class AppManager {
  constructor() {
    this.properties = JSON.parse(localStorage.getItem('static_properties')) || SEED_PROPERTIES;
    this.favorites = JSON.parse(localStorage.getItem('static_favorites')) || [];
    this.inquiries = JSON.parse(localStorage.getItem('static_inquiries')) || [];
    this.visits = JSON.parse(localStorage.getItem('static_visits')) || [];
    this.init();
  }

  init() {
    localStorage.setItem('static_properties', JSON.stringify(this.properties));
    this.bindEvents();
    this.render();
  }

  bindEvents() {
    // Bind buttons or actions dynamically
    const inqForm = document.getElementById('static-inquiry-form');
    if (inqForm) {
      inqForm.addEventListener('submit', (e) => this.handleInquiry(e));
    }

    const visitForm = document.getElementById('static-visit-form');
    if (visitForm) {
      visitForm.addEventListener('submit', (e) => this.handleVisit(e));
    }
  }

  handleInquiry(e) {
    e.preventDefault();
    const data = new FormData(e.target);
    const newInq = {
      id: 'inq-' + Date.now(),
      name: data.get('client_name'),
      email: data.get('client_email'),
      message: data.get('client_message'),
      createdAt: new Date().toISOString()
    };
    this.inquiries.push(newInq);
    localStorage.setItem('static_inquiries', JSON.stringify(this.inquiries));
    alert('Dynamic Inquire Brief successfully registered in static storage context!');
    e.target.reset();
  }

  handleVisit(e) {
    e.preventDefault();
    const data = new FormData(e.target);
    const newVisit = {
      id: 'visit-' + Date.now(),
      name: data.get('visitor_name'),
      email: data.get('visitor_email'),
      date: data.get('visit_date'),
      time: data.get('visit_time'),
      status: 'pending'
    };
    this.visits.push(newVisit);
    localStorage.setItem('static_visits', JSON.stringify(this.visits));
    alert('Inspection tour booking request registered successfully!');
    e.target.reset();
  }

  render() {
    // Basic dynamic static listings display if container exists
    const gridEl = document.getElementById('static-properties-grid');
    if (gridEl) {
      gridEl.innerHTML = this.properties.map(p => `
        <article class="bg-white border border-slate-200/50 rounded-2xl overflow-hidden p-4 shadow-sm">
          <img src="${p.image}" class="w-full h-44 object-cover rounded-xl" />
          <div class="pt-4 space-y-1">
            <span class="text-blue-600 font-mono text-[10px] uppercase font-bold">${p.propertyType}</span>
            <h3 class="text-sm font-bold text-slate-800">${p.title}</h3>
            <p class="text-slate-500 text-xs">${p.address}, ${p.city}</p>
            <div class="pt-3 flex justify-between items-center">
              <span class="font-extrabold text-slate-900">$${p.price.toLocaleString()}</span>
              <a href="property-details.html?id=${p.id}" class="text-xs text-blue-600 hover:underline">Details →</a>
            </div>
          </div>
        </article>
      `).join('');
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.app = new AppManager();
});
