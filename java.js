const img = document.getElementById('draggable-logo');
const container = document.querySelector('.logo-wrapper');
let isDragging = false;
let offsetX, offsetY;

function setPosition(x, y) {
  const maxX = container.clientWidth - img.clientWidth;
  const maxY = container.clientHeight - img.clientHeight;
  const clampedX = Math.min(Math.max(x, 0), maxX);
  const clampedY = Math.min(Math.max(y, 0), maxY);
  img.style.left = clampedX + 'px';
  img.style.top = clampedY + 'px';
}

img.addEventListener('mousedown', (e) => {
  isDragging = true;
  offsetX = e.clientX - img.offsetLeft;
  offsetY = e.clientY - img.offsetTop;
  e.preventDefault();
});

document.addEventListener('mousemove', (e) => {
  if (isDragging) {
    const rect = container.getBoundingClientRect();
    const x = e.clientX - rect.left - offsetX;
    const y = e.clientY - rect.top - offsetY;
    setPosition(x, y);
  }
});

document.addEventListener('mouseup', () => {
  isDragging = false;
});

img.addEventListener('touchstart', (e) => {
  isDragging = true;
  const touch = e.touches[0];
  offsetX = touch.clientX - img.offsetLeft;
  offsetY = touch.clientY - img.offsetTop;
  e.preventDefault();
});

document.addEventListener('touchmove', (e) => {
  if (isDragging) {
    const touch = e.touches[0];
    const rect = container.getBoundingClientRect();
    const x = touch.clientX - rect.left - offsetX;
    const y = touch.clientY - rect.top - offsetY;
    setPosition(x, y);
  }
});

document.addEventListener('touchend', () => {
  isDragging = false;
});

const fullName = fullNameInput.value.trim();
const studentNumber = studentNumberInput.value.trim();
const institute = instituteSelect.value;
const doc = selectedDoc;

window.location.href = `receipt.html?doc=${encodeURIComponent(doc)}&name=${encodeURIComponent(fullName)}&student=${encodeURIComponent(studentNumber)}&institute=${encodeURIComponent(institute)}`;

// Existing submit handler here...
  document.getElementById("infoForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const fullName = document.getElementById("fullName").value.trim();
    const studentNumber = document.getElementById("studentNumber").value.trim();
    const institute = document.getElementById("institute").value;
    const documentRequested = document.getElementById("document").value;

    const url = `receipt.html?doc=${encodeURIComponent(documentRequested)}&name=${encodeURIComponent(fullName)}&student=${encodeURIComponent(studentNumber)}&institute=${encodeURIComponent(institute)}`;
    window.location.href = url;
  });

  // ✨ Auto-insert dash after year in student number
  const studentNumberInput = document.getElementById("studentNumber");

  studentNumberInput.addEventListener("input", function () {
    let value = studentNumberInput.value;

    // Remove all spaces
    value = value.replace(/\s+/g, '');

    // Add dash only if two digits are typed at the start
    if (/^\d{2}$/.test(value)) {
      studentNumberInput.value = value + " - ";
    }

    // Ensure format stays like 22 - 00923
    if (/^\d{2}-/.test(value)) {
      studentNumberInput.value = value.replace("-", " - ");
    }
  });