(function(){
  var $=function(s,c){return (c||document).querySelector(s)},$$=function(s,c){return [].slice.call((c||document).querySelectorAll(s))};

  window.addEventListener('load',function(){setTimeout(function(){$('#preloader').classList.add('done')},350)});
  setTimeout(function(){$('#preloader').classList.add('done')},3000);

  var nav=$('nav.top');
  function onScroll(){nav.classList.toggle('scrolled',window.scrollY>30)}
  onScroll();window.addEventListener('scroll',onScroll,{passive:true});

  var links=$('.links');
  var bg=$('.burger');if(bg)bg.addEventListener('click',function(){links.classList.toggle('open')});
  $$('.links a').forEach(function(a){a.addEventListener('click',function(){links.classList.remove('open')})});

  // reveal on scroll
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12});
  $$('.rv').forEach(function(el){io.observe(el)});

  // active nav link
  var secs=$$('section[id]');
  var so=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){$$('.links a').forEach(function(a){a.classList.toggle('active',a.getAttribute('href')==='#'+e.target.id)})}})},{rootMargin:'-45% 0px -50% 0px'});
  secs.forEach(function(s){so.observe(s)});

  // card spotlight
  $$('.card').forEach(function(c){c.addEventListener('mousemove',function(e){var r=c.getBoundingClientRect();c.style.setProperty('--mx',(e.clientX-r.left)+'px');c.style.setProperty('--my',(e.clientY-r.top)+'px')})});

  // count up
  var cio=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;cio.unobserve(e.target);var el=e.target,end=+el.dataset.n,t0=null;
    (function step(t){t0=t0||t;var p=Math.min((t-t0)/1400,1);el.textContent=Math.floor(end*(1-Math.pow(1-p,3)))+(el.dataset.s||'');if(p<1)requestAnimationFrame(step)})(performance.now())})},{threshold:.6});
  $$('[data-n]').forEach(function(el){cio.observe(el)});

  // contact form (Laravel endpoint, CSRF + JSON)
  var f=$('#cform'),st=$('#status');
  if(f){
    f.addEventListener('submit',function(e){
      e.preventDefault();
      st.className='status';st.textContent='Sending...';
      var btn=f.querySelector('button[type=submit]');btn.disabled=true;
      fetch(f.action,{method:'POST',body:new FormData(f),headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}})
      .then(function(r){return r.json().then(function(j){return {r:r,j:j}})})
      .then(function(o){
        if(o.r.ok&&o.j.ok){st.className='status ok';st.textContent=o.j.message;f.reset()}
        else if(o.r.status===422){var m=Object.values(o.j.errors||{})[0];st.className='status err';st.textContent=m?m[0]:'Please check the form.'}
        else if(o.r.status===429){st.className='status err';st.textContent='Too many attempts. Please try again in a minute.'}
        else throw 0})
      .catch(function(){st.className='status err';st.textContent='Could not send right now. Please try again shortly.'})
      .finally(function(){btn.disabled=false});
    });
  }
})();
