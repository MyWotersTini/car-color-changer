const imageContainer = document.getElementById('image-container');

function changeColor(color) {
  const currentImage = imageContainer.querySelector('.car-image');

  const newImage = document.createElement('img');
  newImage.src = `images/car-${color}.webp`;
  newImage.alt = `${color} car`;
  newImage.classList.add('car-image');

  imageContainer.prepend(newImage);

  setTimeout(setVisible(currentImage, newImage), 50);


  if (currentImage) {
    currentImage.addEventListener('transitionend', () => {
      currentImage.remove();
    });
  }
}

function setVisible(currentImage, newImage){
  newImage.classList.add('visible');
  console.log(newImage);
  console.log(currentImage);
  if (currentImage) {
    currentImage.classList.remove('visible');
  }
}

const circle = document.getElementById('circle');
const container = document.getElementById('container');

let offsetX, offsetY;

circle.addEventListener('dragstart', (e) => {
  offsetX = e.clientX - circle.offsetLeft;
  offsetY = e.clientY - circle.offsetTop;
});

container.addEventListener('dragover', (e) => {
  e.preventDefault(); 

  const x = e.clientX - offsetX;
  const y = e.clientY - offsetY;

  if (x >= 0 && x <= container.offsetWidth - circle.offsetWidth) {
    circle.style.left = `${x}px`;
  }
  if (y >= 0 && y <= container.offsetHeight - circle.offsetHeight) {
    circle.style.top = `${y}px`;
  }
});

circle.addEventListener('dragend', () => {
  const x = circle.offsetLeft;
  const y = circle.offsetTop;

  saveCoordinates(x, y);
});

function saveCoordinates(x, y) {
  console.log('Sending coordinates:', { left: x, top: y }); 
  fetch('save_coordinates.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ left: x, top: y })
  })
    .then(response => {
      if (!response.ok) {
        return response.json().then(err => {
          throw new Error(err.error || 'Ошибка сервера');
        });
      }
      return response.json();
    })
    .then(data => console.log('Coordinates saved:', data))
    .catch(error => console.error('Error saving coordinates:', error));
}
