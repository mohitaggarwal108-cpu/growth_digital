(function(){
  var nv=document.getElementById('nv'),bg=document.getElementById('bg');
  if(bg)bg.onclick=function(){var o=nv.classList.toggle('open');bg.setAttribute('aria-expanded',o)};
  document.querySelectorAll('.dd>button').forEach(function(b){b.onclick=function(e){e.stopPropagation();var d=b.parentElement,o=d.classList.contains('open');document.querySelectorAll('.dd.open').forEach(function(x){x.classList.remove('open')});if(!o)d.classList.add('open')}});
  document.addEventListener('click',function(e){
    var a=e.target.closest('[data-sc]');
    if(a){var t=document.getElementById(a.dataset.sc);if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth'})}}
    if(!e.target.closest('.dd'))document.querySelectorAll('.dd.open').forEach(function(x){x.classList.remove('open')});
  });
  var f=document.getElementById('cf');
  if(f)f.addEventListener('submit',function(e){if(!f.checkValidity()){e.preventDefault();f.classList.add('was-validated');f.reportValidity()}});
})();
