const burger = document.getElementById('burger');
const menu = document.getElementById('menu');
const closeMenu = document.getElementById('close-menu');
const menuItems = document.querySelectorAll('.menu-item');

    function tutupMenu() {
        menu.classList.add('translate-x-full');
        menu.classList.remove('translate-x-0');
    }

    burger.addEventListener('click', () => {
        menu.classList.toggle('translate-x-full');
        menu.classList.toggle('translate-x-0');
    });

  

    menuItems.forEach(item => {
        item.addEventListener('click', tutupMenu);
    });

const rainContainer = document.querySelector('.rain');

function createRain() {
        const numberOfDrops = 8 // Jumlah tetesan hujan
    
        for (let i = 0; i < numberOfDrops; i++) {
            const drop = document.createElement('div');
            drop.className = 'drop';
            drop.style.left = `${i * 15 + 5}vw`; // Posisi horizontal acak
            drop.style.animationDuration = `${Math.random() * 10 + 5}s`; // Kecepatan jatuh acak
            drop.style.opacity = Math.random(); // Opasitas acak
            drop.style.height = `${Math.random() * 20 + 15}px`; // Panjang tetesan acak
            drop.style.width = `${Math.random() * 2 + 2}px`; // Lebar tetesan ac
            rainContainer.appendChild(drop);
        }
    }
    
    // Panggil fungsi untuk membuat hujan
    createRain();
    