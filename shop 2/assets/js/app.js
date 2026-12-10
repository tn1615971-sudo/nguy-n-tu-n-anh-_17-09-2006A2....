document.addEventListener('DOMContentLoaded', () => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Hiệu ứng ảnh bay vào giỏ hàng rồi mới gửi form
  document.querySelectorAll('.js-add-form').forEach(form => {
    form.addEventListener('submit', e => {
      const img  = form.closest('.card')?.querySelector('.thumb img');
      const cart = document.getElementById('nav-cart');
      if (!img || !cart || reduce) return;
      e.preventDefault();
      const a = img.getBoundingClientRect(), b = cart.getBoundingClientRect();
      const f = img.cloneNode();
      f.className = 'fly';
      Object.assign(f.style, {left: a.left + 'px', top: a.top + 'px',
                              width: a.width + 'px', height: a.height + 'px'});
      document.body.appendChild(f);
      requestAnimationFrame(() => {
        const dx = b.left + b.width / 2 - a.left - a.width / 2;
        const dy = b.top + b.height / 2 - a.top - a.height / 2;
        f.style.transform = `translate(${dx}px,${dy}px) scale(.1)`;
        f.style.opacity = '.4';
      });
      setTimeout(() => form.submit(), 700);
    });
  });

  // Nút Xóa: bấm lần 1 để xác nhận, bấm lần 2 để xóa
  document.querySelectorAll('.js-remove').forEach(btn => {
    btn.addEventListener('click', e => {
      if (btn.dataset.sure) return;               // lần 2: cho form gửi đi
      e.preventDefault();
      btn.dataset.sure = 1;
      btn.textContent = 'Xác nhận xóa';
      btn.classList.replace('btn-outline-danger', 'btn-danger');
      setTimeout(() => {
        delete btn.dataset.sure;
        btn.textContent = 'Xóa';
        btn.classList.replace('btn-danger', 'btn-outline-danger');
      }, 3000);
    });
  });
});
