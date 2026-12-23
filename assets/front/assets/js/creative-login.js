// Creative Login Form interactions copied from assets/front extra/Creative Login Form/script.js

window.addEventListener('DOMContentLoaded', () => {
  const container = document.querySelector('.container');
  const submitBtn = container.querySelector('input[type="submit"]');
  const nameInput = container.querySelector('#name');
  const emailInput = container.querySelector('#email');
  const checkInput = container.querySelector('#subscribe');

  const svg = container.querySelector('svg');
  const line = svg.querySelector('.checkbox-pull-line');
  const circle = svg.querySelector('.checkbox-pull-circle');
  const submitCircle = svg.querySelector('.submit-btn-circle');
  const submitConnector = svg.querySelector('.submit-btn-connector');

  let isDragging = false;
  let startPoint = null;
  const bounds = { x: 70, y: 350 };

  const updateConnector = (x, y) => {
    submitConnector.setAttribute('d', `M120,0 L${x},${y}`);
  };

  submitBtn.addEventListener('mouseenter', () => {
    submitBtn.style.transform = 'translateY(-2px)';
  });

  submitBtn.addEventListener('mouseleave', () => {
    submitBtn.style.transform = 'translateY(0)';
  });

  // Hook into the form to ensure it submits correctly
  const form = container.querySelector('form');
  if (form) {
    form.addEventListener('submit', (event) => {
      // Allow normal submit to proceed.
    });
  }
});