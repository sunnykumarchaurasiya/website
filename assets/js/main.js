const menuButton=document.querySelector('.menu-toggle');
const nav=document.querySelector('.nav-links');
menuButton?.addEventListener('click',()=>{const open=nav.classList.toggle('open');menuButton.setAttribute('aria-expanded',String(open));});
nav?.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');menuButton?.setAttribute('aria-expanded','false');}));
const modal=document.querySelector('.video-modal'),player=modal?.querySelector('video'),fallback=modal?.querySelector('.video-fallback');
document.querySelectorAll('.video-toggle').forEach(btn=>btn.addEventListener('click',()=>{modal.classList.add('show');modal.setAttribute('aria-hidden','false');modal.querySelector('.video-title').textContent=btn.dataset.title;player.src=btn.dataset.video;player.load();player.onloadeddata=()=>fallback.hidden=true;player.onerror=()=>fallback.hidden=false;player.play().catch(()=>{});}));
function closeVideo(){if(!modal)return;player.pause();player.removeAttribute('src');player.load();modal.classList.remove('show');modal.setAttribute('aria-hidden','true');fallback.hidden=false;}
modal?.querySelector('.video-close')?.addEventListener('click',closeVideo);modal?.addEventListener('click',e=>{if(e.target===modal)closeVideo();});document.addEventListener('keydown',e=>{if(e.key==='Escape')closeVideo();});
const sections=document.querySelectorAll('main section[id]');const links=document.querySelectorAll('.nav-links a');
const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){links.forEach(link=>link.classList.toggle('active',link.getAttribute('href')==='#'+entry.target.id));}}),{rootMargin:'-35% 0px -55% 0px'});sections.forEach(section=>observer.observe(section));



function filterGallery(category, button) {
    document.querySelectorAll('.gallery-filters button')
        .forEach(btn => btn.classList.remove('active'));

    button.classList.add('active');

    document.querySelectorAll('.gallery-item').forEach(item => {
        if (category === 'all' || item.classList.contains(category)) {
            item.style.display = 'block';
            item.style.animation = 'galleryAppear .6s ease';
        } else {
            item.style.display = 'none';
        }
    });
}

// Open full-screen photo
document.querySelectorAll('.gallery-item img').forEach(img => {
    img.addEventListener('click', function() {
        document.getElementById('lightboxImage').src = this.src;
        document.getElementById('galleryLightbox').style.display = 'flex';
    });
});

function closeGallery() {
    document.getElementById('galleryLightbox').style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeGallery();
});
