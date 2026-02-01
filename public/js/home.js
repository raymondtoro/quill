// Tabs
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelector('.tab.active')?.classList.remove('active');
    tab.classList.add('active');
  });
});

// Wishlist toggle
document.querySelectorAll('.wish-item i').forEach(icon => {
  icon.addEventListener('click', () => {
    icon.classList.toggle('bxs-heart');
    icon.classList.toggle('bx-heart');
    icon.style.color = '#ef4444';
  });
});
