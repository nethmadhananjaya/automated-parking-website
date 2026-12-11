const menu = document.querySelector('#menu-btn');
const navbar = document.querySelector('.navbar');

if (menu && navbar) {
   menu.onclick = () => {
      menu.classList.toggle('fa-times');
      navbar.classList.toggle('active');
   };

   window.onscroll = () => {
      menu.classList.remove('fa-times');
      navbar.classList.remove('active');
   };
}

if (document.querySelector('.home-slider')) {
   new Swiper('.home-slider', {
      loop: true,
      autoplay: {
         delay: 5000,
         disableOnInteraction: false
      },
      navigation: {
         nextEl: '.swiper-button-next',
         prevEl: '.swiper-button-prev'
      }
   });
}

if (document.querySelector('.reviews-slider')) {
   new Swiper('.reviews-slider', {
      loop: true,
      spaceBetween: 20,
      grabCursor: true,
      breakpoints: {
         0: { slidesPerView: 1 },
         700: { slidesPerView: 2 },
         1000: { slidesPerView: 3 }
      }
   });
}

const loadMoreBtn = document.querySelector('#load-more-btn');
if (loadMoreBtn) {
   const hiddenBoxes = document.querySelectorAll('.packages .box-container .box:nth-child(n+7)');
   if (hiddenBoxes.length === 0) {
      loadMoreBtn.parentElement.style.display = 'none';
   } else {
      loadMoreBtn.addEventListener('click', () => {
         hiddenBoxes.forEach((box) => box.classList.add('shown'));
         loadMoreBtn.parentElement.style.display = 'none';
      });
   }
}

const bookingForm = document.querySelector('#booking-form');
if (bookingForm) {
   const rate = Number(bookingForm.dataset.rate || 200);
   const slotsEl = bookingForm.querySelector('input[name="slots"]');
   const arrivalEl = bookingForm.querySelector('input[name="arrival"]');
   const leavingEl = bookingForm.querySelector('input[name="leaving"]');
   const estimateEl = document.querySelector('#booking-estimate');

   const updateEstimate = () => {
      if (!estimateEl || !slotsEl || !arrivalEl || !leavingEl) return;
      const slots = parseInt(slotsEl.value, 10) || 0;
      const start = Date.parse(arrivalEl.value);
      const end = Date.parse(leavingEl.value);
      if (!start || !end || end <= start || slots < 1) {
         estimateEl.textContent = '';
         return;
      }
      const hours = Math.ceil((end - start) / 3600000);
      const total = hours * slots * rate;
      estimateEl.textContent = `Estimated total: Rs. ${total.toLocaleString()} (${hours} hr${hours > 1 ? 's' : ''} × ${slots} slot${slots > 1 ? 's' : ''})`;
   };

   [slotsEl, arrivalEl, leavingEl].forEach((el) => {
      if (el) el.addEventListener('input', updateEstimate);
   });
}
