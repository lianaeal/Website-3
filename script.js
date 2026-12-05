const slides = [
  { image: "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=90", title: "لحظه‌ای برای خودت" },
  { image: "https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=90", title: "شیرینیِ لحظه‌ها" },
  { image: "https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=90", title: "قرارهای دوست‌داشتنی" }
];
let currentSlide = 0;
const heroPhoto = document.querySelector('.hero-photo');
const photoTitle = document.querySelector('.photo-label b');
const slideCount = document.querySelector('.photo-label span');
const dots = [...document.querySelectorAll('.dot')];
function showSlide(index) {
  currentSlide = (index + slides.length) % slides.length;
  heroPhoto.style.backgroundImage = `url("${slides[currentSlide].image}")`;
  photoTitle.textContent = slides[currentSlide].title;
  slideCount.textContent = `0${currentSlide + 1} / 0${slides.length}`;
  dots.forEach((dot, i) => dot.classList.toggle('active', i === currentSlide));
}
document.querySelector('#prevSlide').addEventListener('click', () => showSlide(currentSlide - 1));
document.querySelector('#nextSlide').addEventListener('click', () => showSlide(currentSlide + 1));
dots.forEach(dot => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slide))));
setInterval(() => showSlide(currentSlide + 1), 5500);

document.querySelectorAll('.filter').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelector('.filter.active')?.classList.remove('active');
    button.classList.add('active');
    const category = button.dataset.filter;
    document.querySelectorAll('.product-card').forEach(card => {
      card.hidden = category !== 'همه' && card.dataset.category !== category;
    });
  });
});
document.querySelectorAll('.heart').forEach(button => button.addEventListener('click', () => {
  button.classList.toggle('liked');
  button.textContent = button.classList.contains('liked') ? '♥' : '♡';
}));
document.querySelector('.menu-toggle').addEventListener('click', () => document.querySelector('.nav').classList.toggle('open'));
document.querySelectorAll('.nav a').forEach(link => link.addEventListener('click', () => document.querySelector('.nav').classList.remove('open')));
