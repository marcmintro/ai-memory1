/* Kurze Rippe Theme: Interaktion. Inhalte stehen serverseitig im HTML. */
(function(){
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Kursplan-Tabs ---------- */
  var tabs=[].slice.call(document.querySelectorAll('.seg button')), pill=document.getElementById('pill');
  function movePill(btn){ if(!pill||!btn) return; pill.style.width=btn.offsetWidth+'px'; pill.style.transform='translateX('+(btn.offsetLeft-5)+'px)'; }
  tabs.forEach(function(b){ b.addEventListener('click',function(){
    tabs.forEach(function(t){ var on=t===b; t.setAttribute('aria-selected', on?'true':'false'); var p=document.getElementById('plan-'+t.dataset.loc); if(p) p.hidden=!on; });
    movePill(b);
    if(window.gsap && !reduce){ gsap.fromTo('#plan-'+b.dataset.loc+' .slot',{y:10,opacity:0},{y:0,opacity:1,duration:.4,stagger:.025,ease:'power3.out'}); }
  });});
  if(tabs.length){ requestAnimationFrame(function(){movePill(tabs[0])});
    window.addEventListener('resize',function(){movePill(tabs.filter(function(t){return t.getAttribute('aria-selected')==='true'})[0])}); }

  /* ---------- FAQ ---------- */
  var faqList=document.getElementById('faqList');
  if(faqList){ faqList.addEventListener('click',function(e){
    var b=e.target.closest('button'); if(!b) return; var qa=b.closest('.qa'); var open=!qa.classList.contains('open');
    qa.classList.toggle('open',open); b.setAttribute('aria-expanded',open);
  }); }

  /* ---------- Menü & Nav ---------- */
  var nav=document.getElementById('nav'), dock=document.getElementById('dock'), menuBtn=document.getElementById('menuBtn');
  menuBtn.addEventListener('click',function(){ var o=!document.body.classList.contains('menu-open'); document.body.classList.toggle('menu-open',o); menuBtn.setAttribute('aria-expanded',o); });
  document.querySelectorAll('.sheet a').forEach(function(a){a.addEventListener('click',function(){document.body.classList.remove('menu-open');menuBtn.setAttribute('aria-expanded','false');})});
  var front=!!document.getElementById('hero');
  function onScroll(){ var y=window.scrollY; if(front) nav.classList.toggle('solid', y>40); dock.classList.toggle('show', y>window.innerHeight*(front?0.9:0.3)); }
  window.addEventListener('scroll',onScroll,{passive:true}); onScroll();

  /* ---------- Statement: Wörter füllen sich beim Scrollen ---------- */
  var st=document.getElementById('statement');
  if(!st){ return; }
  st.innerHTML = st.textContent.split(' ').map(function(w){
    var red = /^(richtig|boxen,)$/i.test(w);
    return '<span class="w'+(red?' red':'')+'">'+w+'</span>';
  }).join(' ');
  var words=[].slice.call(st.querySelectorAll('.w'));
  if(reduce || !window.gsap){ words.forEach(function(w){w.classList.add('on')}); }

  if(!window.gsap || reduce){ document.documentElement.classList.remove('js'); return; }
  gsap.registerPlugin(ScrollTrigger);

  /* Intro: Buchstaben fallen ein */
  var wm=document.getElementById('wordmark');
  document.querySelectorAll('#wordmark .row, #wordmark2 .row').forEach(function(r){
    r.innerHTML = r.textContent.split('').map(function(c){return c===' '?'<span class="ch">&nbsp;</span>':'<span class="ch">'+c+'</span>'}).join('');
  });
  gsap.set('#wordmark2 .ch',{yPercent:160});
  var heroImg=document.getElementById('heroImg'), edge=document.getElementById('wipeEdge');
  gsap.timeline({defaults:{ease:'expo.out'}})
      .from('#wordmark .ch',{yPercent:110,duration:1.1,stagger:.045})
      .from('#heroFoot .wrap > *',{y:24,opacity:0,duration:.9,stagger:.08},'-=.8')
      .to(edge,{opacity:1,duration:.6},'-=.6');

  /* Scrollen: KURZE RIPPE geht raus, BOX-CLUB AUS KÖLN kommt rein,
     dann wird das Bild von links nach rechts freigelegt */
  gsap.timeline({scrollTrigger:{trigger:'#hero',start:'top top',end:'+=220%',scrub:.6,pin:true,anticipatePin:1}})
      .to('#heroHint',{opacity:0,duration:.06},0)
      .to('#wordmark .ch',{yPercent:-115,ease:'power2.in',duration:.16,stagger:.008},0)
      .to('#wordmark2 .ch',{yPercent:0,ease:'power3.out',duration:.18,stagger:.008},.16)
      .fromTo(heroImg,{clipPath:'inset(0% 100% 0% 0%)'},{clipPath:'inset(0% 0% 0% 0%)',ease:'none',duration:.6},.4)
      .fromTo(edge,{left:'0%'},{left:'100%',ease:'none',duration:.6},.4)
      .to(edge,{opacity:0,duration:.05},.95)
      .fromTo('#heroImg img',{scale:1.12,xPercent:-3},{scale:1,xPercent:0,ease:'none',duration:.6},.4)
      .to('#wordmark2',{scale:1.08,opacity:0,ease:'power1.in',duration:.15},.85);

  /* Trainer: horizontal scrollen, während die Sektion steht (nur Desktop).
     Vor allen späteren Triggern angelegt, damit deren Positionen den Pin kennen. */
  ScrollTrigger.matchMedia({
    '(min-width: 901px)': function(){
      var track=document.getElementById('teamTrack');
      var dist=function(){return Math.max(0, track.scrollWidth - window.innerWidth)};
      gsap.to(track,{x:function(){return -dist()},ease:'none',scrollTrigger:{trigger:'#team',start:'center center',end:function(){return '+='+dist()},scrub:.6,pin:'#trainer',invalidateOnRefresh:true,anticipatePin:1}});
    }
  });

  /* Statement */
  ScrollTrigger.create({trigger:st,start:'top 80%',end:'bottom 45%',scrub:true,onUpdate:function(s){
    var n=Math.round(s.progress*words.length); words.forEach(function(w,i){w.classList.toggle('on',i<n)});
  }});

  /* Kapitel: Bild zoomt leicht */
  gsap.utils.toArray('.chapter').forEach(function(ch){
    gsap.fromTo(ch.querySelector('img'),{scale:1.18},{scale:1,ease:'none',scrollTrigger:{trigger:ch,start:'top bottom',end:'top top',scrub:true}});
  });
  /* Parallax-Band und Merch-Foto */
  gsap.utils.toArray('.band .para').forEach(function(img){
    gsap.fromTo(img,{yPercent:-12},{yPercent:12,ease:'none',scrollTrigger:{trigger:img.parentNode,start:'top bottom',end:'bottom top',scrub:true}});
  });
  gsap.fromTo('.merch figure img:first-child',{scale:1.15},{scale:1,ease:'none',scrollTrigger:{trigger:'.merch',start:'top bottom',end:'bottom top',scrub:true}});

  /* Reveals per IntersectionObserver: unabhängig von Pin-Berechnungen,
     was beim Laden schon im Bild ist, bleibt einfach stehen */
  if('IntersectionObserver' in window){
    var targets=[].slice.call(document.querySelectorAll('.reveal, .head-row h2, .plan-top h2, .faq h2, .merch h2, .chapter .wrap > *'));
    var io=new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.remove('pre'); io.unobserve(e.target); } });
    },{rootMargin:'0px 0px -10% 0px'});
    targets.forEach(function(el){
      if(el.getBoundingClientRect().top < window.innerHeight) return;
      var sib=[].slice.call(el.parentNode.children).filter(function(c){return targets.indexOf(c)>-1});
      el.style.transitionDelay=(Math.max(0,sib.indexOf(el))*70)+'ms';
      el.classList.add('rv','pre'); io.observe(el);
    });
  }

  window.addEventListener('load',function(){ScrollTrigger.refresh()});
})();
