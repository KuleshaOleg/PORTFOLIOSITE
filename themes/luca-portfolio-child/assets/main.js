(function(){
var btn = document.getElementById('backToTop');
if(!btn) return;
var revealAt = 600; // px
window.addEventListener('scroll', function(){
if(window.scrollY > revealAt){ btn.classList.add('is-visible'); }
else { btn.classList.remove('is-visible'); }
});
btn.addEventListener('click', function(){ window.scrollTo({ top: 0, behavior: 'smooth' }); });
})();