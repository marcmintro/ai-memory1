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

  /* ---------- Kursplan-Filter ---------- */
  var chips=[].slice.call(document.querySelectorAll('.plan-filter .chip')), planType='', planEmpty=document.getElementById('planEmpty');
  var typeName={beg:'Anfängertraining',all:'Training für alle Level',adv:'Advanced- und Sparringtraining',kid:'Kindertraining'};
  var locName={city:'Barbarossaplatz',nord:'Ebertplatz'};
  function curLoc(){ var t=tabs.filter(function(t){return t.getAttribute('aria-selected')==='true'})[0]; return t?t.dataset.loc:'city'; }
  function applyFilter(){
    var loc=curLoc(), panel=document.getElementById('plan-'+loc); if(!panel) return; var any=false;
    [].forEach.call(panel.querySelectorAll('.day'),function(d){ var n=0;
      [].forEach.call(d.querySelectorAll('.slot'),function(s){ var on=!planType||s.dataset.type===planType; s.classList.toggle('is-off',!on); if(on) n++; });
      d.classList.toggle('is-off',n===0); if(n) any=true; });
    if(planEmpty){ planEmpty.hidden=any;
      if(!any){ var other=loc==='city'?'nord':'city', has=!!document.querySelector('#plan-'+other+' .slot[data-type="'+planType+'"]');
        planEmpty.innerHTML='Am '+locName[loc]+' gibt es kein '+typeName[planType]+'.'+(has?' <a href="#kursplan" data-switch="'+other+'">Zeiten am '+locName[other]+' ansehen</a>':''); } }
    if(window.gsap && !reduce){ gsap.fromTo(panel.querySelectorAll('.slot:not(.is-off)'),{y:10,opacity:0},{y:0,opacity:1,duration:.35,stagger:.02,ease:'power3.out'}); }
  }
  chips.forEach(function(c){ c.addEventListener('click',function(){ planType=c.dataset.type; chips.forEach(function(x){x.setAttribute('aria-pressed',x===c?'true':'false')}); applyFilter(); }); });
  tabs.forEach(function(b){ b.addEventListener('click',applyFilter); });
  if(planEmpty){ planEmpty.addEventListener('click',function(e){ var a=e.target.closest('[data-switch]'); if(!a) return; e.preventDefault(); var t=document.getElementById('tab-'+a.dataset.switch); if(t) t.click(); }); }

  /* ---------- FAQ ---------- */
  var faqList=document.getElementById('faqList');
  if(faqList){ faqList.addEventListener('click',function(e){
    var b=e.target.closest('button'); if(!b) return; var qa=b.closest('.qa'); var open=!qa.classList.contains('open');
    qa.classList.toggle('open',open); b.setAttribute('aria-expanded',open);
  }); }

  /* ---------- Flow-Buttons ---------- */
  document.querySelectorAll('.btn').forEach(function(b){
    function pos(e){ var r=b.getBoundingClientRect(); b.style.setProperty('--fx',(e.clientX-r.left)+'px'); b.style.setProperty('--fy',(e.clientY-r.top)+'px'); b.style.setProperty('--fd',(Math.hypot(r.width,r.height)*2.2)+'px'); }
    b.addEventListener('mouseenter',function(e){ pos(e); b.classList.add('flow-in'); });
    b.addEventListener('mouseleave',function(e){ pos(e); b.classList.remove('flow-in'); });
  });

  /* ---------- Menü & Nav ---------- */
  var nav=document.getElementById('nav'), dock=document.getElementById('dock'), menuBtn=document.getElementById('menuBtn');
  menuBtn.addEventListener('click',function(){ var o=!document.body.classList.contains('menu-open'); document.body.classList.toggle('menu-open',o); menuBtn.setAttribute('aria-expanded',o); });
  document.querySelectorAll('.sheet a').forEach(function(a){a.addEventListener('click',function(){document.body.classList.remove('menu-open');menuBtn.setAttribute('aria-expanded','false');})});
  var front=!!document.getElementById('hero');
  function onScroll(){ var y=window.scrollY; if(front) nav.classList.toggle('solid', y>40); var sh=y>window.innerHeight*(front?0.9:0.3); dock.classList.toggle('show', sh); document.body.classList.toggle('dock-on', sh); }
  window.addEventListener('scroll',onScroll,{passive:true}); onScroll();

  /* ---------- Statement: Wörter füllen sich beim Scrollen ---------- */
  var st=document.getElementById('statement');
  if(!st){ return; }
  var lines=st.querySelectorAll('.ln'); if(!lines.length){ lines=[st]; }
  [].forEach.call(lines,function(ln){
    var blue=ln.classList.contains('blue');
    ln.innerHTML = ln.textContent.trim().split(/\s+/).map(function(w){
      var red = blue || /^(richtig|boxen[.,]?)$/i.test(w);
      return '<span class="w'+(red?' red':'')+'">'+w+'</span>';
    }).join(' ');
  });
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
  /* Bild ist sofort da, KURZE RIPPE fällt beim Laden ein */
  gsap.timeline({defaults:{ease:'expo.out'}})
      .from('#heroImg img',{scale:1.14,duration:1.8},0)
      .from('#wordmark .ch',{yPercent:110,duration:1.1,stagger:.045},0)
      .from('#heroFoot .wrap > *',{y:24,opacity:0,duration:.9,stagger:.08},'-=.8');

  /* Scrollen: nur der Wechsel zu KULT BOX CLUB AUS KÖLN ist animiert */
  gsap.timeline({scrollTrigger:{trigger:'#hero',start:'top top',end:'+=120%',scrub:.6,pin:true,anticipatePin:1}})
      .to('#heroHint',{opacity:0,duration:.1},0)
      .to('#wordmark .ch',{yPercent:-115,ease:'power2.in',duration:.3,stagger:.012},0)
      .to('#wordmark2 .ch',{yPercent:0,ease:'power3.out',duration:.35,stagger:.012},.3)
      .to('#heroImg img',{scale:1.06,ease:'none',duration:1},0)
      .to('#wordmark2',{opacity:0,scale:1.05,ease:'power1.in',duration:.2},.85);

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
